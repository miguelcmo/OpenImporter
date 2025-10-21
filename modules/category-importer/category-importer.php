<?php
/**
 * Módulo Category Importer
 *
 * @package OpenImporter
 * @subpackage Category_Importer
 * @since 2.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// Definir constantes del módulo
define('WPOI_CI_MODULE_DIR', plugin_dir_path(__FILE__));
define('WPOI_CI_MODULE_URL', plugin_dir_url(__FILE__));

// Cargar archivos del módulo
require_once WPOI_CI_MODULE_DIR . 'includes/importer.php';

/**
 * Registrar el módulo en el sistema
 */
function wpoi_category_importer_register() {
    OpenImporter_Admin_Menu::register_module('category-importer', array(
        'title' => __('Importador de Categorías', 'openimporter'),
        'menu_title' => __('Category Importer', 'openimporter'),
        'capability' => 'manage_woocommerce',
        'icon' => 'dashicons-category',
        'callback' => 'wpoi_category_importer_page',
        'description' => __('Importa categorías y subcategorías de productos WooCommerce desde archivos CSV.', 'openimporter'),
        'position' => 10
    ));
}
add_action('init', 'wpoi_category_importer_register');

/**
 * Cargar assets del módulo
 */
function wpoi_category_importer_enqueue_scripts($hook) {
    if ($hook !== 'openimporter_page_openimporter-category-importer') {
        return;
    }

    // Agregar JavaScript para indicador de progreso
    wp_add_inline_script('jquery', "
        jQuery(document).ready(function($) {
            $('form').on('submit', function() {
                var submitBtn = $(this).find('input[type=\"submit\"]');
                submitBtn.prop('disabled', true);
                submitBtn.val('Importando... Por favor espera');

                // Mostrar mensaje de espera
                $('<div class=\"notice notice-warning inline\" style=\"margin-top: 20px;\"><p><strong>Procesando importación...</strong><br>Esto puede tomar varios minutos dependiendo del tamaño del archivo. Por favor no cierres esta ventana.</p></div>').insertAfter('form');
            });
        });
    ");
}
add_action('admin_enqueue_scripts', 'wpoi_category_importer_enqueue_scripts');

/**
 * Renderizar la página del importador de categorías
 */
function wpoi_category_importer_page() {
    if (!current_user_can('manage_woocommerce')) {
        wp_die(__('No tienes permisos suficientes para acceder a esta página.'));
    }

    // Verificar que WooCommerce esté activo
    if (!class_exists('WooCommerce')) {
        wp_die(__('WooCommerce debe estar instalado y activo para usar este importador.', 'openimporter'));
    }

    // Procesar el formulario
    $result = null;
    if (!empty($_POST) && check_admin_referer('wpoi_ci_import_action', 'wpoi_ci_import_nonce')) {
        $result = wpoi_ci_handle_upload_and_import($_FILES);
    }

    // Incluir la vista
    include_once WPOI_CI_MODULE_DIR . 'views/category-importer-page.php';
}
