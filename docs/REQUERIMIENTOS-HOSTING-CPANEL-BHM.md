# Requisitos técnicos de hosting y cPanel

Revisión documental: 11 de diciembre de 2026, basada en el código y los scripts de este checkout. BHM sigue siendo un proveedor por confirmar: no se verificó un plan, sus recursos ni un servidor en esta limpieza.

## Requisitos del proyecto

| Componente | Requisito que declara o valida el código |
|---|---|
| WordPress | La cabecera del tema declara 6.5+; el MU-plugin y el preflight de publicación exigen 6.4+. El conjunto debe cumplir 6.5+. |
| PHP | El MU-plugin y las herramientas de publicación requieren PHP 8.2+. Verificar PHP CLI y PHP del servidor web por separado. |
| Base de datos | El entorno local configura MySQL 8.0. La versión, collation y compatibilidad de la BD del hosting deben probarse en staging. |
| Servidor web | Instalación WordPress operativa, HTTPS y rutas permanentes funcionales. |
| Archivos | Permisos de lectura para tema/MU-plugins y permisos de escritura de medios administrados por WordPress. |
| Publicación por scripts | Bash, PHP CLI 8.2+, `rsync`, `tar`, `mktemp` y herramientas estándar usadas por `scripts/cpanel/`. |
| Publicación desde cPanel | Integración pendiente: al preparar el despliegue, reincorporar `.cpanel.yml` y confirmar Git Version Control, acceso al repositorio y destino existente. |
| Recuperación | Una ubicación privada fuera del sitio público para respaldos y un procedimiento de restauración ensayado. |

La cabecera del tema conserva metadatos de compatibilidad antiguos. Los mínimos declarados no certifican todas las combinaciones de WordPress, PHP y plugins. Las versiones observadas en noviembre de 2026 están en [el registro histórico](archive/security/versiones.json).

## Qué se publica

El tema y los MU-plugins propios se publican juntos sobre una instalación existente. El despliegue no importa SQL, no reemplaza núcleo ni configuración, y no borra archivos del destino. Las antiguas instrucciones basadas en `IMPORT_DB_ON_DEPLOY=1` o paquetes WordPress completos quedan retiradas del procedimiento vigente. Consultar [despliegue](DESPLIEGUE.md).

Docker, Node.js, Python, Composer y `vendor/` se utilizan en desarrollo o mantenimiento. El código publicado no requiere ejecutar estas herramientas para servir cada petición. El cliente MySQL no es una dependencia del despliegue de código vigente; una recuperación de BD necesita su propio procedimiento.

## Confirmar con el proveedor

- [ ] Versiones y extensiones efectivas de PHP para WordPress y procesamiento de medios.
- [ ] Memoria, tiempos de ejecución, tamaño de subidas y límite de variables suficientes para los formularios reales.
- [ ] Versión de BD y compatibilidad de datos, charset y collation.
- [ ] Capacidad de disco, inodos, CPU, memoria, concurrencia y crecimiento documental.
- [ ] HTTPS, renovación del certificado, permalinks y política de cachés.
- [ ] Acceso a Git, Bash, PHP CLI, `rsync` y tareas de `.cpanel.yml` si se utilizará ese flujo.
- [ ] Directorio privado de recuperación fuera de la carpeta pública, retención y copia externa de respaldos.
- [ ] Permisos de archivos, cron, salida HTTPS y correo autenticado si se usan notificaciones.
- [ ] Prueba en staging de portada, búsqueda, menús, editor, guardado, medios, permisos, publicación y recuperación.

El [informe de hosting del 14 de octubre de 2026](archive/hosting/REQUERIMIENTOS-HOSTING-CPANEL-BHM-20261014.md) conserva el dimensionamiento propuesto y la auditoría anterior a la extracción del modelo. Sus conteos, versiones y flujo de publicación son históricos; no deben utilizarse como ficha actual ni como compatibilidad contractual confirmada.
