<?php
/**
 * Vista principal del Dashboard de OpenImporter
 *
 * @package OpenImporter
 * @since 2.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$modules = OpenImporter_Admin_Menu::get_modules();
?>

<div class="wrap wpoi-dashboard">
    <h1><?php echo esc_html__('OpenImporter', 'openimporter'); ?></h1>
    <p class="about-text">
        <?php echo esc_html__('Herramientas poderosas para importar datos a WordPress y WooCommerce de manera rápida y segura.', 'openimporter'); ?>
    </p>

    <div class="wpoi-welcome-panel">
        <div class="welcome-panel-content">
            <h2><?php echo esc_html__('Bienvenido a OpenImporter', 'openimporter'); ?></h2>
            <p class="about-description">
                <?php echo esc_html__('Selecciona una herramienta de importación del menú lateral para comenzar.', 'openimporter'); ?>
            </p>
        </div>
    </div>

    <div class="wpoi-modules-grid">
        <h2><?php echo esc_html__('Herramientas Disponibles', 'openimporter'); ?></h2>

        <div class="wpoi-cards-container">
            <?php if (!empty($modules)): ?>
                <?php foreach ($modules as $id => $module): ?>
                    <div class="wpoi-module-card">
                        <div class="wpoi-card-icon">
                            <span class="dashicons <?php echo esc_attr($module['icon']); ?>"></span>
                        </div>
                        <h3><?php echo esc_html($module['title']); ?></h3>
                        <p><?php echo esc_html($module['description'] ?? ''); ?></p>
                        <a href="<?php echo esc_url(admin_url('admin.php?page=openimporter-' . $id)); ?>" class="button button-primary">
                            <?php echo esc_html__('Abrir', 'openimporter'); ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="wpoi-no-modules">
                    <?php echo esc_html__('No hay módulos disponibles actualmente.', 'openimporter'); ?>
                </p>
            <?php endif; ?>

            <!-- Tarjetas para futuros módulos (placeholders) -->
            <div class="wpoi-module-card wpoi-card-disabled">
                <div class="wpoi-card-icon">
                    <span class="dashicons dashicons-tag"></span>
                </div>
                <h3><?php echo esc_html__('Brand Importer', 'openimporter'); ?></h3>
                <p><?php echo esc_html__('Importa marcas de productos desde archivos CSV.', 'openimporter'); ?></p>
                <span class="button button-disabled"><?php echo esc_html__('Próximamente', 'openimporter'); ?></span>
            </div>

            <div class="wpoi-module-card wpoi-card-disabled">
                <div class="wpoi-card-icon">
                    <span class="dashicons dashicons-tickets-alt"></span>
                </div>
                <h3><?php echo esc_html__('Tag Importer', 'openimporter'); ?></h3>
                <p><?php echo esc_html__('Importa etiquetas de productos de forma masiva.', 'openimporter'); ?></p>
                <span class="button button-disabled"><?php echo esc_html__('Próximamente', 'openimporter'); ?></span>
            </div>

            <div class="wpoi-module-card wpoi-card-disabled">
                <div class="wpoi-card-icon">
                    <span class="dashicons dashicons-products"></span>
                </div>
                <h3><?php echo esc_html__('Product Importer', 'openimporter'); ?></h3>
                <p><?php echo esc_html__('Importa productos completos con todas sus propiedades.', 'openimporter'); ?></p>
                <span class="button button-disabled"><?php echo esc_html__('Próximamente', 'openimporter'); ?></span>
            </div>
        </div>
    </div>

    <div class="wpoi-footer-info">
        <hr>
        <p>
            <strong><?php echo esc_html__('OpenImporter', 'openimporter'); ?> v<?php echo WPOI_VERSION; ?></strong><br>
            <?php echo sprintf(
                __('Desarrollado por %s', 'openimporter'),
                '<a href="https://github.com/miguelcmo" target="_blank">Miguel Angel Carrillo</a>'
            ); ?>
        </p>
    </div>
</div>

<style>
.wpoi-dashboard {}

.wpoi-welcome-panel {
    background: #fff;
    border: 1px solid #c3c4c7;
    border-radius: 4px;
    padding: 20px;
    margin: 20px 0;
}

.wpoi-modules-grid {
    margin-top: 30px;
}

.wpoi-cards-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.wpoi-module-card {
    background: #fff;
    border: 1px solid #c3c4c7;
    border-radius: 4px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
}

.wpoi-module-card:hover:not(.wpoi-card-disabled) {
    border-color: #2271b1;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.wpoi-card-disabled {
    opacity: 0.6;
}

.wpoi-card-icon {
    margin-bottom: 15px;
}

.wpoi-card-icon .dashicons {
    font-size: 48px;
    width: 48px;
    height: 48px;
    color: #2271b1;
}

.wpoi-card-disabled .wpoi-card-icon .dashicons {
    color: #787c82;
}

.wpoi-module-card h3 {
    margin: 10px 0;
    font-size: 18px;
}

.wpoi-module-card p {
    color: #50575e;
    margin-bottom: 15px;
    min-height: 40px;
}

.wpoi-footer-info {
    margin-top: 40px;
}

.wpoi-no-modules {
    padding: 20px;
    text-align: center;
    color: #787c82;
}
</style>
