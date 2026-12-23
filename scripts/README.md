# Herramientas y pruebas

Ejecutar comandos desde la raíz. Instalar las herramientas fijadas con `composer install --no-interaction --prefer-dist`.

| Carpeta | Herramientas | Uso |
|---|---|---|
| `cpanel/` | `deploy.sh`, `package-code.sh`, `validate-code.php` | Publicación acotada, empaquetado y validación. |
| `cpanel/` | `package-full-deploy.sh` | Alias heredado de `package-code.sh`. |
| `quality/` | `check.py` | Check consolidado: `composer quality`. |
| `quality/` | `sync-legacy-assets.py` | Genera o verifica assets de compatibilidad. |
| `quality/` | `build-translations.py`, `compile-catalog.php` | Reconstruyen catálogos PHP/JavaScript. |
| `quality/` | `format-private.py`, `php-fingerprint.php` | Revisan formateo en candidatos privados. |
| `security/` | `scan-secrets.py` | Escanea patrones sin mostrar sus valores. |
| `security/` | `verify-backup.py` | Autentica y recupera respaldos en destinos nuevos. |
| `tests/` | `test_stage1.py` | Publicación y empaquetado en carpetas temporales. |
| `tests/` | `test_stage4_carousels.cjs` | Pruebas JS de rotación, pausa y acordeón. |
| `tests/` | `test_stage2.py` a `test_stage5.py`, helpers y fixtures PHP | Integración con WordPress restaurado en una copia desechable. |
| `tests/` | `directory-integration.php` | Fixture del directorio; exige un entorno aislado y su marcador. |
| `tests/` | `direction-single-readonly.php` | Regresión de fichas de direcciones, cargo editable, permisos, documentos y enlaces; intercepta metadatos y guardados en memoria. |

## Comandos habituales

```sh
composer quality
python3 -B scripts/quality/sync-legacy-assets.py --check
python3 -B scripts/tests/test_stage1.py
node scripts/tests/test_stage4_carousels.cjs
```

Para comprobar las fichas en el WordPress local existente sin crear entradas ni guardar cambios editoriales:

```sh
docker compose exec -T wordpress php /dev/stdin /var/www/html/wp-load.php < scripts/tests/direction-single-readonly.php
```

La prueba necesita una dirección publicada y un administrador existente. Comprueba el guardado autorizado, el rechazo de solicitudes inválidas, el renderizado y la conservación de los metadatos originales. Las capturas y auditorías de navegador se guardan en `output/playwright/`, fuera de Git.

Para reconstruir recursos después de editar sus fuentes:

```sh
python3 -B scripts/quality/sync-legacy-assets.py
mkdir -p .private
python3 -B scripts/quality/build-translations.py
```

La integración requiere Docker y el paquete privado de recuperación, con llave, inventarios y helper. No ejecutar `*-integration.php` directamente sobre el WordPress existente. [Operación y calidad](../docs/OPERACION-Y-CALIDAD.md) describe los requisitos y límites.

El formateo compara fingerprints PHP y requiere revisar además HTML y presentación. Guardar reportes en `.private/`. No aumentar la línea base WPCS para hacer pasar cambios.
