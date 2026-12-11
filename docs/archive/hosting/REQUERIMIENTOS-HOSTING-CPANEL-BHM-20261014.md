# Requerimientos técnicos de hosting

> Documento histórico. Conserva resultados y límites de su fecha original; no describe automáticamente el estado actual. Consultar el [archivo documental](../README.md) para localizar evidencias privadas y las guías vigentes.

## Proyecto

Sitio municipal WordPress personalizado, tema `Sitio Cero`, con cPanel como superficie de administración y BHM como proveedor objetivo.

Fecha de auditoría: 14 de octubre de 2026.

## Alcance y criterio

Este documento se elaboró a partir del checkout local disponible en el repositorio. Se revisaron el tema, el mu-plugin, la configuración Docker, los scripts de despliegue y el paquete WordPress completo disponible en `deploy/full/latest.tar.gz`.

No se ha validado todavía una ficha técnica pública inequívoca del plan BHM concreto. Por lo tanto, los valores de BHM deben confirmarse con el proveedor antes de contratar o declarar compatibilidad. Las cifras de recursos son objetivos operativos para solicitar al proveedor, no límites universales de cPanel.

## Resumen ejecutivo

El proyecto es compatible con un hosting Linux con cPanel, Apache o una combinación Nginx/Apache equivalente, PHP-FPM y MySQL/MariaDB. No requiere Node.js, Docker, Redis, WebSockets ni un proceso de aplicación permanente en producción.

La especificación recomendada para contratar hoy es:

- PHP 8.3 con PHP-FPM, OPcache y las extensiones indicadas en este documento.
- MySQL 8.0 o MariaDB 10.11, con InnoDB y `utf8mb4`.
- Apache con `mod_rewrite`, o Nginx configurado para entregar los permalinks de WordPress.
- HTTPS con AutoSSL/Let's Encrypt, HTTP/2 o HTTP/3 y redirección permanente a HTTPS.
- Al menos 10 GB de espacio de cuenta, 150.000 inodos y backups fuera de la cuota principal.
- Git Version Control de cPanel, `.cpanel.yml`, Terminal/SSH y cliente `mysql` si se conservará el despliegue automático actual.
- Cron real de cPanel cada cinco minutos para reemplazar el disparo dependiente de visitas de WP-Cron.

## 1. Auditoría técnica del checkout

### 1.1 Arquitectura detectada

- CMS: WordPress.
- Tema: `wp-content/themes/sitio-cero`.
- Código PHP principal del tema: `functions.php`, aproximadamente 12.486 líneas.
- Mu-plugin propio: `wp-content/mu-plugins/cpt-menu-alpha-order.php`.
- Tipos de contenido personalizados para noticias, avisos, concursos, direcciones municipales, municipalidad, agenda, plan regulador, láminas y contenidos auxiliares.
- Dos operaciones AJAX administrativas autenticadas mediante nonce y comprobación de capacidades.
- Uso de la biblioteca de medios de WordPress, generación de metadatos de imágenes y miniaturas.
- Uso de enlaces y contenidos externos HTTPS, entre ellos Google Maps, Google Material Symbols y portales municipales/estatales.
- No se detectaron `composer.json`, `package.json`, `vendor/`, una aplicación Node, workers, colas, Redis ni WebSockets.

### 1.2 Versiones observadas

- El tema declara `Requires at least: 6.5`, `Tested up to: 6.8` y `Requires PHP: 8.0` en `wp-content/themes/sitio-cero/style.css`.
- El entorno local usa la imagen `wordpress:php8.2-apache` y MySQL 8.0.
- El desarrollo local mantiene `WORDPRESS_DEBUG=1`; ese valor no debe pasar a producción.
- WordPress.org recomienda actualmente PHP 8.3 o superior, MySQL 8.0 o superior o MariaDB 10.11 o superior, HTTPS y Apache/Nginx con soporte para permalinks.

### 1.3 Huella de datos auditada

El paquete `deploy/full/latest.tar.gz`, generado el 24 de mayo de 2026, contiene aproximadamente:

| Elemento | Tamaño observado | Implicancia |
|---|---:|---|
| Paquete comprimido completo | 76 MB | Debe caber en el repositorio y en el proceso de deploy |
| WordPress descomprimido | 134 MB | Es el espacio mínimo aproximado del snapshot actual |
| `wp-content/uploads` | 48 MB | Crecerá con noticias, avisos y documentos |
| Exportación SQL | 2,8 MB | Actualmente pequeña; debe poder importarse por CLI |

Estos tamaños son una fotografía del snapshot auditado, no un límite de crecimiento. El sitio publica documentos e imágenes y debe contratarse espacio para varias copias, actualizaciones, temporales, logs y crecimiento editorial.

### 1.4 Despliegue actual y riesgos detectados

El `.cpanel.yml` actual activa el modo de despliegue completo, importa la base de datos y entrega las variables de conexión al script `scripts/cpanel/deploy.sh`. El script utiliza Bash, `tar`, `mktemp`, `find`, `cp`, `mv`, `sed`, `grep` y, cuando la importación está habilitada, el cliente `mysql`.

Hallazgos que deben resolverse antes de producción:

1. `/.cpanel.yml` contiene una credencial de base de datos en texto claro. Debe considerarse expuesta: rotar la contraseña, eliminarla del historial del repositorio y usar secretos/variables protegidas del entorno de despliegue.
2. El repositorio versiona un paquete WordPress completo con base de datos, uploads y `wp-config.php`. El repositorio debe ser privado y los artefactos con datos operativos no deberían publicarse como código fuente.
3. El README documenta `IMPORT_DB_ON_DEPLOY=0`, mientras que el `.cpanel.yml` actual lo establece en `1`. Debe existir una única política de despliegue y una confirmación explícita antes de importar una base de datos sobre producción.
4. La importación automática de SQL puede sobrescribir el contenido publicado si se ejecuta sobre la base de datos equivocada. Para producción se recomienda separar deploy de archivos y restauración de base de datos, salvo que exista un procedimiento de aprobación y backup previo.
5. La configuración local mantiene cambios no relacionados (`.DS_Store` y `outputs/`). Antes de utilizar Git Version Control de cPanel se debe desplegar un commit limpio, sin artefactos generados ni secretos.
6. La prueba de sintaxis PHP y la configuración Docker local son correctas; la disponibilidad pública del dominio y la operación real del servidor BHM todavía deben validarse con una prueba de staging.

## 2. Requerimientos mínimos

Estos son los mínimos para ejecutar este proyecto con un margen operacional básico. “Mínimo” no significa que sea la opción recomendada para un sitio público municipal.

### 2.1 Plataforma y servidor web

- Cuenta Linux con cPanel; si BHM ofrece WHM administrado, debe permitir habilitar las funciones descritas abajo.
- Apache con `mod_rewrite`, o Nginx delante de Apache con reglas equivalentes para los permalinks de WordPress.
- PHP ejecutado por el usuario de la cuenta, no por un usuario compartido del servidor.
- PHP-FPM disponible para el dominio.
- HTTPS funcional para el dominio principal y cualquier subdominio de staging.
- Document root definido de forma inequívoca, por ejemplo `public_html/demo`, con WordPress completo instalado allí y sin exponer el repositorio `.git`.
- Acceso HTTP/HTTPS entrante por 80/443. No se requieren puertos públicos para Node, Docker, Redis o WebSockets.

### 2.2 PHP

| Requisito | Mínimo técnico | Recomendado |
|---|---|---|
| Versión | PHP 8.0 para respetar la cabecera del tema | PHP 8.3; probar una versión mayor antes de adoptarla |
| Memoria PHP | `memory_limit=256M` | `memory_limit=512M` |
| Tiempo de ejecución | `max_execution_time=120` | 180–300 segundos para importaciones y procesamiento de imágenes |
| Entrada | `max_input_vars=3000`, `max_input_time=120` | `max_input_vars=5000`, `max_input_time=180` |
| Subidas | `upload_max_filesize=64M`, `post_max_size=64M` | 128M para ambos valores, sujeto a la política de archivos |
| Caché de bytecode | OPcache disponible | OPcache habilitado y dimensionado por el proveedor |

Extensiones y módulos que BHM debe confirmar en el selector de PHP:

- Obligatorios: `mysqli`, `json`, `curl`, `openssl`, `mbstring`, `xml`/DOM, `fileinfo`, `filter`, `hash`, `session` y `tokenizer`.
- Tratamiento de imágenes: `GD` o `Imagick`; se recomienda disponer de ambos, con Imagick limitado por política de recursos si el proveedor lo permite.
- Recomendados para operación y compatibilidad: `zip`, `exif`, `intl` y `sodium`.
- Debe estar habilitada la escritura de `wp-content/uploads` por el usuario PHP de la cuenta.
- Debe permitirse la lectura de archivos locales, la creación de temporales y la ejecución normal de las funciones requeridas por WordPress; no se debe desactivar indiscriminadamente `file_get_contents`, `fopen` o funciones de imagen.

### 2.3 MySQL/MariaDB

- Una base de datos MySQL 8.0 o MariaDB 10.11 como mínimo contractual actual.
- Motor InnoDB.
- Juego de caracteres `utf8mb4` y una collation compatible con el dump existente.
- Usuario MySQL separado para WordPress, con privilegios sobre su propia base de datos; no usar el usuario root.
- Host local, normalmente `localhost` en cPanel, o el hostname que informe BHM.
- Puerto 3306 accesible desde PHP y desde el cliente `mysql` del entorno de deploy si se usa importación automática.
- `max_allowed_packet` de al menos 64M; 128M es preferible para contenidos serializados y futuras importaciones.
- Capacidad para importar un SQL de al menos 16M mediante phpMyAdmin o, preferiblemente, mediante CLI. El dump actual es menor, pero el valor debe contemplar crecimiento.

### 2.4 cPanel, archivos y despliegue

- File Manager, phpMyAdmin, Domains/Subdomains, SSL/TLS, MultiPHP Manager o PHP Selector y Cron Jobs.
- Git Version Control habilitado si se mantendrá el flujo del repositorio.
- `.cpanel.yml` permitido en la raíz del repositorio.
- Bash y herramientas estándar: `bash`, `tar`, `gzip`, `mktemp`, `find`, `cp`, `mv`, `sed` y `grep`.
- Cliente `mysql` disponible si `IMPORT_DB_ON_DEPLOY=1`.
- Posibilidad de configurar credenciales del deploy fuera del código versionado.
- Espacio temporal libre suficiente para extraer el paquete completo; solicitar al menos 500 MB libres durante el deploy.
- Git con repositorio privado y acceso de lectura configurado mediante SSH deploy key o mecanismo equivalente.

### 2.5 Dominio, correo y red

- Registro DNS A o CNAME para el dominio y, si corresponde, un subdominio de staging.
- AutoSSL/Let's Encrypt o certificado administrable por cPanel.
- Resolución DNS y salida HTTPS desde el servidor para actualizaciones de WordPress, comprobaciones y servicios externos.
- Si se enviarán notificaciones de WordPress, salida SMTP por 587 o 465 y un relay autenticado. No se debe asumir que `mail()` de PHP tendrá buena entregabilidad.
- Si el correo institucional está en Microsoft 365, los registros MX, SPF, DKIM, DMARC, autodiscover y verificación deben conservarse; el cambio web no autoriza a modificar esos registros.

## 3. Requerimientos recomendados

### 3.1 Recursos de cuenta

| Recurso | Mínimo solicitado | Recomendado para operación municipal |
|---|---:|---:|
| Espacio de cuenta | 2 GB | 10 GB; 20 GB si el repositorio documental crecerá con rapidez |
| Inodos | 50.000 | 150.000 o más |
| CPU garantizada/equivalente | 1 vCPU | 2 vCPU o recursos CloudLinux equivalentes |
| Memoria | 1 GB | 2 GB o más |
| PHP workers | 4 | 8; confirmar límite por dominio |
| Procesos de entrada | 20 | 40 o más |
| Transferencia | 100 GB/mes | Sin límite artificial o al menos 500 GB/mes |
| Bases de datos | 1 | 2–3 para producción, staging y pruebas |

El proveedor debe informar los límites de CPU, RAM, I/O, procesos concurrentes, PHP workers y número de conexiones MySQL. “Espacio ilimitado” sin límites publicados de CPU, inodos o procesos no es suficiente para aceptar el servicio.

### 3.2 Rendimiento

- PHP-FPM y OPcache activos.
- Compresión Brotli o Gzip y HTTP/2; HTTP/3 es deseable.
- Caché de página compatible con WordPress y posibilidad de purga desde cPanel o por soporte.
- Caché de objetos persistente opcional; Redis no es requisito del código actual.
- CDN opcional para imágenes y documentos si el tráfico ciudadano aumenta.
- Exclusión de `wp-admin`, usuarios autenticados y operaciones AJAX administrativas de la caché de página.
- Mecanismo claro para purgar caché Nginx/FastCGI/CDN después de un deploy.

### 3.3 Backups y continuidad

- Backup diario completo de archivos y base de datos, con al menos siete días de retención.
- Copia fuera del mismo servidor o de la misma cuota de cPanel.
- Reposición independiente de archivos y base de datos.
- Restauración de prueba antes de la puesta en marcha y, después, al menos trimestral.
- Backup inmediato antes de cualquier importación SQL, actualización mayor o cambio de tema.
- Definir RPO/RTO con BHM. Como objetivo inicial: RPO de 24 horas y RTO de cuatro horas; para un servicio municipal crítico conviene contratar mejores valores.

### 3.4 Seguridad operativa

- 2FA para cPanel, correo administrativo, Git y WordPress.
- ModSecurity/WAF activo y soporte para reglas de seguridad sin romper WordPress.
- Aislamiento de cuenta por usuario y permisos de archivos restrictivos.
- `WP_DEBUG=false` en producción; logs accesibles sin mostrarlos al visitante.
- Bloqueo o restricción de ejecución PHP dentro de `uploads`.
- No versionar credenciales, sesiones, SQL productivo ni `wp-config.php` con secretos.
- Política definida para actualizaciones de WordPress, tema, plugins y PHP.
- Acceso administrativo limitado por roles, contraseñas robustas y, cuando sea posible, restricción por IP o VPN.
- Escaneo antimalware y notificación de cambios de archivos.

## 4. No son requisitos de producción

El siguiente software aparece en el entorno de desarrollo o en herramientas de mantenimiento, pero no debe ser una condición del hosting compartido para servir el sitio:

- Docker y Docker Compose.
- Node.js, npm y Vite.
- Composer y `vendor/`.
- Redis, workers, colas y WebSockets.
- Un proceso Node o PHP residente.

Composer, WP-CLI, Node y Docker pueden mantenerse en desarrollo o CI. Si BHM ofrece SSH, WP-CLI es muy recomendable para diagnóstico, backups, búsquedas/reemplazos y mantenimiento, pero el frontend no depende de él para cada petición.

## 5. Checklist de aceptación para BHM

Solicitar una respuesta afirmativa y medible para cada punto:

- [ ] ¿El plan permite PHP 8.3 seleccionable por dominio?
- [ ] ¿Qué extensiones PHP están activas exactamente, incluyendo `mysqli`, `curl`, `mbstring`, `xml`, `fileinfo`, `zip`, GD/Imagick y OPcache?
- [ ] ¿Qué valores efectivos entrega `memory_limit`, `max_input_vars`, `upload_max_filesize`, `post_max_size` y `max_execution_time`?
- [ ] ¿El servidor usa Apache con `mod_rewrite` o una configuración Nginx/Apache equivalente?
- [ ] ¿Está habilitado PHP-FPM y cuántos PHP workers/procesos concurrentes corresponden a la cuenta?
- [ ] ¿Se puede crear una base MySQL 8.0 o MariaDB 10.11 con `utf8mb4` e InnoDB?
- [ ] ¿Está disponible el cliente `mysql` dentro del contexto de despliegue?
- [ ] ¿Está habilitado Git Version Control y se aceptan `.cpanel.yml` y repositorios privados?
- [ ] ¿Se dispone de SSH/Terminal y WP-CLI?
- [ ] ¿Se pueden guardar secretos del deploy fuera del repositorio?
- [ ] ¿Cuál es el límite de espacio, inodos, CPU, RAM, I/O, conexiones MySQL y PHP workers?
- [ ] ¿Cuánto espacio temporal existe para descomprimir un paquete de al menos 150 MB?
- [ ] ¿Hay AutoSSL/Let's Encrypt y renovación automática?
- [ ] ¿Hay backups diarios, retención, copia off-site y restauración solicitables?
- [ ] ¿Se permite un cron cada cinco minutos?
- [ ] ¿Está permitida la salida HTTPS y SMTP autenticada?
- [ ] ¿Qué mecanismo existe para purgar caché de página, Nginx/FastCGI y CDN?
- [ ] ¿Cuál es el procedimiento y el tiempo de atención ante una restauración o bloqueo de seguridad?

## 6. Prueba de staging antes de producción

La compatibilidad no debe declararse solo por disponer de cPanel. Antes de cambiar el dominio principal, crear un subdominio de staging y verificar:

1. Instalación de WordPress y activación del tema sin errores PHP.
2. Login, roles y permisos administrativos.
3. Permalinks y todos los tipos de contenido personalizados.
4. Guardado de metadatos extensos, ordenamiento AJAX y edición de menús.
5. Subida de imágenes, generación de miniaturas y publicación de documentos.
6. Búsqueda, REST de WordPress y recursos externos HTTPS.
7. Cron real y notificaciones de WordPress mediante SMTP o relay definido.
8. Caché, purga, SSL, redirección HTTP→HTTPS y encabezados de seguridad.
9. Backup y restauración de archivos y base de datos.
10. Deploy desde un commit limpio sin credenciales en el repositorio.

## Referencias técnicas

- [Requisitos oficiales de WordPress](https://wordpress.org/about/requirements/)
- [Configuración de servidor de WordPress](https://developer.wordpress.org/advanced-administration/server/)
- [Git Version Control de cPanel](https://docs.cpanel.net/cpanel/files/git-version-control/)
- [Guía de despliegue Git de cPanel](https://docs.cpanel.net/knowledge-base/web-services/guide-to-git-deployment/)
