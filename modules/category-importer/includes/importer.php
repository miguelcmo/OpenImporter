<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Descarga una imagen desde URL y la sube a la biblioteca de medios.
 *
 * @param string $image_url URL de la imagen
 * @param string $term_name Nombre del término para el título de la imagen
 * @return int|false ID del attachment o false si falla
 */
function wpoi_ci_upload_image_from_url($image_url, $term_name) {
    if (empty($image_url)) {
        return false;
    }

    // Validar que sea una URL
    if (!filter_var($image_url, FILTER_VALIDATE_URL)) {
        return false;
    }

    // Cargar las funciones necesarias de WordPress
    require_once(ABSPATH . 'wp-admin/includes/media.php');
    require_once(ABSPATH . 'wp-admin/includes/file.php');
    require_once(ABSPATH . 'wp-admin/includes/image.php');

    // Descargar imagen temporal con timeout de 10 segundos
    $tmp = download_url($image_url, 10);
    if (is_wp_error($tmp)) {
        return false;
    }

    // Validar que el archivo exista
    if (!file_exists($tmp)) {
        return false;
    }

    // Preparar archivo para subida
    $file_array = array(
        'name' => sanitize_file_name($term_name . '-' . basename($image_url)),
        'tmp_name' => $tmp
    );

    // Subir a la biblioteca de medios
    $id = media_handle_sideload($file_array, 0);

    // Limpiar archivo temporal
    if (file_exists($tmp)) {
        @unlink($tmp);
    }

    if (is_wp_error($id)) {
        return false;
    }

    return $id;
}

/**
 * Maneja la subida y proceso del archivo CSV.
 *
 * Espera un archivo con las siguientes columnas:
 *   0 -> categoria principal (requerido)
 *   1 -> subcategoria (opcional)
 *   2 -> slug (opcional)
 *   3 -> descripcion (opcional)
 *   4 -> miniatura URL (opcional)
 *
 * Devuelve un array con resumen y ruta al log.
 */
function wpoi_ci_handle_upload_and_import($files) {
    // Aumentar límites de tiempo y memoria para importaciones grandes
    @set_time_limit(300); // 5 minutos
    @ini_set('memory_limit', '256M');

    // Validar que WooCommerce esté activo
    if (!class_exists('WooCommerce')) {
        return array('errors' => 1, 'message' => __('WooCommerce no está activo.', 'openimporter'));
    }

    // Validar archivo
    if (empty($files['wpoi_ci_file']) || $files['wpoi_ci_file']['error'] !== UPLOAD_ERR_OK) {
        return array('errors' => 1, 'message' => __('No se encontró el archivo o fallo en la subida.', 'openimporter'));
    }

    // Validar tipo de archivo
    $file_info = pathinfo($files['wpoi_ci_file']['name']);
    if (!isset($file_info['extension']) || strtolower($file_info['extension']) !== 'csv') {
        return array('errors' => 1, 'message' => __('El archivo debe ser un CSV.', 'openimporter'));
    }

    $tmp = $files['wpoi_ci_file']['tmp_name'];
    $skip_header = isset($_POST['wpoi_ci_skip_header']) ? true : false;
    $download_images = isset($_POST['wpoi_ci_download_images']) ? true : false;

    // Configurar locale para lectura correcta de caracteres UTF-8
    setlocale(LC_ALL, 'es_ES.UTF-8', 'es_MX.UTF-8', 'Spanish_Spain.1252', 'Spanish_Mexico.1252', 'es', 'Spanish');

    $handle = fopen($tmp, 'r');
    if ($handle === false) {
        return array('errors' => 1, 'message' => __('No se pudo leer el archivo.', 'openimporter'));
    }

    $created_parents = 0;
    $created_children = 0;
    $existing = 0;
    $errors = 0;

    // preparar directorio de logs
    $upload_dir = wp_upload_dir();
    $log_dir = trailingslashit($upload_dir['basedir']) . 'wpoi-logs';
    if (!file_exists($log_dir)) {
        wp_mkdir_p($log_dir);
    }
    $log_path = trailingslashit($log_dir) . 'wpoi-ci-log-' . date('Ymd-His') . '.txt';
    $log_public_url = trailingslashit($upload_dir['baseurl']) . 'wpoi-logs/' . basename($log_path);
    $log_handle = fopen($log_path, 'w');

    // Escribir BOM UTF-8 para correcta visualización de caracteres especiales
    fwrite($log_handle, "\xEF\xBB\xBF");
    fwrite($log_handle, "=== IMPORTADOR DE CATEGORÍAS WOOCOMMERCE ===\n");
    fwrite($log_handle, "Fecha: " . date('Y-m-d H:i:s') . "\n");
    fwrite($log_handle, "Archivo: " . sanitize_file_name($files['wpoi_ci_file']['name']) . "\n");
    fwrite($log_handle, "==========================================\n\n");

    if ($skip_header) {
        fgetcsv($handle);
    }

    while (($row = fgetcsv($handle)) !== false) {
        // ignorar filas vacías
        if (!isset($row[0]) && !isset($row[1])) continue;

        $parent_raw = isset($row[0]) ? trim($row[0]) : '';
        $child_raw = isset($row[1]) ? trim($row[1]) : '';
        $slug_raw = isset($row[2]) ? trim($row[2]) : '';
        $description_raw = isset($row[3]) ? trim($row[3]) : '';
        $thumbnail_raw = isset($row[4]) ? trim($row[4]) : '';

        // normalizar y sanitizar
        $parent = sanitize_text_field($parent_raw);
        $child = sanitize_text_field($child_raw);
        $slug = !empty($slug_raw) ? sanitize_title($slug_raw) : '';
        $description = !empty($description_raw) ? sanitize_textarea_field($description_raw) : '';
        $thumbnail_url = !empty($thumbnail_raw) ? esc_url_raw($thumbnail_raw) : '';

        if (empty($parent) && empty($child)) {
            fwrite($log_handle, "Fila vacía o inválida.\n");
            $errors++;
            continue;
        }

        // Procesar categoría padre
        $parent_term_id = 0;
        if (!empty($parent)) {
            $existing_parent = term_exists($parent, 'product_cat');
            if ($existing_parent === 0 || $existing_parent === null) {
                // No existe, crear categoría padre
                $term_args = array();
                if (!empty($slug)) {
                    $term_args['slug'] = $slug;
                }
                if (!empty($description)) {
                    $term_args['description'] = $description;
                }

                $created = wp_insert_term($parent, 'product_cat', $term_args);
                if (!is_wp_error($created)) {
                    $parent_term_id = intval($created['term_id']);
                    $created_parents++;

                    $log_msg = "[CREADA] Categoría padre: {$parent} (ID: {$parent_term_id})";
                    if (!empty($slug)) $log_msg .= " | Slug: {$slug}";
                    if (!empty($description)) $log_msg .= " | Descripción agregada";
                    fwrite($log_handle, $log_msg . "\n");

                    // Procesar miniatura si existe y está habilitado
                    if (!empty($thumbnail_url) && empty($child) && $download_images) {
                        $attachment_id = wpoi_ci_upload_image_from_url($thumbnail_url, $parent);
                        if ($attachment_id) {
                            update_term_meta($parent_term_id, 'thumbnail_id', $attachment_id);
                            fwrite($log_handle, "[MINIATURA] Imagen asignada desde: {$thumbnail_url}\n");
                        } else {
                            fwrite($log_handle, "[ADVERTENCIA] No se pudo descargar la miniatura desde: {$thumbnail_url}\n");
                        }
                    } elseif (!empty($thumbnail_url) && empty($child) && !$download_images) {
                        fwrite($log_handle, "[INFO] Miniatura omitida (descarga desactivada): {$thumbnail_url}\n");
                    }
                } else {
                    fwrite($log_handle, "[ERROR] No se pudo crear categoría padre: {$parent} - " . $created->get_error_message() . "\n");
                    $errors++;
                    continue;
                }
            } else {
                // Ya existe, obtener el ID
                $parent_term_id = is_array($existing_parent) ? intval($existing_parent['term_id']) : intval($existing_parent);
                fwrite($log_handle, "[EXISTENTE] Categoría padre: {$parent} (ID: {$parent_term_id})\n");
            }
        }

        // Procesar subcategoría (child) si existe nombre
        if (!empty($child)) {
            // Verificar si existe esta subcategoría bajo este padre específico
            $child_exists_under_parent = false;
            $existing_child = term_exists($child, 'product_cat');

            if ($existing_child !== 0 && $existing_child !== null) {
                // La categoría existe, verificar si es hija del padre correcto
                $existing_child_id = is_array($existing_child) ? intval($existing_child['term_id']) : intval($existing_child);
                $existing_child_term = get_term($existing_child_id, 'product_cat');

                if (!is_wp_error($existing_child_term) && $existing_child_term) {
                    if (intval($existing_child_term->parent) === $parent_term_id) {
                        $child_exists_under_parent = true;
                        fwrite($log_handle, "[EXISTENTE] Subcategoría: {$child} (ID: {$existing_child_id}) ya existe bajo padre ID: {$parent_term_id}\n");
                        $existing++;
                    } else {
                        // Existe pero bajo otro padre, necesitamos crear una nueva o actualizar
                        fwrite($log_handle, "[ADVERTENCIA] Subcategoría: {$child} existe bajo otro padre (ID padre actual: {$existing_child_term->parent}). Se intentará crear/actualizar bajo nuevo padre ID: {$parent_term_id}\n");
                    }
                }
            }

            if (!$child_exists_under_parent) {
                // Crear la subcategoría bajo este padre
                $child_args = array('parent' => $parent_term_id);
                if (!empty($slug)) {
                    $child_args['slug'] = $slug;
                }
                if (!empty($description)) {
                    $child_args['description'] = $description;
                }

                $created_c = wp_insert_term($child, 'product_cat', $child_args);
                if (!is_wp_error($created_c)) {
                    $created_children++;
                    $child_term_id = intval($created_c['term_id']);

                    $log_msg = "[CREADA] Subcategoría: {$child} (ID: {$child_term_id}) bajo padre ID: {$parent_term_id}";
                    if (!empty($slug)) $log_msg .= " | Slug: {$slug}";
                    if (!empty($description)) $log_msg .= " | Descripción agregada";
                    fwrite($log_handle, $log_msg . "\n");

                    // Procesar miniatura si existe y está habilitado
                    if (!empty($thumbnail_url) && $download_images) {
                        $attachment_id = wpoi_ci_upload_image_from_url($thumbnail_url, $child);
                        if ($attachment_id) {
                            update_term_meta($child_term_id, 'thumbnail_id', $attachment_id);
                            fwrite($log_handle, "[MINIATURA] Imagen asignada desde: {$thumbnail_url}\n");
                        } else {
                            fwrite($log_handle, "[ADVERTENCIA] No se pudo descargar la miniatura desde: {$thumbnail_url}\n");
                        }
                    } elseif (!empty($thumbnail_url) && !$download_images) {
                        fwrite($log_handle, "[INFO] Miniatura omitida (descarga desactivada): {$thumbnail_url}\n");
                    }
                } else {
                    // Si el error es por duplicado, lo registramos diferente
                    $error_msg = $created_c->get_error_message();
                    if (strpos($error_msg, 'already exists') !== false || strpos($error_msg, 'ya existe') !== false) {
                        fwrite($log_handle, "[DUPLICADO] Subcategoría: {$child} - {$error_msg}\n");
                        $existing++;
                    } else {
                        fwrite($log_handle, "[ERROR] No se pudo crear subcategoría: {$child} - {$error_msg}\n");
                        $errors++;
                    }
                }
            }
        }
    }

    fclose($handle);

    // Escribir resumen al final del log
    fwrite($log_handle, "\n==========================================\n");
    fwrite($log_handle, "=== RESUMEN DE IMPORTACIÓN ===\n");
    fwrite($log_handle, "Categorías principales creadas: {$created_parents}\n");
    fwrite($log_handle, "Subcategorías creadas: {$created_children}\n");
    fwrite($log_handle, "Elementos existentes (omitidos): {$existing}\n");
    fwrite($log_handle, "Errores encontrados: {$errors}\n");
    fwrite($log_handle, "==========================================\n");

    fclose($log_handle);

    return array(
        'created_parents' => $created_parents,
        'created_children' => $created_children,
        'existing' => $existing,
        'errors' => $errors,
        'log_file' => $log_public_url
    );
}
