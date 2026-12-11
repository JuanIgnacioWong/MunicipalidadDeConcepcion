# Instalación local secundaria

Configuración Compose independiente. La plantilla propone el proyecto `sitio_cero` y el puerto local 8082. Sus credenciales y volúmenes son distintos del entorno principal; comprobar los valores efectivos antes de iniciar o recrear servicios.

Los montajes apuntan al código de este mismo repositorio. El entorno principal se mantiene en la raíz: consultar [entorno local](../../docs/ENTORNO-LOCAL.md).

Desde esta carpeta, para una instalación nueva:

```sh
cp -n .env.example .env
chmod 600 .env
```

Completar credenciales privadas. Validar sin mostrar secretos:

```sh
docker compose config --quiet
```

No sustituir credenciales de una BD existente ni eliminar volúmenes. El nombre de la carpeta no prueba que un contenedor le pertenezca. Esta configuración se conserva para compatibilidad y no se utiliza como destino de las pruebas de integración.
