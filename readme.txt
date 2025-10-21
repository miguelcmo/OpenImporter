=== Importador de Categorías WooCommerce ===
Contributors: miguelcmo
Tags: woocommerce, categories, import, csv
Requires at least: 5.0
Tested up to: 6.8.3
Requires PHP: 7.4
Stable tag: 1.1.1
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Plugin profesional para importar categorías y subcategorías de WooCommerce con slug, descripción y miniaturas. Compatible con HPOS.

== Description ==

Importador de Categorías WooCommerce es una herramienta potente y fácil de usar que te permite importar categorías y subcategorías de productos desde un archivo CSV.

**Características principales:**

* Importación masiva de categorías y subcategorías
* Soporte para slug personalizado por categoría
* Importación de descripciones para cada categoría
* Descarga automática de miniaturas desde URL
* Detecta y evita duplicados inteligentemente
* Permite crear la misma subcategoría bajo diferentes categorías padre
* Genera logs detallados de cada importación
* Interfaz simple e intuitiva con instrucciones claras
* Incluye archivo CSV de ejemplo para descarga
* Soporte completo para caracteres especiales y acentos (UTF-8)
* Resumen detallado de resultados (creadas, existentes, errores)
* Compatible con HPOS (High-Performance Order Storage) de WooCommerce

**Formato del archivo CSV:**

El archivo debe contener las siguientes columnas (en orden):
1. **Categoría Principal** (requerido) - Nombre de la categoría padre
2. **Subcategoría** (opcional) - Nombre de la subcategoría
3. **Slug** (opcional) - URL amigable para la categoría/subcategoría
4. **Descripción** (opcional) - Descripción de la categoría
5. **Miniatura URL** (opcional) - URL de la imagen de la categoría

**Nota:** Los campos opcionales pueden dejarse vacíos, pero las comas separadoras deben mantenerse.

Ejemplo:
```
Categoria Principal,Subcategoria,Slug,Descripcion,Miniatura
Ropa,Camisetas,camisetas,Camisetas para toda ocasión,https://example.com/camisetas.jpg
Ropa,Pantalones,pantalones,Pantalones casuales y formales,
Deportes,Zapatos,zapatos-deportes,Calzado deportivo,https://example.com/zapatos.jpg
Electrónica,,,Productos electrónicos de última generación,https://example.com/electronica.jpg
```

**Casos de uso:**

* Migración de tiendas desde otras plataformas
* Actualización masiva de categorías
* Reorganización de catálogo de productos
* Configuración inicial de tienda WooCommerce

== Installation ==

1. Sube la carpeta `category-importer` al directorio `/wp-content/plugins/`
2. Activa el plugin desde el menú 'Plugins' en WordPress
3. Asegúrate de tener WooCommerce instalado y activo
4. Ve a Herramientas > Importar Categorías

== Frequently Asked Questions ==

= ¿Requiere WooCommerce? =

Sí, este plugin requiere que WooCommerce esté instalado y activo.

= ¿Qué formato debe tener el archivo CSV? =

El archivo debe tener cinco columnas separadas por comas: "Categoria Principal,Subcategoria,Slug,Descripcion,Miniatura". Solo la primera columna (Categoría Principal) es obligatoria. La primera fila debe ser el encabezado.

= ¿Puedo tener la misma subcategoría bajo diferentes categorías padre? =

Sí, el plugin maneja esto correctamente. Por ejemplo, puedes tener "Zapatos" bajo "Ropa" y "Zapatos" bajo "Deportes".

= ¿Qué pasa si una categoría ya existe? =

El plugin detecta categorías existentes y las omite, evitando duplicados. Todo queda registrado en el archivo de log.

= ¿Dónde puedo ver los detalles de la importación? =

Después de cada importación, se genera un archivo de log que puedes descargar para ver el detalle de cada operación.

= ¿Cómo funciona la importación de miniaturas? =

Puedes activar la descarga de miniaturas marcando la casilla "Descargar miniaturas" en el formulario. Si está activada y proporcionas una URL válida en la columna "Miniatura", el plugin descargará automáticamente la imagen y la asignará como miniatura de la categoría en WooCommerce. Cada imagen tiene un timeout de 10 segundos. Si la URL no es válida o la descarga falla, se registra en el log pero continúa con la importación. Se recomienda desactivar esta opción para importaciones rápidas sin imágenes.

= ¿Puedo dejar campos vacíos en el CSV? =

Sí, todos los campos excepto "Categoría Principal" son opcionales. Si dejas un campo vacío, simplemente mantén las comas separadoras. Por ejemplo: "Ropa,Camisetas,,,https://example.com/imagen.jpg"

= ¿Qué es el Slug y para qué sirve? =

El slug es la parte amigable de la URL de la categoría. Por ejemplo, si tu categoría se llama "Electrónica & Tecnología", podrías usar el slug "electronica-tecnologia" para una URL más limpia. Si no lo proporcionas, WordPress lo generará automáticamente.

= ¿Es compatible con HPOS (High-Performance Order Storage)? =

Sí, el plugin es totalmente compatible con HPOS de WooCommerce. Como solo trabaja con categorías (taxonomías) y no con pedidos, no tiene ningún conflicto con el nuevo sistema de almacenamiento de pedidos.

== Changelog ==

= 1.1.1 =
* Optimizado rendimiento: aumentado límite de tiempo a 5 minutos
* Agregado timeout de 10 segundos por imagen
* Nueva opción para activar/desactivar descarga de miniaturas
* Agregado indicador de progreso durante la importación
* Mejorado manejo de errores en descarga de imágenes
* Ahora las miniaturas son opcionales (checkbox)

= 1.1.0 =
* Agregado soporte para slug personalizado
* Agregado soporte para descripciones de categorías
* Agregada descarga automática de miniaturas desde URL
* Mejorada interfaz con instrucciones detalladas del formato CSV
* Actualizado archivo CSV de ejemplo con todos los campos
* Mejorado logging para mostrar campos adicionales
* Actualizada documentación y FAQs

= 1.0.1 =
* Declarada compatibilidad con HPOS (High-Performance Order Storage)
* Corregido encoding UTF-8 en archivo CSV de ejemplo

= 1.0.0 =
* Versión inicial
* Importación de categorías y subcategorías desde CSV
* Detección inteligente de duplicados
* Logs detallados con encoding UTF-8
* Archivo de ejemplo incluido
* Interfaz mejorada con estilos WordPress

== Author ==

Miguel Angel Carrillo (miguelcmo)
GitHub: https://github.com/miguelcmo
