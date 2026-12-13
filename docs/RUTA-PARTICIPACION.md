# Ruta pública de Participación Ciudadana

La entrada publicada de tipo `participacion_c` y slug `participacion-ciudadana` se publica en `/participacion-ciudadana/`. Conserva su ID, tipo, slug, contenido y metadatos. La URL duplicada `/participacion-ciudadana/participacion-ciudadana/` redirige con 301 a la ruta corta.

## Alcance

El módulo `model/participation-routing.php`:

- Antecede una única regla exacta a las reglas existentes mediante `option_rewrite_rules`. Esto permite activar la ruta en instalaciones existentes sin regenerar ni escribir la opción `rewrite_rules`.
- Incluye la misma regla mediante `rewrite_rules_array` cuando WordPress regenere sus reglas en una operación explícita futura.
- Filtra `post_type_link` solo para la entrada principal publicada. WordPress propaga ese enlace al menú vinculado al objeto, al canonical nativo, a la API y a los enlaces generados con `get_permalink`.
- Conserva el patrón de enlaces del tipo de contenido y las rutas de las demás entradas de Participación Ciudadana.
- Redirige únicamente la dirección antigua exacta para GET/HEAD, conservando la consulta. Los fragmentos los conserva el navegador. Previsualizaciones, feeds, embeds y trackbacks siguen su flujo existente.
- Deja intactos los placeholders de slug del editor.
- Conserva las direcciones técnicas de inserción y de feeds de comentarios, derivándolas de la estructura original del tipo; no crea nuevas rutas que puedan confundirse con otras entradas.
- Si se desactivan los enlaces permanentes amigables, conserva el comportamiento nativo de WordPress.
- Omite la excepción si la entrada principal no es pública o si una página o entrada normal publicada de nivel superior ya ocupa el slug corto.

No hay migración de contenido, modificación de menús guardados, ajuste de `permalink_structure`, edición de `.htaccess` ni vaciado automático de reglas. El ID se resuelve desde el contenido existente; no está fijado a 144 en el código de ejecución.

## Comprobaciones

`scripts/tests/participation-routing-readonly.php` se ejecuta después de cargar WordPress. Comprueba regla exacta, conservación y orden de las demás reglas, inserción idempotente, canonical, parámetros, ausencia de redirecciones para otras rutas, compatibilidad con el editor y protección de una ruta en conflicto. No escribe datos. Puede recibir una variable `$baseline` con el estado anterior para comparar las reglas guardadas, la entrada, los metadatos, los enlaces y las estructuras de todos los tipos.

```sh
composer quality
git diff --check
docker exec -i concepcioncl-wordpress-1 php -r 'require "/var/www/html/wp-load.php"; eval("?>" . stream_get_contents(STDIN));' < scripts/tests/participation-routing-readonly.php
```

Evidencias locales: `output/rutas-participacion/`, excluido de Git. La comprobación HTTP cubre 200 en la ruta corta, 301 en la antigua, parámetros, ausencia de barra final, GET/HEAD, API y rutas representativas del resto del sitio. El navegador verifica el menú, canonical, contenido y anclas tras redirigir.

Referencias de WordPress: [rewrite_rules_array](https://developer.wordpress.org/reference/hooks/rewrite_rules_array/) y [post_type_link](https://developer.wordpress.org/reference/hooks/post_type_link/).
