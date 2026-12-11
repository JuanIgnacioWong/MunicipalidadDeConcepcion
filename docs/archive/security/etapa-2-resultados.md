# Etapa 2 — integridad del contenido y acciones administrativas

> Documento histórico. Conserva resultados y límites de su fecha original; no describe automáticamente el estado actual. Consultar el [archivo documental](../README.md) para localizar evidencias privadas y las guías vigentes.

Fecha: 16 de noviembre de 2026. Alcance: **entorno local `concepcioncl`**, en este repositorio.

## Objetivo y alcance

Evitar que una visita pública instale, renombre, migre o retire contenido; conservar los datos cuando un formulario envía solo parte de sus campos; respetar las decisiones de visibilidad del administrador.

La aplicación afecta exclusivamente a `functions.php`, `front-page.php` y al nuevo `inc/content-integrity.php` del tema `sitio-cero`. No requiere ejecutar una instalación de ejemplos sobre el sitio existente. Los scripts de prueba, la documentación y el README acompañan el cambio.

## Checklist de las diez subetapas

| ID | Comprobación de cierre | Resultado |
|---|---|---|
| 2.1 | Inventariar los callbacks que escriben datos durante `init`. | ✔ 26 identificados y retirados de ese hook; inventario detallado abajo. |
| 2.2 | Una visita pública no debe crear ni normalizar contenido. | ✔ En la copia aislada se retiraron 27 marcas antiguas y se repitieron las 14 rutas dos veces: contenido conservado y marcas no recreadas. |
| 2.3 | Ejecutar instalaciones y compatibilidad mediante una acción administrativa explícita. | ✔ Herramientas → Configuración inicial; POST, `manage_options`, nonce por operación y lista permitida. Solicitudes anónimas, nonce inválido y operación desconocida rechazadas por HTTP. |
| 2.4 | Conservar los registros y menús existentes. | ✔ Las 18 comprobaciones explícitas conservaron el contenido de la copia. También se respetan registros en papelera y borradores; las ubicaciones de menú ya asignadas se conservan. |
| 2.5 | Evitar duplicados y publicaciones automáticas. | ✔ Las 13 instalaciones de tipos de contenido se probaron desde vacío: ejemplos en borrador y segunda ejecución sin duplicados. Cuatro menús nuevos y su reutilización se comprobaron por separado. |
| 2.6 | Retirar las normalizaciones que reescribían decisiones editoriales. | ✔ Las funciones antiguas de corrección automática de títulos, slugs, noticias y textos quedan inactivas. No se envían ejemplos existentes a la papelera. |
| 2.7 | Recuperar un fallo sin marcar la operación como completada. | ✔ Fallos controlados de inserción y metadatos revirtieron los registros parciales. Se probó el reintento y el bloqueo de una segunda operación en curso. |
| 2.8 | Preservar campos ausentes y permitir vaciados intencionales. | ✔ Guardados parciales comprobados en 15 casos de meta boxes; marcadores por grupo distinguen un formulario ausente de un checkbox desmarcado o una colección vaciada. Iconos de menú conservados en actualizaciones programáticas. |
| 2.9 | Respetar canales inactivos y listas vacías. | ✔ Los bloques desactivados y filas ocultas no recuperan ejemplos; una colección vaciada permanece vacía al guardar, leer y volver al editor. El fallback se conserva cuando no hay configuración. |
| 2.10 | Comparar datos, archivos, rutas y administración antes y después. | ✔ Aplicación local aprobada: 14 rutas con HTTP 200, estructura y texto de 10 páginas conservados y 11 tablas institucionales con iguales filas y checksums. Administración y 15 meta boxes comprobados en la copia aislada. |

## Inventario de las acciones retiradas de `init`

Todas las funciones de esta tabla estaban en `wp-content/themes/sitio-cero/functions.php`. Sus nombres se conservan para evitar referencias rotas; las operaciones de instalación exigen ahora el contexto administrativo controlado.

| Grupo | Callbacks | Tratamiento |
|---|---|---|
| Contenido, 13 | `sitio_cero_seed_default_topbar_items`, `sitio_cero_seed_default_footer_columns`, `sitio_cero_seed_default_participacion_ciudadana`, `sitio_cero_seed_default_municipalidad_pages`, `sitio_cero_seed_default_canal_ciudadano`, `sitio_cero_seed_default_eventos_municipales`, `sitio_cero_seed_default_direcciones_municipales`, `sitio_cero_seed_demo_noticias`, `sitio_cero_seed_default_avisos`, `sitio_cero_seed_default_aviso_grilla`, `sitio_cero_seed_default_lamina`, `sitio_cero_seed_plan_regulador_content`, `sitio_cero_seed_default_agenda_canal_content` | Acciones administrativas explícitas. Si existe cualquier registro del tipo, se conserva la sección completa. |
| Menús, 5 | `sitio_cero_seed_primary_menu_once`, `sitio_cero_seed_primary_direcciones_mega_once`, `sitio_cero_seed_temas_ciudadanos_menu_once`, `sitio_cero_seed_tramites_hero_menu_once`, `sitio_cero_seed_tramites_grid_menu_once` | Acciones explícitas y conservadoras. No se modifica una ubicación ya asignada. Se pueden crear o reutilizar los cuatro menús iniciales cuando falta su asignación. |
| Compatibilidad, 1 | `sitio_cero_migrate_participacion_ciudadana_post_type` | Migración explícita que cambia exclusivamente `post_type`; conserva ID, título, slug, contenido y metadatos. |
| Normalización, 4 | `sitio_cero_normalize_topbar_items_spelling`, `sitio_cero_migrate_participacion_ciudadana_title`, `sitio_cero_migrate_participacion_ciudadana_slug`, `sitio_cero_normalize_demo_noticias` | Retiradas: devuelven un error informativo y no escriben datos. |
| Reglas de rutas, 3 | `sitio_cero_flush_municipalidad_rewrite_rules_once`, `sitio_cero_flush_eventos_rewrite_rules_once`, `sitio_cero_flush_plan_regulador_rewrite_rules_once` | Retiradas; sustituidas por una actualización explícita y suave de reglas, sin escribir `.htaccess`. |

Hay 20 acciones permitidas en la herramienta: las 18 inicializaciones, compatibilidad de Participación Ciudadana y actualización de enlaces internos. No se enganchan al cambio de tema ni a las visitas públicas.

La antigua ampliación del menú de direcciones conserva cualquier menú principal ya asignado. Sin menú principal, falla sin cambios ni falso éxito. La edición de un menú existente se hace desde la administración de menús de WordPress.

## Comportamiento protegido

- No se cambian las meta keys ni se migra masivamente su contenido.
- No se renombran títulos ni rutas existentes.
- Los ejemplos de contenido se crean en borrador; los elementos de un menú nuevo se crean activos únicamente mediante la acción explícita.
- Las rutinas de ejemplos no descargan imágenes ni importan archivos. Las direcciones pueden reutilizar adjuntos existentes.
- Un metabox ausente de una petición no borra sus campos. Un marcador enviado por su formulario permite guardar un checkbox desmarcado o eliminar todas las filas intencionalmente.
- Se conserva la compatibilidad de campos antiguos de direcciones y láminas que antes podían borrarse durante un guardado parcial.
- La administración y la vista pública distinguen entre metadatos inexistentes y una colección guardada vacía.

Si había pestañas de edición abiertas antes del cambio, recargarlas antes de editar colecciones o desmarcar checkboxes, para que incluyan los nuevos marcadores de formulario.

## Recuperación de acciones incompletas

La herramienta comprueba que las tablas administradas sean InnoDB antes de escribir. Utiliza transacción SQL, comprobación de cada escritura, estado por operación y un bloqueo temporal compartido. Un fallo revierte los cambios SQL de esa operación, invalida las cachés relacionadas y permite reintentar. El estado de éxito se registra dentro de la transacción.

El bloqueo evita ejecuciones simultáneas y permite recuperar una marca abandonada después de cinco minutos. No es una cola para procesos largos. Un cierre abrupto del proceso puede dejar el estado «en curso» hasta que se reintente tras ese plazo.

La transacción protege los datos administrados en las tablas comprobadas. No ofrece reversión de efectos externos que pudiera añadir un plugin mediante hooks; las rutinas de esta etapa no envían mensajes ni escriben archivos.

## Validación reproducible

```bash
python3 -B scripts/tests/test_stage1.py
python3 -B scripts/tests/test_stage2.py --isolated \
  --snapshot .private/etapa-2-20261116T220402Z \
  --theme wp-content/themes/sitio-cero
```

La segunda orden requiere Docker, las imágenes locales existentes, Python, OpenSSL y el respaldo privado de esta etapa. Crea una red interna y contenedores temporales sin puertos publicados ni montajes de los volúmenes originales; los elimina al terminar. Las importaciones SQL, usuarios de prueba, borrados de fixtures y alteración del esquema heredado ocurren exclusivamente en esa copia.

El PHP de integración rechaza ejecutarse sin CLI, variable de aislamiento, marcador de la copia y nombre de host de BD temporal. No ejecutarlo manualmente sobre la instalación existente.

### Casos cubiertos

- Hooks retirados y llamadas directas antiguas sin mutaciones.
- Usuarios anónimo y suscriptor sin permiso de instalación.
- Formulario administrativo real con nonce válido y conservación de datos existentes.
- Guardado parcial, nonce válido con campos ausentes, nonce inválido, permisos insuficientes, autosaves y revisiones.
- Checkboxes desmarcados, colecciones vacías y texto con apóstrofes y barras invertidas.
- Biografía conservada al guardar concejales y campos de menús no enviados.
- Canales sin configuración, bloque inactivo, todas las filas ocultas y colección vaciada.
- Creación desde vacío, repetición sin duplicados, reutilización de menús e integridad de datos existentes.
- Fallo de inserción, fallo de metadatos, rollback, reintento y bloqueo en curso.
- Migración explícita sin cambios editoriales, caso sin registros antiguos y actualización de rutas sin cambios de contenido.

El identificador antiguo `participacion_ciudadana` excede el límite de 20 caracteres de una instalación estándar. Su ensayo utiliza una columna ampliada únicamente en la BD temporal, simulando un esquema heredado personalizado. No se afirma que existan registros de ese tipo en el entorno real.

La comparación de presentación comprueba estructura HTML, atributos y texto de diez páginas públicas. Decodifica entidades equivalentes porque WordPress ofusca aleatoriamente los correos; también normaliza espacios. No sustituye una revisión visual interactiva de cada pantalla.

### Resultados finales

| Comprobación | Resultado |
|---|---|
| Batería de integración completa | 233 comprobaciones aprobadas en la copia aislada |
| Batería independiente con `DOING_AUTOSAVE` | 46 comprobaciones aprobadas en otro proceso |
| Regresión de despliegue y respaldos de la etapa 1 | 21 pruebas aprobadas después de aplicar esta etapa |
| Recuperación del respaldo previo de WordPress | 3.597 archivos con hashes coincidentes |
| Recuperación del respaldo previo de SQL | 12 tablas con iguales filas y checksums |
| Rutas tras aplicar al entorno local | 14 con HTTP 200 y sin error fatal visible |
| Presentación pública tras aplicar | 10 páginas con igual estructura HTML, atributos y texto normalizados |
| Datos de la instalación local | 11 tablas institucionales con iguales filas y checksums; URLs y tema activo conservados |
| Archivos de WordPress tras aplicar | 2 archivos modificados y 1 nuevo; los otros 3.595 archivos originales mantienen sus hashes |
| Contenedores | Identidades conservadas; no se recrearon servicios ni volúmenes |
| Sintaxis en el repositorio | 18 archivos PHP propios, incluidos el MU-plugin y el PHP de pruebas, sin errores ni advertencias de lint |
| Sintaxis en el runtime WordPress | 16 archivos del tema montado, aprobados con PHP 8.2.30 |
| Acceso desde el equipo | `http://127.0.0.1:8080/` con HTTP 200 |
| Limpieza de pruebas | Sin contenedores temporales de etapa 2 restantes |
| PHPCS con WordPress Coding Standards | No disponible; revisión manual del cambio |

`wp_options` se excluye de la igualdad completa porque WordPress puede actualizar datos operativos al recibir peticiones. Se comprobaron expresamente `home`, `siteurl`, `template`, `stylesheet` y las rutas publicadas. No se ejecutó ninguna operación de instalación, migración o prueba destructiva sobre la BD original.

Las 279 comprobaciones de integración validan los archivos finales identificados por SHA-256. La aplicación hizo una comprobación previa de los hashes originales y del destino Docker, copió únicamente los tres archivos permitidos y verificó después datos y presentación. La comprobación final de compatibilidad sin registros antiguos se validó primero en la copia aislada. El procedimiento dispone de reversión de los archivos si falla una comprobación; el rollback transaccional de una acción administrativa se ensayó por separado mediante fallos controlados.

Un ensayo detectó una diferencia de `wp_options` durante la comparación del origen. Se comprobó por separado que las once tablas institucionales, las URLs, las rutas publicadas y los contenedores seguían iguales; el control reproducible aplica esos límites y registra si cambian opciones operativas. El resultado anterior se conserva en la evidencia privada.

## Evidencia privada y límites

Directorio excluido de Git: `.private/etapa-2-20261116T220402Z/`.

Incluye respaldos cifrados de SQL, WordPress y código previos; autenticadores HMAC; llave privada; manifiestos de archivos y tablas; inventario de mutadores; resultados de integración y aplicación local. Las llaves y los entornos de los contenedores no se incorporan al informe público.

Resultados detallados: `integration-result.json`, `tested-candidate-manifest.json`, `local-application-result.json`, `final-application-result.json`, `static-result.json` y `final-runtime-result.json`.

No se accedió al hosting, no se importó SQL en el entorno original y no se intervino en las instalaciones que usan otras copias de trabajo. Esta etapa no cierra la auditoría completa: quedan las validaciones exhaustivas de entradas/salidas, roles, accesibilidad y rendimiento previstas para las etapas siguientes, además de los pendientes externos e historial de la etapa 1.

No se creó un commit ni se hizo push.
