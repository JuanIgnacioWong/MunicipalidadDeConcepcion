# Etapa 3 — seguridad del código y separación del modelo

> Documento histórico. Conserva resultados y límites de su fecha original; no describe automáticamente el estado actual. Consultar el [archivo documental](../README.md) para localizar evidencias privadas y las guías vigentes.

Fecha de inicio: 16 de noviembre de 2026. Alcance: **solo `concepcioncl`, en local**. No se publicó ni se accedió al hosting.

## Resultado

El modelo y la administración de contenido se trasladaron al MU-plugin `wp-content/mu-plugins/sitio-cero-content.php` y su carpeta `sitio-cero-content/`. Se conservan los 14 CPT, la taxonomía `categoria_noticia`, las meta keys y los nombres de las funciones existentes. No hubo importación SQL ni ejecución de ejemplos sobre los datos originales.

`functions.php` pasa de 12.089 a 5 líneas: carga configuración del tema y presentación. Los datos, normalizadores, instalación explícita, formularios, guardados y ordenaciones tienen módulos propios. La copia antigua del ordenador de menús se convierte en un puente de compatibilidad que delega en una sola implementación.

El contrato ejecutable documenta **157 nombres de entrada** —incluidos nonces y marcadores internos— y **93 meta keys únicas**, con forma, tipo, sanitización, autorización, exposición REST y revisiones. El detalle está en [etapa-3-campos.md](../../CONTRATO-DE-CAMPOS.md).

## Checklist de las diez subetapas

| ID | Estado | Resultado y prueba |
|---|---|---|
| 3.1 | ✔ | Contratos de los 15 meta boxes y menús en `config/fields.json`; documentación completa por formulario y metadato. |
| 3.2 | ✔ | Guard común antes de procesar entradas: nonce escalar, tipo de post, permisos, autosave, revisiones y forma de cada campo. Las entradas malformadas conservan los metadatos. La batería convierte warnings/notices en fallos. |
| 3.3 | ✔ | Listas permitidas y booleanos definidos en el contrato y comprobados antes de guardar; sanitización central al escribir metadatos. Checkboxes desmarcados y colecciones vacías mantienen el comportamiento verificado en la etapa 2. |
| 3.4 | ✔ | CSS limitado al contenedor y reservado a `manage_options`; fuentes externas, importaciones, escapes y selectores globales rechazados. HTML personalizado con KSES y proveedores de iframe permitidos. Los cuatro CSS existentes se conservaron exactamente. |
| 3.5 | ✔ | Adjuntos comprobados por objeto, archivo, extensión, MIME real, capacidad de subir medios y permiso de lectura. PNG/PDF válidos aceptados; MIME falso, objeto incorrecto, ID inexistente y adjunto privado ajeno rechazados. |
| 3.6 | ✔ | Títulos de plantillas y menús escapados; nombre del sitio y HTML del pie revisados. Una petición pública con título malicioso almacenado en la copia mostró texto escapado. El HTML editorial permitido se conserva. |
| 3.7 | ✔ | Registro formal con tipo, sanitizador, autorización por objeto y REST privado. Revisiones de metadatos editoriales activadas; recuperación escalar y estructurada comprobada. Marcas internas y menús no se incluyen en revisiones. |
| 3.8 | ✔ | CPT, taxonomía y lógica de datos independientes del tema. Cambio de tema y vuelta en procesos nuevos: 17 comprobaciones aprobadas y tablas institucionales de la copia sin cambios. |
| 3.9 | ✔ | Guard compartido para 14 callbacks de guardado, una implementación para ambas ordenaciones AJAX y un responsable del orden de menús. Assets administrativos propios en el MU-plugin; los 18 recursos responden HTTP 200. |
| 3.10 | ✔ | Matriz de administrador, editor, autor, colaborador y suscriptor: contenido propio/ajeno, borradores/publicados, metadatos registrados, menús, CSS, AJAX, clonado y REST. Solicitudes denegadas sin cambios de contenido. |

## Hallazgos originales atendidos

Las severidades e IDs proceden de la auditoría inicial. No se reclasifican como explotaciones confirmadas.

| ID | Severidad | Problema original | Corrección aplicada y ubicación actual |
|---|---|---|---|
| S02 | Media | `wp_kses($css, array())` no valida reglas CSS; permitía reglas globales y recursos externos. No se había confirmado XSS. | Política de CSS acotado y capacidad administrativa en `model/security.php:211`; verificación de entradas en `model/security.php:64`. |
| Q01 | Media | CPT y lógica de datos dentro del tema; `functions.php` sobrecargado. | MU-plugin, `model/post-types.php`, módulos de modelo/administración y dos módulos de tema. Cambio de tema probado sin pérdida de registros ni cambios de identificadores. |
| Q02 | Media | Orden de menús duplicado y patrones repetidos en guardados y AJAX. | `admin/listings.php:44`, puente `cpt-menu-alpha-order.php`, guard común y `admin/ordering.php:5`. Las dos acciones AJAX conservan nombre, nonce y respuesta esperada por el JS. |
| Q03 | Media | Metadatos sin esquema, sanitizadores centrales, autorización o revisiones. | `model/metadata.php:5` y `config/fields.json`. No se renombran claves ni se considera el prefijo `_` un control de acceso. |
| Q04 | Media | IDs numéricos aceptados sin comprobar adjunto, MIME o autorización. No era una subida arbitraria. | `model/security.php:223` y validación antes de asociar galería/documentos. Las subidas siguen utilizando la biblioteca nativa de WordPress. |
| Q05 | Media | Entradas que suponían escalares y podían recibir arrays. | Contrato recursivo y `model/security.php:64`, antes de los sanitizadores específicos o conversiones que requieren escalares; lectura con `wp_unslash` y validación por forma. |
| Q08 | Baja | Títulos impresos mediante `the_title()` sin escape explícito del tema. No se había confirmado XSS. | `page.php:9`, `single.php:113`, `search.php:372` y demás salidas equivalentes; títulos de menús tratados como texto. |

Las rutas `model/` y `admin/` de esta tabla están bajo `wp-content/mu-plugins/sitio-cero-content/`; las plantillas, bajo `wp-content/themes/sitio-cero/`.

## Arquitectura y compatibilidad

```text
wp-content/mu-plugins/
  sitio-cero-content.php              Carga y transición desde el tema anterior
  sitio-cero-content/
    config/fields.json               Contratos y manifiesto de módulos
    model/                           Registro, consultas, sanitización e instalación
    admin/                           Formularios, acciones, assets y listados
    assets/                          JS/CSS administrativos existentes
  cpt-menu-alpha-order.php            Compatibilidad; delega el orden de menús

wp-content/themes/sitio-cero/
  functions.php                      Carga los módulos del tema
  inc/setup.php                      Soportes, personalizador y assets públicos
  inc/presentation.php               Presentación y filtros del tema
  inc/content-integrity.php          Puente para llamadas antiguas durante una actualización
```

El cargador espera a `after_setup_theme`, antes del registro en `init`. Si detecta las funciones del tema anterior, evita declararlas otra vez. La transición se ensaya con el MU-plugin nuevo y el tema anterior todavía activo. También se comprueba el puente de compatibilidad con páginas y meta boxes antiguos.

Los antiguos assets administrativos del tema se conservan para peticiones o pestañas anteriores; la implementación activa carga los del MU-plugin. Su retirada se reserva a la comprobación de uso de la etapa 5. No se sustituyeron los assets públicos ni se cambió el diseño.

El MU-plugin se monta en solo lectura desde este repositorio. Se recreó únicamente el contenedor de WordPress para añadir ese montaje. Se conservó la misma imagen probada, configuración de entorno, base de datos y volúmenes. El archivo Compose secundario recibe el montaje preparatorio, pero **esa instalación no se recreó ni se intervino**.

## Validación y conservación

| Comprobación | Resultado |
|---|---|
| Seguridad, contratos, permisos, HTML/CSS, adjuntos y revisiones | 1.085 comprobaciones aprobadas en copia aislada |
| Solicitudes HTTP por rol y escape real de título | 77 comprobaciones aprobadas |
| Regresiones funcionales de la etapa 2 | 233 comprobaciones y 46 de autosave, aprobadas |
| Modelo disponible después de cambiar de tema | 17 comprobaciones aprobadas |
| Entrega de assets administrativos desde el MU-plugin | 18 recursos con HTTP 200 |
| Regresión de publicación, respaldo y empaquetado | 30 pruebas aprobadas contra destinos desechables |
| Recuperación previa en la copia aislada | 12 tablas y 3.598 archivos originales coincidentes |
| Tablas institucionales en la aplicación local | 11 con iguales filas y checksums |
| Rutas públicas/recursos del entorno local | 14 con HTTP 200 y sin error fatal visible |
| Presentación pública local | 10 páginas con igual estructura, atributos y texto normalizados |
| Meta boxes en el entorno local | 15 callbacks renderizados con nonce |
| Archivos de WordPress | 11 modificados y 35 añadidos; los otros 3.587 archivos originales mantienen sus hashes |
| Base de datos y otros contenedores | Identidades conservadas |
| Volúmenes persistentes | `concepcioncl_db_data` y `concepcioncl_wordpress_data` conservados |
| PHP propio del repositorio | 35 archivos sin errores ni advertencias de lint |
| PHP del tema y MU-plugins en el runtime local | 32 archivos aprobados con PHP 8.2.30 |
| PHPCS/WordPress Coding Standards | No disponible; revisión manual, sin afirmar conformidad completa |

Los contadores de seguridad incluyen pruebas de tipos, contratos y combinaciones de permisos; no representan 1.085 pantallas distintas. La igualdad de presentación normaliza espacios y entidades equivalentes, porque WordPress ofusca aleatoriamente los correos. No sustituye una comparación visual de píxeles.

`wp_options` admite actividad operativa normal. Se verificaron expresamente `home`, `siteurl`, `template`, `stylesheet` y las rutas publicadas. No se crearon usuarios de prueba, no se cambió de tema y no se restauró SQL sobre el sitio original: esas acciones se ejecutan exclusivamente en la copia desechable.

### Checklist de meta boxes

Todas las filas conservan campos ausentes y distinguen vaciados intencionales mediante los marcadores ya probados en la etapa 2.

| Meta box | Nonce generado/verificado | Autosave/revisiones | Permiso por objeto | Tipo de post | Sanitización | Escape/validación |
|---|---|---|---|---|---|---|
| Barra superior | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Participación Ciudadana | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Municipalidad: biografía | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Municipalidad: concejo | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Canal Ciudadano | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Evento municipal | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Dirección municipal | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Galería de noticia | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Aviso | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Aviso de grilla | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Concurso público | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Lámina | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| SEO | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Plan Regulador | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |
| Agenda y canales | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |

Municipalidad comparte callback de guardado entre sus dos meta boxes. Los iconos de menú, fuera de estos 15 meta boxes, requieren además el nonce del formulario nativo y `edit_theme_options`.

## Despliegue y pruebas reproducibles

Se amplió el flujo de código de la etapa 1 para incluir exclusivamente el cargador, carpeta del modelo y puente de ordenación propios. Se conserva la prohibición de importar SQL, borrar archivos ajenos o publicar configuración privada. La copia privada previa incluye el modelo cuando ya existe en el destino.

La comprobación previa valida el manifiesto y todos sus módulos, rechaza rutas fuera de las carpetas previstas y exige PHP CLI 8.2 o posterior. En un despliegue verifica también que el núcleo de destino declare WordPress 6.4 o posterior. Se publican dependencias antes del cargador/tema y `functions.php` después de sus módulos. No se realizó un despliegue real.

```bash
python3 -B scripts/tests/test_stage1.py
python3 -B scripts/tests/test_stage3.py --isolated \
  --snapshot .private/etapa-3-20261116T230316Z \
  --candidate .
docker compose config --quiet
```

La segunda orden requiere Docker, las imágenes locales, OpenSSL, Python y los respaldos y llave privados de esta etapa. La red de pruebas es interna, sin puertos publicados ni montajes originales. El fixture PHP exige CLI, variable de aislamiento, marcador y host de BD temporal. Los contenedores y su red se eliminan al terminar.

El paquete de código y el modo `--dry-run` incluyen el modelo propio. Los archivos que solo existen en el destino y los plugins ajenos se conservan. La batería de despliegue añade casos de modelo incompleto, manifiesto inválido, traversal, enlaces simbólicos y versiones de WordPress no compatibles o no verificables.

## Evidencia privada y recuperación

Directorio excluido de Git: `.private/etapa-3-20261116T230316Z/`.

Contiene respaldos cifrados previos de código, WordPress y SQL, autenticadores HMAC, llave privada, manifiestos y resultados. `integration-result.json` vincula las pruebas con los hashes SHA-256 del candidato; `local-application-result.json` registra la conservación posterior. La aplicación conserva un procedimiento para revertir código y montaje si falla una comparación, sin restaurar la BD sobre posibles cambios editoriales concurrentes.

`compatibility-bridge-result.json` registra la aplicación del puente final, ensayado primero con el tema anterior. `final-runtime-result.json` verifica después el código y los recursos locales, localhost, tablas y ausencia de contenedores de pruebas. No se creó una sesión administrativa de prueba en el sitio original.

La limpieza final retiró cuatro espacios de una línea PHP vacía. Se comprobó que la secuencia de tokens ejecutables y HTML es idéntica y que el lint sigue pasando; `formatting-result.json` y `final-code-manifest.json` registran ese ajuste y los hashes finales.

La recuperación del respaldo se ensayó en contenedores temporales. No fue necesario revertir la aplicación local. Guardar respaldo y llave en ubicaciones protegidas independientes del equipo sigue pendiente del alcance operativo de la etapa 1.

## Límites y trabajo posterior

- Validado con WordPress 6.9.1 y PHP 8.2.30 en Docker; lint adicional en el PHP del equipo. No se certifica aquí el PHP del hosting ni todas las versiones mínimas declaradas.
- La matriz usa los cinco roles nativos. Perfiles personalizados o integraciones externas requieren su propia comprobación.
- Se ensayaron imágenes/PDF reales, MIME falso, objetos incorrectos, permisos y recuperaciones; no se hizo una prueba exhaustiva de todos los formatos Office o combinaciones de plugins.
- Se mantienen el HTML nativo de `the_content()` y las capacidades de WordPress. La política de proveedores de este cambio gobierna los campos HTML personalizados.
- No se hizo una interacción visual exhaustiva de cada control en todos los navegadores y tamaños. El cambio de rutas administrativas conserva los bytes de los assets y sus recursos se verificaron por HTTP.
- No se cierran las etapas 4 y 5 ni los pendientes de historial y otros entornos de la etapa 1. No se creó commit ni se hizo push.

Referencias de las APIs utilizadas: [registro de metadatos](https://developer.wordpress.org/reference/functions/register_meta/), [registro por tipo de post](https://developer.wordpress.org/reference/functions/register_post_meta/) y [filtrado de declaraciones CSS](https://developer.wordpress.org/reference/functions/safecss_filter_attr/).
