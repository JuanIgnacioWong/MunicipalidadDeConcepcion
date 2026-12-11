# Recursos de mantenimiento

| Ruta | Función | Mantenimiento |
|---|---|---|
| `translations/en_US.json` | Traducciones de interfaz en inglés. | Editar la fuente y ejecutar `python3 -B scripts/quality/build-translations.py`. |
| `quality/compatibilidad-assets.json` | Fuentes, copias y hashes de assets administrativos. | Regenerar con `python3 -B scripts/quality/sync-legacy-assets.py`. |
| `quality/wpcs-baseline.json` | Deuda WPCS por archivo, regla y tipo. | Conservar el umbral; reducir tras resolver diagnósticos revisados. |

Los catálogos compilados se versionan en `wp-content/mu-plugins/sitio-cero-content/languages/`: se publican sin instalar compiladores en el hosting. El inglés cubre parcialmente la interfaz; no traduce la BD.

La línea base WPCS procede del 17 de noviembre de 2026. Es un control de regresión, no un informe de ejecución actual ni una certificación. Guardar diagnósticos y capturas en el archivo privado, según la [política del repositorio](../docs/REPOSITORIO.md).
