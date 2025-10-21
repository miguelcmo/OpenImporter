<?php
/**
 * Vista de la página del Category Importer
 *
 * @package OpenImporter
 * @subpackage Category_Importer
 * @since 2.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap wpoi-ci-wrap">
    <h1><?php echo esc_html__('Importador de Categorías WooCommerce', 'openimporter'); ?></h1>
    <p class="description">
        <?php echo esc_html__('Importa categorías y subcategorías de productos WooCommerce con slug, descripción y miniaturas desde archivos CSV.', 'openimporter'); ?>
    </p>

    <div class="notice notice-info inline">
        <p><strong><?php echo esc_html__('Formato del archivo CSV:', 'openimporter'); ?></strong></p>
        <p><?php echo esc_html__('El archivo debe contener las siguientes columnas (en orden):', 'openimporter'); ?></p>
        <ol>
            <li><strong><?php echo esc_html__('Categoría Principal', 'openimporter'); ?></strong> <?php echo esc_html__('(requerido)', 'openimporter'); ?></li>
            <li><strong><?php echo esc_html__('Subcategoría', 'openimporter'); ?></strong> <?php echo esc_html__('(opcional)', 'openimporter'); ?></li>
            <li><strong><?php echo esc_html__('Slug', 'openimporter'); ?></strong> <?php echo esc_html__('(opcional)', 'openimporter'); ?></li>
            <li><strong><?php echo esc_html__('Descripción', 'openimporter'); ?></strong> <?php echo esc_html__('(opcional)', 'openimporter'); ?></li>
            <li><strong><?php echo esc_html__('Miniatura URL', 'openimporter'); ?></strong> <?php echo esc_html__('(opcional)', 'openimporter'); ?></li>
        </ol>
        <p><?php echo esc_html__('Nota: El archivo debe incluir una fila de encabezado y estar codificado en UTF-8.', 'openimporter'); ?></p>
    </div>

    <p>
        <a href="<?php echo esc_url(WPOI_CI_MODULE_URL . 'assets/ejemplo-categorias.csv'); ?>" class="button button-secondary" download>
            <span class="dashicons dashicons-download" style="margin-top: 3px;"></span>
            <?php echo esc_html__('Descargar CSV de ejemplo', 'openimporter'); ?>
        </a>
    </p>

    <form method="post" enctype="multipart/form-data">
        <?php wp_nonce_field('wpoi_ci_import_action', 'wpoi_ci_import_nonce'); ?>
        <table class="form-table">
            <tr>
                <th scope="row"><label for="wpoi_ci_file"><?php echo esc_html__('Archivo CSV', 'openimporter'); ?></label></th>
                <td><input type="file" id="wpoi_ci_file" name="wpoi_ci_file" accept=".csv" required /></td>
            </tr>
            <tr>
                <th scope="row"><label for="wpoi_ci_skip_header"><?php echo esc_html__('Omitir encabezado', 'openimporter'); ?></label></th>
                <td>
                    <input type="checkbox" id="wpoi_ci_skip_header" name="wpoi_ci_skip_header" checked />
                    <span class="description"><?php echo esc_html__('Marcar si el archivo contiene una fila de encabezado.', 'openimporter'); ?></span>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="wpoi_ci_download_images"><?php echo esc_html__('Descargar miniaturas', 'openimporter'); ?></label></th>
                <td>
                    <input type="checkbox" id="wpoi_ci_download_images" name="wpoi_ci_download_images" />
                    <span class="description"><?php echo esc_html__('Marcar para descargar automáticamente las imágenes desde las URLs del CSV. Esto puede hacer más lenta la importación.', 'openimporter'); ?></span>
                </td>
            </tr>
        </table>

        <?php submit_button(__('Importar ahora', 'openimporter')); ?>
    </form>

    <?php if (!empty($result) && is_array($result)): ?>
        <?php if (!empty($result['message'])): ?>
            <div class="notice notice-error">
                <p><strong><?php echo esc_html($result['message']); ?></strong></p>
            </div>
        <?php else: ?>
            <div class="notice notice-success">
                <p><strong><?php echo esc_html__('Importación completada', 'openimporter'); ?></strong></p>
            </div>
            <h2><?php echo esc_html__('Resultado de la importación', 'openimporter'); ?></h2>
            <div class="wpoi-ci-results">
                <table class="widefat">
                    <thead>
                        <tr>
                            <th><?php echo esc_html__('Métrica', 'openimporter'); ?></th>
                            <th><?php echo esc_html__('Cantidad', 'openimporter'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo esc_html__('Categorías creadas', 'openimporter'); ?></td>
                            <td><strong><?php echo intval($result['created_parents']); ?></strong></td>
                        </tr>
                        <tr>
                            <td><?php echo esc_html__('Subcategorías creadas', 'openimporter'); ?></td>
                            <td><strong><?php echo intval($result['created_children']); ?></strong></td>
                        </tr>
                        <tr>
                            <td><?php echo esc_html__('Existentes (no duplicadas)', 'openimporter'); ?></td>
                            <td><strong><?php echo intval($result['existing']); ?></strong></td>
                        </tr>
                        <tr>
                            <td><?php echo esc_html__('Errores', 'openimporter'); ?></td>
                            <td><strong><?php echo intval($result['errors']); ?></strong></td>
                        </tr>
                    </tbody>
                </table>

                <?php if (!empty($result['log_file'])): ?>
                    <p style="margin-top: 20px;">
                        <a class="button button-primary" href="<?php echo esc_url($result['log_file']); ?>" target="_blank">
                            <span class="dashicons dashicons-media-text" style="margin-top: 3px;"></span>
                            <?php echo esc_html__('Descargar registro detallado (log)', 'openimporter'); ?>
                        </a>
                    </p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<style>
.wpoi-ci-wrap {}

.wpoi-ci-results {
    background: #fff;
    border: 1px solid #c3c4c7;
    border-radius: 4px;
    padding: 20px;
    margin-top: 20px;
}

.wpoi-ci-results .widefat {
    margin-top: 0;
}

.wpoi-ci-results .widefat th {
    font-weight: 600;
}
</style>
