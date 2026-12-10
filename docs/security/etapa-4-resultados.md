# Etapa 4 — rendimiento, frontend y accesibilidad

Fecha: 17 de noviembre de 2026. Alcance: **solo el entorno local `concepcioncl`, `http://localhost:8080`**.

La implementación está aplicada y comprobada localmente. Se mantienen el contenido institucional, las URLs, los CPT, las meta keys, los documentos, la configuración pública y las identidades de los contenedores. No hubo importación SQL, seeds ni creación de usuarios en el entorno original. El hosting no se intervino.

## Checklist de las diez subetapas

| ID | Estado | Cambio | Evidencia de aceptación |
|---|---|---|---|
| 4.1 | ✔ | Respaldo autenticado de base de datos, WordPress y código; línea base antes de optimizar. | Restauración comprobada de las 12 tablas y 3.633 archivos. Comparaciones sobre el mismo contenido y sobre 495 registros desechables. Cinco muestras HTTP por ruta; medianas en `etapa-4/mediciones.json`. |
| 4.2 | ✔ | Búsqueda de hasta 160 caracteres y ocho términos únicos; una consulta principal paginada con total real. Autocompletado REST acotado. | 137 coincidencias recuperables sin duplicados; borradores y contenido protegido excluidos para visitantes. Pruebas de acentos, entradas vacías, malformadas, largas y texto con apariencia SQL. Búsqueda enviada desde el navegador. |
| 4.3 | ✔ | Hero y avisos: 20 registros por página. Grilla: conserva 8/10 según dispositivo y añade paginación si hace falta. Concursos: 10 por estado. | Todos los registros de las colecciones de prueba son alcanzables. Orden estable; parámetros malformados vuelven a página uno y páginas inexistentes resuelven a la última disponible. No hay consultas sin límite en los carruseles y concursos. |
| 4.4 | ✔ | Informe SEO en lotes de 100 con cursor por ID, límite superior y lectura conjunta de sus dos metadatos. Caché con generación para descartar construcciones invalidadas por otra edición. | Informe anterior y nuevo exactamente iguales en ambos conjuntos medidos. Ediciones de contenido publicado/SEO, despublicación y borrado invalidan; ordenación, otro metadato y edición de borrador conservan la caché. |
| 4.5 | ✔ | Archivo y plantilla de página comparten `template-parts/concursos-list.php`, consulta, estados, documentos y paginación. | Acordeón y tres enlaces locales a archivos comprobados. La consulta respeta el getter existente: solo `inactivo` exacto cierra el concurso; ausencia, vacío o valor legado inválido se tratan como activos. Se comprueba que cada registro queda en el estado correspondiente. |
| 4.6 | ✔ | Primera imagen del hero con `eager` y prioridad alta; restantes con lazy loading. Hero y galerías usan tamaños responsivos, dimensiones y `sizes`. Miniaturas de galería independientes del tamaño grande. | DOM y carga visual comprobados. Galería conserva su URL de tamaño completo, cambios de imagen y zoom. Se mantienen las imágenes externas de respaldo. |
| 4.7 | ✔ | Fuentes encoladas desde la cabecera, sin `@import`; se conservan familias y pesos. Dashicons se carga cuando el contenido publicado lo utiliza. Nuevo script de etiquetas solo en pantallas de edición propias. | Dos hojas de estilo en la portada actual; tipografías e iconos revisados visualmente. Cambio de iconos invalida su caché. Dieciséis comprobaciones de alcance del script administrativo, incluido su exclusión del escritorio. |
| 4.8 | ✔ | H1 accesible en portada y “Información” pasa a H2. Etiquetas asociadas a controles existentes y nuevos; IDs únicos al duplicar filas; enlaces de imágenes con nombre accesible. | Un H1 en portada. Quince callbacks de meta boxes renderizados con nonce. Prueba en navegador de su markup sin datos: 1.028 controles tras duplicar una fila, cero controles sin etiqueta y cero IDs duplicados en controles editables. Los nombres e índices de los campos no se modifican. |
| 4.9 | ✔ | Pausa explícita en los tres carruseles; persiste durante la sesión. Foco y controles manuales detienen la rotación; hover y visibilidad no anulan una pausa. Respeto de movimiento reducido. Teclado en tabs, menús y galería; retorno y contención del foco en el zoom. | Veintitrés comprobaciones JS con temporizadores deterministas, incluido acordeón sin transiciones. En navegador: pausa tras recarga, flechas de tabs, apertura de menú con flecha abajo, Escape, foco en buscador, galería y acordeón con teclado. |
| 4.10 | ✔ | Regresión funcional y revisión visual antes/después; comprobación final sobre el sitio local. | 1.381 comprobaciones previas de seguridad/guardado/cambio de tema; 78 comprobaciones de integración de etapa 4; 23 JS; 30 de publicación/empaquetado. Treinta rutas y assets HTTP 200. Portada a 1.440 y 390 px sin desbordamiento horizontal, con tipografía e identidad conservadas. |

Hallazgos atendidos: P01–P05 y A01–A02 de la auditoría inicial, clasificados como Media.

## Mediciones

Las medidas HTTP corresponden a tiempo de ejecución PHP observado en la copia instrumentada. No incluyen una medición de LCP, CLS, INP ni una prueba de concurrencia. El tiempo de una máquina local compartida puede variar. Las consultas y la cantidad de registros cargados permiten comparar el trabajo ejecutado.

Conjunto ampliado: **360 noticias, 45 láminas, 45 avisos y 45 concursos adicionales**, exclusivamente en la copia desechable.

| Ruta o proceso | Antes | Después | Lectura del resultado |
|---|---:|---:|---|
| Búsqueda de ocho términos, consultas SQL | 69 | 26 | 62,3 % menos consultas; total sin recorte artificial a 120/90 candidatos. |
| Búsqueda de ocho términos, mediana PHP | 52,10 ms | 26,95 ms | Resultado local de las cinco muestras. |
| Informe SEO en frío, consultas SQL | 875 | 25 | 97,1 % menos; mismo informe completo. |
| Informe SEO en frío, tiempo CLI | 134,56 ms | 41,11 ms | Una construcción de caché por conjunto; no es una mediana HTTP. |
| Informe SEO en caliente, consultas SQL | 0 | 1 | Se añade la lectura de generación para detectar invalidaciones concurrentes. |
| Portada, objetos de posts recorridos | 109 | 50 | El tamaño inicial ya no crece con todas las láminas y avisos publicados. |
| Portada, consultas SQL | 84 | 89 | Aumentan por conteos de paginación y comprobación de assets; se reduce el volumen cargado. |
| Portada, consultas sin límite de láminas/avisos | 2 | 0 | Los registros restantes se alcanzan con paginación. |
| Concursos, consultas SQL | 34 | 39 | Conteos de paginación y comprobación de assets. |
| Concursos, consultas sin límite | 2 | 0 | Diez registros por estado y página. |

Con el contenido original, el informe SEO pasa de 63 a 16 consultas en frío y la búsqueda de ocho términos de 83 a 31. El informe completo conserva el mismo hash antes y después en ambos conjuntos; los valores y hashes se publican en [mediciones.json](/Users/ignaciowong/Documents/concepcion.cl/docs/security/etapa-4/mediciones.json).

Las consultas completas de navegación/configuración —por ejemplo topbar y direcciones del menú— se mantienen donde son necesarias para mostrar todos los enlaces. No se ha sustituido ese contenido por un recorte silencioso.

## Cambios y ubicaciones

| Área | Archivos principales |
|---|---|
| Entrada, consulta, orden y sugerencias de búsqueda | [model/search.php](/Users/ignaciowong/Documents/concepcion.cl/wp-content/mu-plugins/sitio-cero-content/model/search.php:5), [search.php](/Users/ignaciowong/Documents/concepcion.cl/wp-content/themes/sitio-cero/search.php:4) y `header.php` |
| Colecciones, estados y página inexistente | [model/collections.php](/Users/ignaciowong/Documents/concepcion.cl/wp-content/mu-plugins/sitio-cero-content/model/collections.php:11), [inc/performance.php](/Users/ignaciowong/Documents/concepcion.cl/wp-content/themes/sitio-cero/inc/performance.php:5) y `front-page.php` |
| Informe SEO e invalidación | [admin/listings.php](/Users/ignaciowong/Documents/concepcion.cl/wp-content/mu-plugins/sitio-cero-content/admin/listings.php:185) |
| Concursos compartidos | [concursos-list.php](/Users/ignaciowong/Documents/concepcion.cl/wp-content/themes/sitio-cero/template-parts/concursos-list.php:1), `archive-concurso_publico.php` y `page-concursos-publicos.php` |
| Imágenes y galería | [front-page.php](/Users/ignaciowong/Documents/concepcion.cl/wp-content/themes/sitio-cero/front-page.php:78), [single.php](/Users/ignaciowong/Documents/concepcion.cl/wp-content/themes/sitio-cero/single.php:166) |
| Fuentes, iconos y versiones de assets | [inc/setup.php](/Users/ignaciowong/Documents/concepcion.cl/wp-content/themes/sitio-cero/inc/setup.php:33), [inc/performance.php](/Users/ignaciowong/Documents/concepcion.cl/wp-content/themes/sitio-cero/inc/performance.php:27), `main.css` y `inc/presentation.php` |
| Pausa, foco, teclado y movimiento reducido | [main.js](/Users/ignaciowong/Documents/concepcion.cl/wp-content/themes/sitio-cero/assets/js/main.js:3), [concursos-publicos.js](/Users/ignaciowong/Documents/concepcion.cl/wp-content/themes/sitio-cero/assets/js/concursos-publicos.js:8) |
| Etiquetas y duplicación de filas | [admin-field-labels.js](/Users/ignaciowong/Documents/concepcion.cl/wp-content/mu-plugins/sitio-cero-content/assets/js/admin-field-labels.js:1), [admin/assets.php](/Users/ignaciowong/Documents/concepcion.cl/wp-content/mu-plugins/sitio-cero-content/admin/assets.php:469) |

También se corrigió un problema encontrado al probar el buscador: el hover/foco lo abría y el click podía volver a marcarlo como oculto mientras CSS lo mantenía visible. Ahora la visibilidad, `aria-hidden`, `aria-expanded`, `inert` y el foco responden al mismo estado. Menús y buscador reciben foco al abrir, sin esperar a una transición de visibilidad.

## Protección de lo construido

- Copias cifradas y autenticadas conservadas en `.private/etapa-4-20261117T145044Z/`. La clave permanece privada y fuera del repositorio publicado.
- Aplicación de 20 archivos de código: 15 modificados y cinco nuevos; ningún archivo de WordPress eliminado. Dependencias primero y sustitución atómica por archivo.
- Las **11 tablas distintas de `wp_options`** mantienen conteos y checksums. También se conservan `home`, `siteurl`, tema activo y rutas de contenido publicado. `wp_options` admite cambios operativos de caché/transients.
- Los **80 enlaces del contenido principal de la portada** coinciden, incluido su orden, con la línea base. Las nuevas páginas solo aparecen cuando una colección excede su límite.
- Core, uploads, configuración y otros plugins mantienen sus archivos. No se recrearon los contenedores originales ni se alteraron otros proyectos locales.
- Se conservaron nonces, permisos, savers, REST privado y contratos de metadatos. La validación de seguridad de la etapa 3 pasó de nuevo.
- Copias de prueba y sus redes retiradas. La instrumentación, fixtures y páginas de prueba no se instalaron en el WordPress original.
- Sin commit, push ni publicación al hosting en esta etapa. Se preservan los cambios anteriores del checkout.

## Cómo repetir el check

Comprobaciones sin modificar el sitio:

```sh
node scripts/tests/test_stage4_carousels.cjs
php -l wp-content/themes/sitio-cero/front-page.php
php -l wp-content/mu-plugins/sitio-cero-content/model/search.php
php -l wp-content/mu-plugins/sitio-cero-content/admin/listings.php
python3 scripts/tests/test_stage1.py
```

El último comando prueba publicación y empaquetado en directorios temporales propios; no publica el sitio.

La integración completa crea contenido de prueba **solo dentro de una copia Docker restaurada**. Requiere Docker y el respaldo privado local existente. No ejecutar el PHP directamente contra el sitio original:

```sh
python3 scripts/tests/test_stage4.py --isolated \
  --snapshot .private/etapa-4-20261117T145044Z
```

El comprobador valida el respaldo, restaura base y archivos, copia el código actual, ejecuta [stage4-integration.php](/Users/ignaciowong/Documents/concepcion.cl/scripts/tests/stage4-integration.php), elimina sus contenedores/red y verifica que el entorno original conserva tablas, configuración e identidades. No publica puertos ni monta volúmenes del sitio original. Sus resultados se guardan bajo `.private/`.

Checklist manual de aceptación editorial:

- [x] Portada, identidad, imágenes y orden de enlaces revisados en escritorio y móvil.
- [x] Búsqueda desde el control de la cabecera, resultados, acentos y paginación.
- [x] Menú con teclado y móvil; foco del buscador y Escape.
- [x] Pausa de carrusel conservada tras recarga; tabs con flechas.
- [x] Galería, zoom, Escape y retorno del foco; URLs de imágenes completas conservadas.
- [x] Acordeón de concursos y enlaces a archivos.
- [x] Formularios de meta boxes renderizados; prueba de etiquetas existentes y fila duplicada sin guardado.
- [ ] Aceptación visual del usuario y recorrido del editor real dentro de una sesión de `wp-admin`.
- [ ] Validación del hosting, otros navegadores y métricas de usuarios reales.

Capturas: [antes escritorio](/Users/ignaciowong/Documents/concepcion.cl/docs/security/etapa-4/antes-escritorio.jpg), [después escritorio](/Users/ignaciowong/Documents/concepcion.cl/docs/security/etapa-4/despues-escritorio.jpg), [antes móvil](/Users/ignaciowong/Documents/concepcion.cl/docs/security/etapa-4/antes-movil.jpg) y [después móvil](/Users/ignaciowong/Documents/concepcion.cl/docs/security/etapa-4/despues-movil.jpg). Son evidencia de revisión visual, no una comparación de píxeles idénticos.

## Límites

- Sintaxis comprobada en los 40 PHP del repositorio y en PHP 8.2 del runtime; JavaScript propio comprobado con `node --check`. `phpcs`/WordPress Coding Standards no está instalado: se realizó revisión manual y `git diff --check`.
- La revisión automática de aprobación rechazó crear un administrador temporal para probar el editor en navegador. Se completó una alternativa sin cuenta nueva: markup real de 15 callbacks, sin datos ni nonces, y el JS de etiquetas ejecutado en navegador. No se afirma haber probado el editor administrativo completo mediante una sesión interactiva.
- El movimiento reducido se comprobó con pruebas JS deterministas y reglas CSS; no se cambió la preferencia del sistema operativo. No se ejecutó una certificación WCAG ni una auditoría con lector de pantalla.
- La revisión visual cubre el navegador integrado a 1.440 y 390 px. No certifica todos los tamaños ni Safari/Firefox.
- Permanecen textos, enlaces de ejemplo `#` y archivos editoriales existentes. No se inventaron destinos ni se cambiaron documentos.
- No se midieron Web Vitals, una carga concurrente ni producción. El informe no atribuye una mejora de tiempo garantizada a todas las rutas.

Referencias de implementación: [filtro de búsqueda de WordPress](https://developer.wordpress.org/reference/hooks/posts_search/), [imágenes de adjuntos](https://developer.wordpress.org/reference/functions/wp_get_attachment_image/) y [patrón de carrusel WAI-ARIA](https://www.w3.org/WAI/ARIA/apg/patterns/carousel/). Los límites de paginación y los resultados de este documento se comprobaron sobre el código y el entorno local.
