<?php
/**
 * Gestión del menú administrativo de OpenImporter
 *
 * @package OpenImporter
 * @since 2.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class OpenImporter_Admin_Menu {

    /**
     * @var array Módulos registrados
     */
    private static $modules = array();

    /**
     * Inicializar el menú
     */
    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue_admin_assets'));
    }

    /**
     * Registrar un módulo
     *
     * @param string $id ID único del módulo
     * @param array $args Argumentos del módulo
     */
    public static function register_module($id, $args) {
        $defaults = array(
            'title' => '',
            'menu_title' => '',
            'capability' => 'manage_woocommerce',
            'icon' => 'dashicons-admin-generic',
            'callback' => null,
            'position' => 10
        );

        self::$modules[$id] = wp_parse_args($args, $defaults);
    }

    /**
     * Agregar menú principal y submenús
     */
    public static function add_admin_menu() {
        // Menú principal
        add_menu_page(
            __('OpenImporter', 'openimporter'),
            __('OpenImporter', 'openimporter'),
            'manage_woocommerce',
            'openimporter',
            array(__CLASS__, 'render_dashboard'),
            'dashicons-upload',
            56
        );

        // Dashboard como primer submenú
        add_submenu_page(
            'openimporter',
            __('Dashboard', 'openimporter'),
            __('Dashboard', 'openimporter'),
            'manage_woocommerce',
            'openimporter',
            array(__CLASS__, 'render_dashboard')
        );

        // Agregar módulos registrados
        if (!empty(self::$modules)) {
            // Ordenar por posición
            uasort(self::$modules, function($a, $b) {
                return $a['position'] - $b['position'];
            });

            foreach (self::$modules as $id => $module) {
                if (!empty($module['callback'])) {
                    add_submenu_page(
                        'openimporter',
                        $module['title'],
                        $module['menu_title'],
                        $module['capability'],
                        'openimporter-' . $id,
                        $module['callback']
                    );
                }
            }
        }
    }

    /**
     * Renderizar página principal del dashboard
     */
    public static function render_dashboard() {
        if (!current_user_can('manage_woocommerce')) {
            wp_die(__('No tienes permisos suficientes para acceder a esta página.'));
        }

        include_once WPOI_PLUGIN_DIR . 'admin/views/dashboard.php';
    }

    /**
     * Cargar assets administrativos
     */
    public static function enqueue_admin_assets($hook) {
        // Solo cargar en páginas del plugin
        if (strpos($hook, 'openimporter') === false) {
            return;
        }

        wp_enqueue_style(
            'openimporter-admin',
            WPOI_PLUGIN_URL . 'assets/css/admin-style.css',
            array(),
            WPOI_VERSION
        );
    }

    /**
     * Obtener módulos registrados
     */
    public static function get_modules() {
        return self::$modules;
    }
}
