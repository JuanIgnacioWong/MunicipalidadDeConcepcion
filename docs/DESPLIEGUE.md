# Paquetes y despliegue de código

Los scripts de `scripts/cpanel/` publican el tema `sitio-cero`, el cargador `sitio-cero-content.php`, su carpeta de módulos y el puente `cpt-menu-alpha-order.php`. Publicar juntos el tema y el modelo.

## Crear un paquete

```sh
bash scripts/cpanel/package-code.sh
```

Se guarda en una carpeta única dentro de `.private/packages/`. Requiere PHP CLI 8.2+ y valida el manifiesto de módulos. Incluye catálogos y assets del código propio; excluye BD, configuración, núcleo y medios de la instalación. `package-full-deploy.sh` permanece como alias del mismo empaquetado.

## Validar un destino

Requiere WordPress existente, PHP CLI 8.2+ y `rsync`. El validador exige WordPress 6.4+ para el modelo; la cabecera del tema declara 6.5+. Utilizar un destino que cumpla ambos requisitos y comprobar también PHP del servidor web.

```sh
DEPLOYPATH=/ruta/absoluta/al/wordpress bash scripts/cpanel/deploy.sh --dry-run
```

La simulación valida sin publicar. El script rechaza enlaces simbólicos en rutas administradas, destinos dentro del repositorio, importación SQL y las antiguas opciones de publicación completa.

## Publicar

Después de revisar el destino, disponer de respaldo comprobado y ensayar en staging:

```sh
DEPLOYPATH=/ruta/absoluta/al/wordpress bash scripts/cpanel/deploy.sh
```

Crea un respaldo privado del código administrado en `.private/deploy-backups/`, fuera del sitio público. Copia dependencias antes de cargadores y conserva archivos que solo existan en el destino. Retirar archivos antiguos del hosting necesita una revisión propia.

Conserva BD, `wp-config.php`, núcleo, uploads y componentes ajenos. Las migraciones y recuperación de datos requieren procedimientos separados. No utilizar un respaldo completo como entrada de este despliegue.

## cPanel y comprobaciones posteriores

`.cpanel.yml` conserva el destino heredado `REDACTED_PRIVATE_PATH`. Confirmar cuenta, dominio y ruta antes de ejecutar sus tareas. La reorganización no valida ese destino ni publica cambios en el servidor.

Comprobar portada, búsqueda, navegación, formularios administrativos, medios, permisos y cachés después de publicar. Para recuperación, seguir [operación y calidad](OPERACION-Y-CALIDAD.md). Consultar las capacidades por confirmar en [requisitos de hosting](REQUERIMIENTOS-HOSTING-CPANEL-BHM.md).
