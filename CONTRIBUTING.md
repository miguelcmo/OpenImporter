# Contribuyendo a OpenImporter

¡Gracias por tu interés en contribuir a OpenImporter! Este documento te guiará a través del proceso.

## 🚀 Cómo contribuir

### Reportar bugs

1. Verifica que el bug no haya sido reportado anteriormente en [Issues](https://github.com/miguelcmo/OpenImporter/issues)
2. Si no existe, [crea un nuevo issue](https://github.com/miguelcmo/OpenImporter/issues/new)
3. Incluye:
   - Descripción clara del problema
   - Pasos para reproducirlo
   - Comportamiento esperado vs. comportamiento actual
   - Capturas de pantalla si es relevante
   - Versión de WordPress, PHP y WooCommerce

### Sugerir mejoras

1. Abre un [nuevo issue](https://github.com/miguelcmo/OpenImporter/issues/new) con la etiqueta "enhancement"
2. Describe la funcionalidad propuesta
3. Explica por qué sería útil
4. Si es posible, proporciona ejemplos de uso

### Pull Requests

1. **Fork** el repositorio
2. **Crea una rama** desde `main`:
   ```bash
   git checkout -b feature/mi-nueva-caracteristica
   ```
3. **Haz tus cambios** siguiendo las guías de código
4. **Commit** tus cambios:
   ```bash
   git commit -m "feat: Agrega nueva característica X"
   ```
5. **Push** a tu fork:
   ```bash
   git push origin feature/mi-nueva-caracteristica
   ```
6. **Abre un Pull Request** describiendo los cambios

## 📝 Guías de código

### Estándares de código

- Seguir los [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)
- Usar prefijos `wpoi_` para funciones y `WPOI_` para constantes
- Documentar funciones con PHPDoc
- Sanitizar y validar todos los inputs
- Escapar todos los outputs

### Estructura de commits

Usar [Conventional Commits](https://www.conventionalcommits.org/):

- `feat:` Nueva funcionalidad
- `fix:` Corrección de bug
- `docs:` Cambios en documentación
- `style:` Formateo de código
- `refactor:` Refactorización
- `test:` Tests
- `chore:` Tareas de mantenimiento

### Crear un nuevo módulo

Para agregar un módulo de importación:

1. Crea la estructura en `modules/tu-modulo/`:
   ```
   modules/tu-modulo/
   ├── tu-modulo.php           # Archivo principal
   ├── includes/
   │   └── importer.php        # Lógica de importación
   ├── views/
   │   └── tu-modulo-page.php  # Vista de la página
   └── assets/
       └── ejemplo.csv         # CSV de ejemplo
   ```

2. Registra el módulo en el archivo principal:
   ```php
   function wpoi_tu_modulo_register() {
       OpenImporter_Admin_Menu::register_module('tu-modulo', array(
           'title' => __('Nombre del Módulo', 'openimporter'),
           'menu_title' => __('Menu Title', 'openimporter'),
           'capability' => 'manage_options',
           'icon' => 'dashicons-admin-generic',
           'callback' => 'wpoi_tu_modulo_page',
           'description' => __('Descripción breve.', 'openimporter'),
           'position' => 20
       ));
   }
   add_action('init', 'wpoi_tu_modulo_register');
   ```

3. Cárgalo en `open-importer.php`:
   ```php
   require_once WPOI_PLUGIN_DIR . 'modules/tu-modulo/tu-modulo.php';
   ```

## 🧪 Testing

- Probar en WordPress 5.0+ y 6.x
- Probar con PHP 7.4 y 8.x
- Probar con WooCommerce 4.0+
- Verificar compatibilidad con HPOS

## 📄 Licencia

Al contribuir, aceptas que tus contribuciones se licenciarán bajo GPL v2 o posterior.

## 💬 ¿Preguntas?

Si tienes preguntas, abre un [issue de discusión](https://github.com/miguelcmo/OpenImporter/issues/new) o contáctame en GitHub.

¡Gracias por contribuir! 🎉
