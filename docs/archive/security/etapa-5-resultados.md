# Etapa 5 — calidad, documentación y reauditoría

> Documento histórico. Conserva resultados y límites de su fecha original; no describe automáticamente el estado actual. Consultar el [archivo documental](../README.md) para localizar evidencias privadas y las guías vigentes.

Fecha: 17 de noviembre de 2026. Aplicado **solo al entorno local `concepcioncl`, `http://localhost:8080`**.

La etapa está implementada y comprobada en su alcance local. Se conservaron contenidos, datos, URLs y comportamiento público probado. El cierre mantiene dos pendientes explícitos: **S01, exposición histórica y otros entornos**, y **Q13, cumplimiento completo de WPCS**. No se declara riesgo global cero ni validación de producción.

## Las diez subetapas

| ID | Check | Resultado | Prueba / criterio de aceptación |
|---|---|---|---|
| 5.1 | ✔ | Limpieza con evidencia y política de compatibilidad. Dos helpers públicos sin llamadores internos se conservan; 18 assets antiguos se generan desde su fuente canónica. | Manifiesto con hashes; `sync-legacy-assets.py --check`; prueba de disponibilidad y contrato del helper. El posible uso externo sigue A verificar. No se borraron funciones, contenido HTML ni rutas de assets por conjetura. |
| 5.2 | ✔ | JS de filas de Agenda y CSS estático de Biografía/Concejo/Agenda extraídos. CSS del widget SEO separado. | Enqueues específicos por pantalla; pruebas de inclusión/exclusión. Navegador: tres filas → cuatro → tres; nombres/índices conservados y cero controles sin etiqueta. |
| 5.3 | ✔ | Dos declaraciones CSS redundantes eliminadas; reglas de prioridad necesarias documentadas y conservadas. | A 1.440 y 390 px coinciden altura/radio del hero, fuente de Información y colores de emergencia; sin desbordamiento horizontal. Movimiento reducido sigue cubierto por pruebas JS. |
| 5.4 | ✔ | Dominio `sitio-cero` compartido por PHP y JS; traducciones encoladas con sus dependencias y catálogos. | POT de 860 entradas, 83 traducciones inglesas de interfaz y 11 JSON JS. WordPress cambia a `en_US`, carga traducción/plural y restaura el idioma. Filas nuevas muestran inglés en navegador. Reconstrucción de 14 archivos idéntica byte a byte. Inglés completo y traducción de la BD quedan fuera del alcance. |
| 5.5 | ✔ | Guards `ABSPATH` en los PHP de ejecución WordPress pendientes. | Los 37 PHP propios devuelven cuerpo vacío al acceso directo; diez cuerpos públicos conservan contenido/estructura normalizada. |
| 5.6 | ◐ | WPCS instalado y fijado, ruleset versionado, formateo PHP controlado y deuda completa publicada. | De 30.262 errores/1.359 avisos a **458/81**. El formateo rechazaba cambios de instrucciones; 15 meta boxes y 11 páginas comparados antes/después sin diferencias de render normalizado. Quedan diagnósticos: no es cumplimiento completo. El gate detecta aumentos por archivo/regla/tipo. |
| 5.7 | ✔ | Manual de arquitectura, campos, permisos, instalación/migración explícita, publicación, calidad y recuperación. | [OPERACION-Y-CALIDAD.md](../../OPERACION-Y-CALIDAD.md), contratos de etapa 3 y comandos comprobados. Un operador independiente aún debe validar su ejecución/aceptación en su entorno. |
| 5.8 | ✔ | Herramientas fijadas por Composer, versiones observadas, superposición Docker inmutable opcional e ignore de generados. | Composer valida el lock; Compose valida sin recrear. Cinco `.DS_Store` retirados solo del índice, con archivos físicos y hashes conservados. No se tocaron los artefactos previos del usuario. |
| 5.9 | ✔ | Batería consolidada de regresión y gate repetible. | **1.567 comprobaciones de integración**, 23 JS y 30 de publicación/empaquetado. Lint: 44 PHP, 24 JS, tres shell y 13 Python. Los 44 PHP también pasan con el runtime PHP 8.2.30. Escaneo actual de patrones de secretos: cero coincidencias. |
| 5.10 | ✔ con pendientes | Reauditoría de los 25 IDs originales, con archivo/línea actual y siguiente acción. | [etapa-5-reauditoria.md](etapa-5-reauditoria.md). S01 permanece abierto globalmente; Q13 parcial; Q12 conserva la API y requiere comprobar consumidores externos antes de retirar código. |

`✔` indica que se cumplió el criterio local descrito; `◐` identifica trabajo implementado con deuda abierta. No confundir un check de regresión con aceptación editorial o certificación integral de seguridad.

## Verificación y preservación

El respaldo cifrado y autenticado de esta etapa se restauró en una instalación desechable: **12 tablas y 3.638 archivos**. Las pruebas con guardados, usuarios y contenido de prueba se ejecutaron allí, sin puertos publicados ni montajes del origen. Las pruebas de navegador del admin usaron markup real sin datos ni nonces, sin sesión administrativa y sin guardar.

| Grupo | Checks de integración |
|---|---:|
| Idioma, catálogo, dependencias, alcance de assets, compatibilidad y Agenda | 20 |
| Contratos, adjuntos, entradas malformadas, metadatos y seguridad de etapa 3 | 1.085 |
| Matriz HTTP real de roles, nonces, AJAX/REST e instalación | 77 |
| Modelo disponible con tema alternativo | 17 |
| Guardado, integridad e instalación de etapa 2 | 233 |
| Autosaves | 46 |
| Búsqueda, paginación, SEO y assets de etapa 4 | 89 |
| **Total, sin contar dos veces la matriz HTTP** | **1.567** |

Los diez cuerpos públicos comparados preservan contenido y estructura normalizada. La comparación omite cabecera de assets, scripts/estilos y whitespace de formato; conserva literalmente contenido de `pre`/`textarea`. Por eso se complementó con sintaxis, ejecución, estilos calculados y revisión visual. No se afirma igualdad byte a byte del HTML completo.

Aplicación local de 92 archivos de código/catálogos mediante reemplazo atómico por archivo, con dependencias antes de los consumidores. Después se regeneraron las copias de compatibilidad y los catálogos con sus generadores verificados. No hubo importación SQL, seeds ni creación de cuentas en el origen. Los PHP guardados y sus condiciones de seguridad mantienen sus instrucciones durante el formateo.

Comprobación final sobre el original:

- **11 tablas distintas de `wp_options`:** mismos conteos y checksums; se conserva contenido, menús, usuarios y metadatos. `wp_options` puede cambiar por cachés/transients.
- Misma configuración pública, tema, rutas publicadas e identidades de WordPress/MySQL.
- **80 enlaces principales** de portada, en el mismo orden.
- **3.541 archivos protegidos** de core, uploads y componentes ajenos, con los mismos hashes.
- **56 rutas/assets HTTP 200**, 37 accesos directos PHP sin contenido y 15 meta boxes renderizados con nonce.
- Búsqueda enviada desde la cabecera y menú móvil abierto/cerrado. Portada visualmente revisada en escritorio/móvil y sin errores de consola observados.
- Contenedores y redes desechables retirados al finalizar; instalación original conservada. Sin commit, push ni publicación al hosting.

Evidencia agregada: regresion.json (evidencia local: `.private/repository-cleanup-20261211/removed/docs/security/etapa-5/regresion.json`), verificacion-local.json (evidencia local: `.private/repository-cleanup-20261211/removed/docs/security/etapa-5/verificacion-local.json`), agenda-navegador.json (evidencia local: `.private/repository-cleanup-20261211/removed/docs/security/etapa-5/agenda-navegador.json`), comparacion-visual.json (evidencia local: `.private/repository-cleanup-20261211/removed/docs/security/etapa-5/comparacion-visual.json`) y catalogos-verificados.json (evidencia local: `.private/repository-cleanup-20261211/removed/docs/security/etapa-5/catalogos-verificados.json`). Los casos individuales, respaldos y datos de prueba permanecen privados.

## WPCS y secretos: límites del cierre

Se ejecuta el ruleset completo de WordPress, sin exclusión general de seguridad. La única adaptación del verificador de nonce reconoce `sitio_cero_validate_editor_request`, cuya conducta se prueba con entradas reales. Los **458 errores y 81 avisos** pendientes están en wpcs-diagnosticos.json (evidencia local: `.private/repository-cleanup-20261211/removed/docs/security/etapa-5/wpcs-diagnosticos.json`), con archivo/línea/regla, y sus contadores en [wpcs-baseline.json](../../../resources/quality/wpcs-baseline.json). Predomina documentación de funciones; también quedan mensajes estáticos de entrada/salida y consultas que deben revisarse en contexto. Un mensaje del linter no se convierte automáticamente en vulnerabilidad confirmada ni queda descartado por las pruebas. `composer standards` sigue devolviendo error por esa deuda. La configuración se apoya en [WPCS oficial](https://github.com/WordPress/WordPress-Coding-Standards/releases).

El escáner no encontró patrones de credenciales en árbol/índice actuales. Detectó **seis coincidencias históricas** en las cuatro rutas de configuración conocidas. Tres paquetes antiguos siguen siendo alcanzables desde HEAD aunque estén retirados del índice actual. Los valores no se imprimen ni se publican. No se revocaron credenciales externas ni se reescribió el historial compartido. **S01 requiere otra intervención coordinada y continúa abierto.** El escaneo es por patrones y no cubre exhaustivamente todos los blobs ni todos los comprimidos del historial.

## Repetir el check

```sh
composer install --no-interaction --prefer-dist
composer quality
python3 -B scripts/tests/test_stage5.py --isolated \
  --snapshot .private/etapa-5-20261117T185629Z
```

El último comando requiere el paquete privado de recuperación de este checkout y Docker. El procedimiento, permisos, expectativas de salida y recuperación están explicados en el [manual operativo](../../OPERACION-Y-CALIDAD.md). Los comandos de prueba no publican al hosting.

## Aceptación editorial pendiente

- [ ] Un editor real verifica sus meta boxes y medios con su cuenta habitual, en un entorno de ensayo elegido por el usuario.
- [ ] Comprobar alta/edición, desmarcado, reordenación, borrador/publicación y recuperación desde una revisión con los flujos editoriales habituales.
- [ ] Comprobar consumidores externos antes de retirar los dos helpers conservados.
- [ ] Coordinar cierre global de S01 y resolver por bloques la deuda WPCS de Q13.
- [ ] Validar hosting, cabeceras, TLS, política XML-RPC/usuarios, permisos y recuperación antes de publicar allí.

La revisión local cubre el código propio intervenido, no una auditoría integral de WordPress core, todos los plugins, infraestructura de producción o servicios externos. Tampoco se midieron Web Vitals o concurrencia en esta etapa. La prueba técnica no reemplaza la aceptación de quien administra el contenido.

Vista local después del cambio:

Portada local verificada en escritorio (evidencia local: `.private/repository-cleanup-20261211/removed/docs/security/etapa-5/despues-escritorio.jpg`)
