# Accesos directos de Participación Ciudadana

La grilla reutiliza `sitio_cero_pc_hero_actions`. Cada entrada conserva texto, URL, destino de pestaña y un icono opcional. El orden del arreglo es el orden público y de tabulación. El formato, incluida la etiqueta PDF, se obtiene de la extensión de la URL; no se duplica en otro catálogo. El tipo de destino sigue determinado por la URL y sus atributos, independientemente del formato.

## Edición

En **Participación Ciudadana → Editar → Contenido Participación Ciudadana → Accesos directos (tarjetas)**:

1. Modificar Texto, URL, Destino e Icono.
2. Usar **Agregar acceso**, **Subir**, **Bajar** o **Quitar** y guardar la entrada con el botón habitual de WordPress.
3. Conservar `#online` para Servicios en Línea si la sección continúa presente. Los fragmentos son válidos en el campo URL.

Iconos permitidos: Automático, Carpeta, Documento, Formulario, Monitor, Globo y Enlace. Automático reconoce los cinco destinos originales y usa Enlace para destinos nuevos. Las entradas históricas no requieren migración. El icono elegido viaja con la entrada al reordenarla.

Quitar todos los accesos y guardar deja un catálogo vacío y oculta la sección. Las entradas sin texto o URL no se muestran. La grilla admite filas adicionales, con tres columnas desde 1024 px, dos desde 672 px y una en anchos menores. Los títulos pueden ocupar varias líneas.

## Integración

- `template-parts/participation/content.php` inserta la navegación etiquetada por el encabezado.
- `template-parts/participation/links.php` activa los iconos únicamente con `quicklinks`; las listas de documentos y el índice mantienen su presentación.
- `template-parts/participation/icon.php` contiene SVG fijos. Los valores editables seleccionan identificadores permitidos, nunca HTML ni rutas arbitrarias.
- `assets/css/participation.css` encapsula el diseño en `.participation-quicklinks`; la carga existente usa `filemtime`.
- El MU-plugin conserva los controles de nonce, capacidad, tipo de entrada, autosave y forma de los datos. Los iconos se validan en `config/fields.json` y se normalizan al guardar.
- El JavaScript administrativo solo agrega, quita y reordena filas; el frontend usa enlaces nativos y funciona sin JavaScript. Los assets antiguos del tema se generan con `scripts/quality/sync-legacy-assets.py`.

## Comprobaciones

```sh
composer quality
git diff --check
docker exec -i concepcioncl-wordpress-1 php -r 'require "/var/www/html/wp-load.php"; eval("?>" . stream_get_contents(STDIN));' < scripts/tests/quicklinks-readonly.php
```

El último comando devuelve JSON con los resultados y HTML de fixtures. Lee el WordPress local, intercepta todas las escrituras de metadatos en memoria y verifica que los metadatos originales permanezcan iguales. No crea entradas ni usuarios. Comprueba destinos e iconos históricos, normalización, contratos, catálogos de 0/1/5/8 elementos, títulos extensos, permisos, nonce, orden e iconos guardados. No sustituye una prueba de persistencia en una base desechable ni la aceptación del editor autenticado.

Las capturas y reportes de esta implementación se guardan localmente en `output/playwright/accesos-directos-grid/`, fuera del contenido versionado. La entrega se limita a una rama revisable; el merge y la publicación son pasos posteriores.
