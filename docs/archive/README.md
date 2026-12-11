# Archivo documental

Estos documentos registran decisiones y verificaciones de fechas anteriores. Conservan su alcance local, sus límites y pendientes; no prueban el estado actual del código ni producción. Las guías de mantenimiento están en el [índice vigente](../README.md).

## Auditoría local de noviembre de 2026

| Documento | Contenido |
|---|---|
| [Hallazgos originales](security/auditoria-original-hallazgos.json) | Inventario de los hallazgos que originaron las cinco etapas. |
| [Etapa 1](security/etapa-1-resultados.md) | Respaldo, configuración y publicación de código. |
| [Etapa 2](security/etapa-2-resultados.md) | Integridad del contenido y acciones administrativas explícitas. |
| [Etapa 3](security/etapa-3-resultados.md) | Modelo, campos, permisos y seguridad. |
| [Etapa 4](security/etapa-4-resultados.md) | Rendimiento y accesibilidad. |
| [Etapa 5](security/etapa-5-resultados.md) | Calidad, traducciones y pruebas consolidadas. |
| [Reauditoría](security/etapa-5-reauditoria.md) | Seguimiento de los 25 hallazgos y pendientes de S01/Q13. |
| [Versiones observadas](security/versiones.json) | Versiones e imágenes del entorno auditado. |

El [contrato de campos vigente](../CONTRATO-DE-CAMPOS.md), el [manifiesto de assets](../../resources/quality/compatibilidad-assets.json) y la [línea base WPCS](../../resources/quality/wpcs-baseline.json) se mantienen fuera del archivo porque siguen sirviendo al desarrollo.

## Hosting

El [informe del 14 de octubre de 2026](hosting/REQUERIMIENTOS-HOSTING-CPANEL-BHM-20261014.md) conserva el análisis y dimensionamiento propuesto antes de la reorganización del modelo. Consultar los [requisitos vigentes](../REQUERIMIENTOS-HOSTING-CPANEL-BHM.md) para el código actual.

## Evidencias fuera de Git

En la limpieza del 11 de diciembre de 2026, las capturas y reportes de las etapas 4 y 5 se apartaron a `.private/repository-cleanup-20261211/removed/docs/security/`, conservando sus subcarpetas. El inventario `.private/repository-cleanup-20261211/manifest.json` registra las rutas y los hashes SHA-256 de los archivos apartados. No acompaña a un clon nuevo.

Los respaldos cifrados, las llaves y los helpers de integración permanecen en sus paquetes privados originales. Los enlaces de los informes a líneas de código se conservan como referencias históricas y pueden haber cambiado con commits posteriores. Para resultados actuales, repetir las verificaciones descritas en [operación y calidad](../OPERACION-Y-CALIDAD.md).
