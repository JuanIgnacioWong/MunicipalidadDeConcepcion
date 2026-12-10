# Concepción — entorno local y publicación de código

El tema está en `wp-content/themes/sitio-cero/`. El modelo de contenido y su administración están en el MU-plugin `wp-content/mu-plugins/sitio-cero-content.php` y su carpeta `sitio-cero-content/`. Los datos de WordPress y MySQL se conservan en volúmenes Docker.

El [manual de operación y calidad](docs/OPERACION-Y-CALIDAD.md) reúne contratos, permisos, traducciones, dependencias fijadas, checks y recuperación. La [etapa 5](docs/security/etapa-5-resultados.md) registra la validación local y la [reauditoría de los 25 hallazgos](docs/security/etapa-5-reauditoria.md), incluidos los pendientes de historial/otros entornos y WPCS.

## Entorno local principal

- Proyecto Docker: `concepcioncl`.
- Sitio: [http://localhost:8080](http://localhost:8080).
- Configuración privada: `.env`, excluida de Git y con permisos de lectura solo para su propietario.
- Plantilla sin secretos: `.env.example`.

La instalación existente ya tiene su configuración privada. No la sustituya por una plantilla vacía ni genere contraseñas nuevas sin actualizar también las cuentas de MySQL. Cambiar una variable de inicio no cambia la contraseña de una base de datos ya creada.

Para comprobar la configuración y levantar esta instalación:

```bash
docker compose config --quiet
docker compose up -d --pull never
docker compose ps
```

La configuración enlaza el puerto a `127.0.0.1`, desactiva la depuración visible y el editor de archivos PHP de WordPress. La edición de contenido permanece disponible. Las ocho claves de autenticación se reciben desde el archivo privado.

El directorio de MU-plugins se monta en solo lectura. El modelo debe publicarse junto al tema; conserva los CPT, la taxonomía y los metadatos aunque se cambie el tema. Requiere WordPress 6.4 o posterior y PHP 8.2 o posterior; el entorno verificado usa WordPress 6.9.1 y PHP 8.2.30.

No eliminar los volúmenes para resolver problemas de configuración. La recuperación debe comenzar por un respaldo comprobado.

## Instalación secundaria

`projects/sitio-cero/` contiene otra configuración independiente. Antes de iniciarla o recrearla, comprobar nombre del proyecto, puerto, volúmenes y carpeta del tema montada: un contenedor existente puede pertenecer a otra copia de trabajo. No compartir un nombre de proyecto con una instalación diferente.

Su plantilla de variables es `projects/sitio-cero/.env.example`; el archivo real `.env` permanece privado. Sus credenciales no se rotan automáticamente al modificar esta carpeta.

## Publicación en cPanel

`.cpanel.yml` y `scripts/cpanel/deploy.sh` publican exclusivamente:

- El tema `sitio-cero`.
- El cargador `sitio-cero-content.php`, su carpeta de módulos y assets propios, y el puente `cpt-menu-alpha-order.php`.

El script no importa SQL, no cambia `wp-config.php`, no publica el núcleo y no elimina archivos del destino. Conserva medios, temas ajenos, plugins ajenos, personalizaciones existentes y configuración. Rechaza las antiguas opciones de despliegue completo o importación.

El destino heredado en `.cpanel.yml` se conserva como referencia; no fue conectado, validado ni publicado durante la etapa local. Confirmarlo antes de utilizarlo en un servidor.

Primero simular contra la instalación destino ya existente:

```bash
DEPLOYPATH=/ruta/absoluta/al/wordpress bash scripts/cpanel/deploy.sh --dry-run
```

El despliegue real crea previamente una copia privada del código administrado en `.private/deploy-backups/`, fuera de la carpeta pública. Requiere `rsync` y PHP CLI 8.2 o posterior, comprueba el destino, manifiesto, módulos, versión declarada de WordPress y sintaxis, y rechaza enlaces simbólicos en las rutas administradas. Copia las dependencias antes del cargador y de `functions.php`. La versión efectiva de PHP del servidor web debe comprobarse antes de publicar en un hosting.

## Paquetes de código

```bash
bash scripts/cpanel/package-code.sh
```

Los paquetes se guardan en `.private/packages/` y contienen únicamente el tema y el MU-plugin propio. El antiguo comando `package-full-deploy.sh` delega al empaquetado seguro y ya no exporta WordPress completo ni SQL.

Los respaldos completos antiguos se conservan localmente para recuperación, con acceso privado y fuera del versionado. No son entradas del despliegue.

## Respaldos y recuperación

La etapa 1 conserva un respaldo cifrado del repositorio, otro de WordPress y otro de la BD en `.private/etapa-1-*/`. Los archivos `.hmac` permiten comprobar autenticidad e integridad con `recovery.key`.

```bash
python3 -B scripts/security/verify-backup.py /ruta/backup.enc --key /ruta/recovery.key
```

Para un respaldo `.tar.gz.enc`, `--restore-to /ruta/nueva` permite recuperar en una carpeta que todavía no exista. Para SQL, `--decrypt-to /ruta/nueva.sql` crea un archivo privado nuevo; no importa datos ni reemplaza archivos existentes. Requiere Python 3.12 o posterior y OpenSSL con PBKDF2.

Guardar una copia protegida del respaldo y otra de su llave en ubicaciones independientes. La copia local no protege por sí sola frente a pérdida del equipo.

## Integridad del contenido — etapa 2

Las visitas públicas ya no ejecutan instalaciones de ejemplos, normalizaciones editoriales ni migraciones del tema. La herramienta **Herramientas → Configuración inicial** permite comprobar o completar una sección mediante una acción individual con permisos de administrador y nonce.

La herramienta conserva las secciones y ubicaciones de menú existentes. Los ejemplos de contenido nuevos se crean en borrador; no es necesario ejecutar estas acciones sobre un sitio ya configurado. Los formularios conservan los campos que no se envían y distinguen los checkboxes desmarcados y las colecciones vaciadas intencionalmente. Recargar las pestañas de edición abiertas antes de este cambio.

El informe con las diez subetapas, inventario, pruebas y límites está en `docs/security/etapa-2-resultados.md`.

## Modelo y validación de campos — etapa 3

El contrato de los formularios y metadatos está en `wp-content/mu-plugins/sitio-cero-content/config/fields.json`. Los guardados validan forma, nonce, tipo de contenido, autosave y permiso por objeto. Los campos que no se envían se conservan; los metadatos propios permanecen fuera de REST y los campos editoriales admitidos participan en revisiones.

El CSS personalizado requiere `manage_options` y debe limitarse al contenedor. Los campos HTML personalizados conservan KSES y solo permiten los proveedores de iframe documentados. Las asociaciones de imágenes y documentos verifican archivo, tipo, MIME y autorización. Se mantienen las capacidades y el contenido nativo de WordPress.

El [informe de etapa 3](docs/security/etapa-3-resultados.md) incluye el checklist, arquitectura, roles, conservación y límites. El [contrato de campos](docs/security/etapa-3-campos.md) detalla cada entrada y meta key.

## Verificaciones reproducibles

```bash
python3 -B scripts/tests/test_stage1.py
docker compose config --quiet
```

Las pruebas de despliegue usan carpetas temporales, nunca el sitio ni su BD. El informe de alcance, evidencias y pendientes está en `docs/security/etapa-1-resultados.md`.

La prueba de integración de la etapa 2 recupera el respaldo privado en una instalación Docker temporal sin puertos publicados ni montajes de los volúmenes originales:

```bash
python3 -B scripts/tests/test_stage2.py --isolated \
  --snapshot .private/etapa-2-20261116T220402Z \
  --theme wp-content/themes/sitio-cero
```

Requiere las imágenes Docker locales y los respaldos y llave privados de esta etapa. Las escrituras de fixtures se hacen únicamente en la copia temporal, que se elimina al terminar. No ejecutar el PHP de integración directamente sobre el sitio existente.

La matriz ampliada de seguridad, roles, AJAX, clonado, REST y cambio de tema se reproduce con el respaldo de etapa 3:

```bash
python3 -B scripts/tests/test_stage3.py --isolated \
  --snapshot .private/etapa-3-20261116T230316Z \
  --candidate .
```

La limpieza del historial compartido y las credenciales de otros entornos requieren un trabajo separado y coordinado. El cambio local no elimina los secretos presentes en commits antiguos.

### Etapa 4: rendimiento y accesibilidad

Resultados locales, checklist de diez subetapas, mediciones y pruebas reproducibles: [etapa-4-resultados.md](docs/security/etapa-4-resultados.md). No corresponde a una publicación en el hosting.
