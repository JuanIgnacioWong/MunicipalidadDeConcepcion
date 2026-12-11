# Política y organización del repositorio

Revisión de estructura: 11 de diciembre de 2026. El repositorio permite desarrollar, verificar y publicar el código propio del sitio. Los datos operativos y las entregas se conservan por separado.

## Criterio de inclusión

Un archivo debe quedar en Git si permite ejecutar el código propio, reconstruir sus recursos, verificar un cambio o mantener y recuperar el proyecto con un procedimiento documentado.

| Elemento | Decisión | Motivo |
|---|---|---|
| Tema y MU-plugins propios | Mantener en `wp-content/` | Código que se publica. |
| Imágenes, SVG y plantillas HTML | Mantener junto al código | Pueden cargarse mediante rutas y configuración dinámicas. |
| Catálogos POT, PO, MO y JSON de traducción | Mantener | Permiten mantener y servir traducciones sin compilar en el hosting. |
| Assets administrativos antiguos del tema | Mantener como copias generadas | Conservan URLs existentes; se verifican contra el MU-plugin. |
| Composer y su lock | Mantener | Definen y fijan herramientas de desarrollo. |
| Compose, superposición de imágenes y `.env.example` | Mantener | Describen el entorno sin credenciales. |
| Configuración de `projects/sitio-cero/` | Mantener | Instalación independiente; no se ha demostrado que pueda retirarse. |
| Scripts de publicación, recuperación y pruebas | Mantener | Verifican publicación y conservación de datos. |
| `.cpanel.yml` | Retirado hasta preparar el despliegue | Reincorporar una configuración genérica con el destino definido de forma privada en el servidor. |
| `package-full-deploy.sh` | Mantener como alias heredado | Redirige al paquete de código; una prueba comprueba que no incluya BD ni configuración. |
| Manifiesto de assets y línea base WPCS | Mantener en `resources/quality/` | Son entradas de las herramientas, no reportes descartables. |
| Guías y contrato de campos | Mantener en `docs/` | Documentación de mantenimiento. |
| Informes y hallazgos originales | Conservar en `docs/archive/` | Trazabilidad de decisiones, riesgos y aceptación pendiente. |
| Capturas y reportes de ejecuciones | Guardar fuera de Git | Evidencia local; las pruebas se conservan en `scripts/tests/`. |

## Archivos excluidos

- `.env`, variantes privadas, llaves y `.private/`.
- SQL, paquetes, logs y datos operativos de WordPress, incluidos `uploads/` y configuración local.
- `vendor/`, `node_modules/`, cachés de Python y herramientas.
- `output/`, `outputs/`, `tmp/`, `backups/` y `deploy/`: entregas, pruebas visuales, temporales y copias locales.
- Núcleo WordPress y componentes de terceros, instalados y mantenidos en el entorno correspondiente.
- Preferencias locales de editores y herramientas.

El directorio físico puede contener materiales ignorados. No eliminarlos con `git clean -fdx`: puede destruir respaldos, credenciales y entregas que no se recuperan desde Git.

## Limpieza del 11 de diciembre de 2026

Se separaron las guías vigentes de los informes históricos. El contrato de campos pasó a `docs/CONTRATO-DE-CAMPOS.md` y se actualizó desde el manifiesto ejecutable. Los archivos consumidos por calidad pasaron a `resources/quality/`, con sus referencias actualizadas.

Las capturas y reportes de las etapas 4 y 5 se conservaron localmente en `.private/repository-cleanup-20261211/removed/docs/security/`. El inventario `.private/repository-cleanup-20261211/manifest.json` registra sus rutas y hashes. Esa evidencia no acompaña a un clon nuevo. Las versiones observadas se conservan como referencia histórica en `docs/archive/security/versiones.json`.

Se retiró `deploy/full/.gitkeep`: el empaquetado vigente crea su destino en `.private/packages/`. Se conservaron los artefactos locales previos del usuario y el código del sitio.

Esta limpieza no reduce por sí sola el historial ni el tamaño de `.git`. Los paquetes antiguos y las coincidencias históricas de credenciales requieren un trabajo coordinado aparte; no se reescribió el historial.

La lista permitida de `.gitignore` admite el tema y los MU-plugins propios actuales. Al añadir un componente propio nuevo, incorporar su excepción explícita y sus instrucciones de publicación; no usar `git add -f` como sustituto de esa revisión.

## Antes de incorporar archivos

1. Comprobar `git status --short` y revisar el diff completo.
2. Para una ruta local, comprobar su exclusión con `git check-ignore -v RUTA`.
3. Mantener rutas y contratos de WordPress; no retirar funciones o assets solo por ausencia de referencias literales.
4. Actualizar enlaces y comandos si se mueve un archivo. Mantener fechados los resultados históricos.
5. Ejecutar `composer quality` y `git diff --check`. No aumentar la línea base WPCS para ocultar regresiones.
