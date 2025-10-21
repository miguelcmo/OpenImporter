<?php
/*
Plugin Name: OpenImporter
Plugin URI: https://github.com/miguelcmo/OpenImporter
Description: Herramientas poderosas para importar datos a WordPress y WooCommerce. Incluye importador de categorías, marcas, etiquetas y más.
Version: 2.0.0
Author: Miguel Angel Carrillo
Author URI: https://github.com/miguelcmo
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Text Domain: openimporter
Domain Path: /languages
Requires at least: 5.0
Tested up to: 6.8.3
Requires PHP: 7.4
WC requires at least: 4.0
WC tested up to: 9.0
*/

if (!defined('ABSPATH')) {
    exit;
}

// Definir constantes del plugin
define('WPOI_VERSION', '2.0.0');
define('WPOI_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WPOI_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WPOI_PLUGIN_FILE', __FILE__);

// Declarar compatibilidad con HPOS (High-Performance Order Storage) de WooCommerce
add_action('before_woocommerce_init', function() {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    }
});

/**
 * Cargar sistema de administración
 */
require_once WPOI_PLUGIN_DIR . 'admin/class-admin-menu.php';

/**
 * Inicializar el menú administrativo
 */
OpenImporter_Admin_Menu::init();

/**
 * Cargar módulos
 */
function wpoi_load_modules() {
    // Módulo Category Importer
    $category_importer_file = WPOI_PLUGIN_DIR . 'modules/category-importer/category-importer.php';
    if (file_exists($category_importer_file)) {
        require_once $category_importer_file;
    }

    // Aquí se cargarán más módulos en el futuro:
    // require_once WPOI_PLUGIN_DIR . 'modules/brand-importer/brand-importer.php';
    // require_once WPOI_PLUGIN_DIR . 'modules/tag-importer/tag-importer.php';
    // require_once WPOI_PLUGIN_DIR . 'modules/product-importer/product-importer.php';
}
add_action('plugins_loaded', 'wpoi_load_modules');
