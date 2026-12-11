# Operación y calidad de Sitio Cero

Guía reorganizada el 11 de diciembre de 2026. Las auditorías originales están fechadas en el [archivo histórico](archive/README.md); no sustituyen una verificación actual. El sitio principal es `http://localhost:8080`, proyecto Docker `concepcioncl`. La instalación secundaria de `projects/sitio-cero/` tiene un ciclo de vida independiente. No ejecutar operaciones de recuperación o publicación sobre un destino inferido del nombre de una carpeta.

## Arquitectura y contratos

| Componente | Responsabilidad |
|---|---|
| `wp-content/themes/sitio-cero/` | Plantillas, navegación, estilos e interacción pública. `functions.php` carga `inc/`. |
| `wp-content/mu-plugins/sitio-cero-content.php` | Cargador del modelo; protege la transición desde el tema anterior. |
| `sitio-cero-content/model/` | CPT, consultas, normalizadores, seguridad, instalación explícita y registro de metadatos. |
| `sitio-cero-content/admin/` | Formularios, guardado, ordenación, assets y listados. |
| `sitio-cero-content/config/fields.json` | Contratos de 17 manejadores y 97 claves de metadatos; lista de 25 módulos permitidos. |
| `sitio-cero-content/assets/` | Fuente canónica de los assets administrativos. |
| `sitio-cero-content/languages/` | Catálogos PHP/JS compartidos con el tema, dominio `sitio-cero`. |

El inventario de campos y permisos está en [contrato de campos](CONTRATO-DE-CAMPOS.md). Mantener nombres de CPT, taxonomías, meta keys, campos de formularios, índices y rutas: son contratos de datos existentes. Los metadatos registrados usan `show_in_rest=false`; activar su exposición requiere diseñar y probar el esquema y la autorización. Cambiar el tema conserva el modelo, aunque su presentación depende del nuevo tema.

| Operación | Capacidad y controles existentes |
|---|---|
| Editar campos | `edit_post` sobre ese objeto; nonce específico, CPT, autosave/revisión y forma del campo. |
| Asociar medios | Capacidad de subida, acceso al adjunto y comprobación del tipo real; ver normalizadores. |
| Iconos y ordenación de menús | `edit_theme_options`, nonce y comprobaciones del objeto/colección. |
| Configuración inicial | `manage_options`, POST, lista de operaciones permitidas y nonce por operación. |
| SEO/metas por REST | Autorización según objeto/capacidad; los campos privados no se publican al visitante. |

No modificar roles globales para sortear una respuesta 403: reproducir primero el caso en la copia desechable.

## Instalar herramientas y repetir los checks

Requisitos: PHP CLI 8.2+, Composer 2, Node con sintaxis moderna, Python 3.12+, `rsync`, Bash y OpenSSL. Docker es necesario para la integración. Las versiones observadas en la auditoría de noviembre de 2026 y las referencias de imágenes están en [versiones.json](archive/security/versiones.json). Composer solo instala herramientas de desarrollo; el WordPress publicado no carga `vendor/autoload.php` ni necesita Composer.

Desde la raíz de una copia limpia:

```sh
composer install --no-interaction --prefer-dist
composer validate --no-check-publish
composer quality
```

`composer.lock` fija las versiones efectivas: WPCS 3.4.1, PHPCS 3.13.6 y WP-CLI 2.12.0. No sustituir `install` por `update` al reproducir los resultados. La auditoría de noviembre de 2026 registró PHP 8.2.30 en integración y lint con PHP 8.5.7. No se afirma compatibilidad con todas las versiones intermedias.

El check valida sintaxis PHP/JS/Python/shell, guards, compatibilidad de assets, Composer, patrones de secretos, pruebas JavaScript, publicación/empaquetado y WPCS completo. Sus fixtures de empaquetado se crean en carpetas temporales propias; no publican el sitio. No escribe el código ni modifica la BD del WordPress original.

**WPCS tiene deuda existente.** La [línea base](../resources/quality/wpcs-baseline.json) registra el umbral histórico de 458 errores y 81 avisos por archivo, regla y tipo; el total actual se obtiene al ejecutar el check. El check falla si aumenta alguno de esos contadores o aparece una regla nueva. Una disminución no autoriza ignorar la revisión de seguridad. La salida `passed_with_documented_wpcs_debt` significa que pasó este control de regresión, no cumplimiento íntegro de WPCS. Para obtener el informe sin tolerancia:

```sh
composer standards
python3 -B scripts/quality/check.py --strict-standards
```

Ambos devuelven error mientras exista deuda. No actualizar automáticamente `wpcs-baseline.json` para hacer pasar un cambio. Revisar cada diagnóstico, resolver primero seguridad y después documentación/estilo, y reducir la línea base en el mismo cambio. Para obtener los diagnósticos actuales con archivo y regla, ejecutar `vendor/bin/phpcs --standard=phpcs.xml.dist --report=full`. Los reportes de la auditoría original están en el archivo privado descrito en [archivo histórico](archive/README.md). Las pruebas reales verifican el guard central; `phpcs.xml.dist` lo declara como verificador de nonce, sin declararlo sanitizador general.

Para la integración completa, un operador autorizado necesita el **paquete privado de recuperación completo**, incluida su llave, JSON de inventario y `runtime-helper.py`. Estos materiales no forman parte del repositorio público:

```sh
python3 -B scripts/tests/test_stage5.py --isolated \
  --snapshot .private/etapa-5-20261117T185629Z
```

También puede usarse `python3 -B scripts/quality/check.py --integration --snapshot RUTA_PRIVADA`. El runner autentica y restaura el respaldo en una BD desechable, comprueba sus archivos, copia el código actual y ejecuta las pruebas de etapas 2–5. No publica puertos ni monta volúmenes originales. Elimina sus contenedores/red y compara tablas, configuración e identidades del origen. Nunca ejecutar `stage*-integration.php` directamente contra el sitio original. Una copia limpia sin el paquete privado puede ejecutar los checks de código, pero no restaurar datos que no posee.

`docker-compose.lock.yml` es una superposición opcional con las referencias inmutables observadas. Se validó su configuración; no se utilizó para recrear esta instalación. No ejecutar `up` con ella sobre volúmenes existentes sin revisar el plan de cambio. Para validar sin imprimir secretos:

```sh
docker compose -f docker-compose.yml -f docker-compose.lock.yml config --quiet
```

## Assets, traducciones y CSS

Editar los assets administrativos del MU-plugin. Las 18 rutas antiguas del tema se conservan por compatibilidad y se regeneran con:

```sh
python3 -B scripts/quality/sync-legacy-assets.py
python3 -B scripts/quality/sync-legacy-assets.py --check
mkdir -p .private
python3 -B scripts/quality/build-translations.py
```

Las copias JS antiguas incorporan un fallback de traducción/escape para páginas anteriores sin paquetes `wp-i18n`/`wp-escape-html`. El [manifiesto de compatibilidad](../resources/quality/compatibilidad-assets.json) identifica fuente y resultado. No editarlas a mano.

El español de la instalación se conserva. `resources/translations/en_US.json` contiene las traducciones de interfaz mantenidas por el proyecto; el POT reúne los textos extraídos del código. El inglés es **parcial**: el contenido de la BD y los textos restantes no se traducen automáticamente. Mantener los identificadores de iconos, nombres de campos y URLs fuera de gettext. El módulo `model/i18n.php` añade dependencias, versión y catálogo solo a los scripts encolados propios. WordPress resuelve el hash de las traducciones JS respecto de `assets/js/`, no de `wp-content/`.

El compilador usa WP-CLI/Gettext fijados por Composer. En PHP 8.5 esa dependencia antigua emite una deprecación de cast; la supresión de `E_DEPRECATED` se limita al compilador de catálogos. El lint del código propio conserva todos los diagnósticos. Fuentes: [internacionalización de WordPress](https://developer.wordpress.org/apis/internationalization/) y [wp_set_script_translations](https://developer.wordpress.org/reference/functions/wp_set_script_translations/).

Los estilos estáticos de Concejo, Biografía y Agenda están en `admin-content.css`, encolados solo en sus editores. El widget SEO usa una hoja solo en el escritorio. Se conservan estilos inline calculados desde configuración validada y reglas `!important` necesarias para visibilidad, emergencia y movimiento reducido. No eliminarlas mediante reemplazo masivo.

Para formatear, preparar primero una copia dentro de `.private/`, nunca el código servido. `format-private.py` restringe PHPCBF a PHP y revierte archivos cuyo fingerprint de instrucciones cambie. El fingerprint excluye comentarios, espacios y HTML: **es obligatorio comparar además el HTML renderizado y revisar plantillas**. No constituye prueba de equivalencia completa por sí solo.

## Publicación, instalación y migraciones

El flujo está descrito en la [guía de despliegue](DESPLIEGUE.md). `scripts/cpanel/deploy.sh --dry-run` comprueba el destino sin publicar. La publicación real solo copia tema y MU-plugin propios, con respaldo privado previo; rechaza importación SQL, snapshots completos y enlaces simbólicos. Antes de una publicación externa confirmar el destino y probar PHP web, respaldo y recuperación allí. La reorganización del repositorio no valida ni interviene hosting.

La página **Herramientas → Configuración inicial** ejecuta operaciones independientes y explícitas. Los ejemplos se crean en borrador y se preserva contenido existente, incluso papelera. No reiniciar opciones de versión ni ejecutar seeds desde `init` para corregir una página. La migración de Participación y la actualización de rutas se realizan desde esa página, tras respaldo y ensayo aislado. La reorganización documental no requiere migraciones de datos ni creación de contenido.

## Recuperación sin perder contenido nuevo

1. Registrar sitio, proyecto Docker, volúmenes, versión de código y hora del incidente. Detener acciones editoriales solo si la recuperación lo exige.
2. Autenticar el respaldo con `scripts/security/verify-backup.py` y su llave. Guardar una nueva copia del estado actual antes de reemplazar nada.
3. Para un problema de código, restaurar **solo** tema y MU-plugin propios desde el respaldo de código compatible. No importar la BD ni sobrescribir `wp-config.php`, core, uploads u otros plugins. Comparar archivos antes de copiar y conservar archivos nuevos para revisión.
4. Reiniciar de forma controlada la caché de PHP del servicio afectado y comprobar portada, búsqueda, menús, editores, guardado y permisos. Comparar conteos/checksums institucionales y enlaces contra la línea base.
5. Para corrupción de datos, restaurar primero en una copia aislada. Reconciliar las ediciones posteriores y aprobar el destino antes de cualquier importación real. Nunca borrar volúmenes como método de recuperación.

El respaldo histórico de etapa 5 se encuentra, en el equipo donde se generó, en `.private/etapa-5-20261117T185629Z/`: SQL, archivos WordPress y código cifrados, HMAC y llave privada. La restauración del paquete WordPress/BD fue comprobada en una copia desechable. Mantener llave y copia protegida en ubicaciones independientes; no publicar `.private/`.

## Limpieza y límites conocidos

La [política del repositorio](REPOSITORIO.md) define los archivos incluidos y excluidos, la ubicación de evidencias locales y las excepciones de compatibilidad. Las guías vigentes permanecen en `docs/`; los informes fechados están en `docs/archive/`. Los manifiestos que consumen las herramientas se mantienen en `resources/quality/`.

No retirar funciones públicas por ausencia de referencias internas: `sitio_cero_get_participacion_ciudadana_content()` y `sitio_cero_sanitize_css_shorthand()` siguen disponibles. Comprobar consumidores externos, temas hijos e integraciones antes de retirarlas. También se preservan contenido HTML y assets con referencias dinámicas.

La auditoría de noviembre de 2026 documentó coincidencias de credenciales en versiones históricas de configuración y paquetes antiguos alcanzables desde Git. El escaneo histórico cubre las cuatro rutas conocidas, sin certificar todos los blobs o comprimidos. S01 permanece abierto hasta coordinar revocación externa y limpieza del historial compartido. Reorganizar archivos no elimina los secretos de commits anteriores ni verifica el servidor.
