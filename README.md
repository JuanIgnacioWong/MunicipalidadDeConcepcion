# Municipalidad de Concepción — WordPress

Código propio del sitio municipal: tema **Sitio Cero**, modelo de contenido y herramientas de desarrollo y publicación. WordPress, la base de datos y los medios locales se conservan en volúmenes Docker.

## Estructura

| Ruta | Contenido |
|---|---|
| `wp-content/themes/sitio-cero/` | Plantillas, navegación, estilos y scripts públicos. |
| `wp-content/mu-plugins/` | Modelo de contenido, administración y compatibilidad. |
| `scripts/` | Publicación de código, calidad, recuperación y pruebas. |
| `resources/` | Fuentes de traducción y controles de calidad. |
| `docs/` | Guías vigentes y archivo histórico. |
| `projects/sitio-cero/` | Configuración local secundaria independiente. |

Se versionan código, recursos necesarios, configuración sin secretos, herramientas, pruebas y documentación mantenible. Los respaldos, credenciales, dependencias instaladas y evidencias de ejecuciones permanecen fuera de Git. Consultar la [política del repositorio](docs/REPOSITORIO.md).

## Desarrollo local

Requiere Docker y Docker Compose. Para calidad: PHP CLI 8.2+, Composer 2, Node.js, Python 3.12+, Bash, `rsync` y OpenSSL.

En una instalación existente, conservar `.env`, las credenciales y los volúmenes. Para una instalación nueva, copiar `.env.example` a `.env` y completar sus valores privados. La [guía del entorno local](docs/ENTORNO-LOCAL.md) explica ambos casos.

```sh
docker compose config --quiet
docker compose up -d --pull never
docker compose ps
```

Sitio principal: [localhost:8080](http://localhost:8080), proyecto Compose `concepcioncl`. `--pull never` requiere las imágenes locales; la guía explica cómo prepararlas en una instalación nueva. No borrar volúmenes para corregir problemas de configuración.

## Calidad

```sh
composer install --no-interaction --prefer-dist
composer quality
```

El check revisa sintaxis, compatibilidad de assets, Composer, patrones de secretos, pruebas JavaScript, publicación en destinos temporales y regresiones de WPCS. Existe deuda WPCS documentada: pasar este control no equivale a cumplimiento completo. La integración con WordPress requiere un respaldo privado y usa una copia desechable; consultar [operación y calidad](docs/OPERACION-Y-CALIDAD.md).

## Paquetes y publicación

```sh
bash scripts/cpanel/package-code.sh
```

El paquete se guarda en `.private/packages/` y contiene exclusivamente el tema y los MU-plugins propios. Publicarlos juntos. La [guía de despliegue](docs/DESPLIEGUE.md) detalla simulación, respaldo y verificaciones. `.cpanel.yml` se retiró del repositorio y se reincorporará al preparar el despliegue, con el destino definido en una configuración privada del servidor.

## Documentación

El [índice de documentación](docs/README.md) reúne las guías locales, el contrato de campos, los requisitos de hosting y los informes históricos. Los informes conservan sus fechas y límites; sus resultados no describen automáticamente el checkout actual ni producción.
