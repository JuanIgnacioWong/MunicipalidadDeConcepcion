# Entorno local

La configuración principal está en la raíz: proyecto Compose `concepcioncl`, acceso en [localhost:8080](http://localhost:8080). El tema se monta desde `wp-content/themes/sitio-cero/`; los MU-plugins se montan en solo lectura. La BD y los demás archivos de WordPress se guardan en los volúmenes `db_data` y `wordpress_data` del proyecto.

## Instalación existente

Conservar el `.env` privado y comprobar la configuración sin imprimir sus valores:

```sh
docker compose config --quiet
docker compose up -d --pull never
docker compose ps
```

Cambiar variables de inicio no cambia la contraseña de una BD ya creada. No reemplazar `.env` con la plantilla, cambiar la identidad del proyecto o borrar volúmenes para corregir credenciales.

## Instalación nueva

Requiere Docker y Docker Compose disponibles. Desde la raíz de un clon nuevo:

```sh
cp -n .env.example .env
chmod 600 .env
```

Completar las dos contraseñas MySQL y las ocho claves y salts de WordPress con valores privados y distintos. Mantener `WP_BIND_ADDRESS=127.0.0.1` para el acceso local. Elegir otro nombre de proyecto y puerto si ya existe una instalación diferente con esos valores.

Preparar las imágenes y arrancar por primera vez:

```sh
docker compose config --quiet
docker compose pull
docker compose up -d --pull never
docker compose ps
```

Las etiquetas de imágenes principales pueden cambiar. `docker-compose.lock.yml` conserva referencias inmutables observadas en noviembre de 2026 para reproducción opcional; no establece el estado actual del servicio ni se aplica automáticamente. Validación de esa superposición:

```sh
docker compose -f docker-compose.yml -f docker-compose.lock.yml config --quiet
```

Un clon contiene código propio y configuración de desarrollo. Para recuperar contenido institucional, usar un respaldo privado verificado y ensayar primero en una instalación aislada. Una instalación nueva no recupera la BD de otra copia.

El contenedor desactiva la depuración visible y el editor de archivos PHP; permite editar contenidos. Las acciones de **Herramientas → Configuración inicial** son explícitas y requieren permisos: no ejecutarlas automáticamente para reemplazar contenido existente.

## Instalación secundaria y herramientas

Consultar [projects/sitio-cero](../projects/sitio-cero/README.md) antes de utilizarla. Mantiene su propio proyecto, puerto, credenciales y volúmenes.

Instalar herramientas con `composer install --no-interaction --prefer-dist`. Los requisitos de pruebas y recuperación están en [operación y calidad](OPERACION-Y-CALIDAD.md). Los respaldos y sus llaves permanecen privados.
