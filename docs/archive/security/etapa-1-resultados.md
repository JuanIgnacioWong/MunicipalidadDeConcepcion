# Etapa 1 — resultados y seguimiento

> Documento histórico. Conserva resultados y límites de su fecha original; no describe automáticamente el estado actual. Consultar el [archivo documental](../README.md) para localizar evidencias privadas y las guías vigentes.

Fecha: 16 de noviembre de 2026. Alcance autorizado: **solo el entorno local de este repositorio**.

## Estado de cierre

Las protecciones locales se aplicaron y verificaron. La etapa global permanece abierta: no se reescribió el historial compartido ni se intervinieron credenciales o instalaciones de otros entornos.

Se trabajó sobre `concepcioncl-wordpress-1` y `concepcioncl-db-1`, conservando sus volúmenes y el enlace del tema a este repositorio. No se publicaron cambios ni se accedió al hosting. Los demás contenedores conservaron sus identidades.

El contenedor `sitio_cero-wordpress-1` utiliza el tema desde otra copia de trabajo. No se recreó ese proyecto ni se cambiaron sus credenciales. Las modificaciones de su archivo Compose en este repositorio son preparatorias y no se aplicaron a esa instalación.

## Checklist de las diez subetapas

| ID | Estado | Resultado y evidencia |
|---|---|---|
| 1.1 | Validado | Base inicial `69a58e7`, estado de Git y manifiesto privado de archivos y contenedores registrados antes de intervenir. Los cambios previos del usuario se conservaron. |
| 1.2 | Validado | Repositorio recuperado en una carpeta temporal: 753 archivos coincidentes. WordPress y SQL restaurados en contenedores aislados: 3.597 archivos coincidentes y las 12 tablas con iguales cantidades de filas y checksums. |
| 1.3 | Validado local | Despliegue completo e importación de BD retirados del flujo ordinario. Las opciones antiguas se rechazan antes de escribir. Comprobado con pruebas contra carpetas desechables. |
| 1.4 | Validado local | Credenciales separadas de Compose y README. `.env` privado con permisos 0600; plantillas versionables sin valores secretos. Sin configuración privada obligatoria, Compose rechaza el arranque. |
| 1.5 | Validado en `concepcioncl` | Contraseñas de las cuentas MySQL de aplicación y root renovadas; anteriores rechazadas. Ocho claves/salts renovados. Usuario y contraseña de acceso de WordPress se conservaron; debe iniciarse sesión nuevamente. Otros entornos quedan fuera de alcance. |
| 1.6 | Validado | Respaldos completos y `.env` secundario retirados del índice de Git, sin borrar los archivos locales. Copias sensibles conservadas con permisos 0600 y exclusiones actualizadas. |
| 1.7 | Pendiente | El historial conserva secretos y respaldos antiguos. No se reescribieron commits, referencias ni repositorios remotos. Su saneamiento y la rotación de secretos de otras instalaciones requieren coordinación aparte. |
| 1.8 | Validado local | Despliegue limitado al tema y a un MU-plugin permitido. Sin borrado de archivos ajenos; copia privada de código antes de publicar. 21 pruebas de regresión aprobadas. |
| 1.9 | Validado en `concepcioncl` | Puerto Docker y listener del equipo en `127.0.0.1:8080`; depuración y editor de archivos desactivados. Edición de contenido permitida. Configuración del hosting no revisada ni alterada. |
| 1.10 | Validación local aprobada; cierre global pendiente | Comprobaciones de recuperación, conservación de datos, sintaxis, secretos actuales, paquetes y HTTP aprobadas. No se da por cerrado el historial ni el alcance externo. |

## Conservación comprobada

- Los 59 archivos previos bajo `wp-content/` del repositorio mantienen su contenido exacto: tema, assets y MU-plugin sin cambios.
- Los 3.597 archivos de la instalación WordPress mantienen los mismos hashes después de la aplicación.
- Se conservaron las 11 tablas de contenido, usuarios, metadatos, comentarios y taxonomías con iguales filas y checksums. `wp_options` puede recibir cambios operativos normales de WordPress; se verificaron iguales la URL, URL de instalación y tema activo.
- Se conservaron los volúmenes `concepcioncl_db_data` y `concepcioncl_wordpress_data`.
- La cuenta de WordPress conserva sus datos y hash de contraseña. La renovación de claves invalida sesiones anteriores de forma intencional.
- No se importó SQL en la instalación existente. Las importaciones de recuperación se hicieron únicamente en contenedores temporales con red interna, sin puertos publicados ni montajes de los volúmenes originales.

## Funcionalidad verificada

En la copia aislada, antes y después de aplicar la configuración nueva:

- Páginas públicas representativas, búsqueda, login, REST de noticias y assets respondieron correctamente.
- Administración autenticada y listado de noticias funcionaron.
- Los 15 callbacks de meta boxes renderizaron contenido y nonce.
- Una sesión anterior dejó de ser válida tras cambiar las claves; una sesión nueva permitió acceder.
- Se comprobó permiso de edición de publicaciones con el editor de archivos desactivado.

En la instalación local final:

- 14 rutas públicas/recursos comprobados con HTTP 200 y sin errores fatales visibles.
- Acceso desde el equipo a `http://127.0.0.1:8080/`: HTTP 200.
- Cuenta MySQL nueva válida; credenciales anteriores rechazadas.
- Ocho claves de autenticación efectivas coincidentes con la configuración privada nueva.
- MySQL saludable y ambos contenedores ejecutándose.

Esta etapa no incluye una prueba interactiva exhaustiva de todos los formularios, todos los roles ni todos los tamaños de pantalla. El ensayo de meta boxes fue de renderizado, no una escritura de datos institucionales. Esas pruebas forman parte de las etapas posteriores.

## Despliegue y paquetes

`scripts/cpanel/deploy.sh`:

- Solo escribe en el tema propio y en `cpt-menu-alpha-order.php`.
- No contiene importación MySQL ni actualización de `wp-config.php`.
- No usa sincronización con borrado ni un fallback que vacíe el destino.
- Comprueba WordPress de destino, fuentes, enlaces simbólicos y sintaxis PHP antes de copiar.
- Ofrece `--dry-run`, sin crear copias ni modificar archivos.
- Crea una copia privada recuperable del código administrado fuera de la carpeta pública.
- Conserva archivos que solo existen en el destino y MU-plugins de terceros.

`package-code.sh` contiene solo tema y MU-plugin permitido. El comando heredado `package-full-deploy.sh` delega al empaquetado de código. Los paquetes nuevos no incluyen SQL, `.env`, configuración de WordPress ni metadatos AppleDouble; generan ubicaciones distintas al repetirse.

El destino heredado de `.cpanel.yml` no se cambió ni se utilizó para publicar. Su configuración ahora impide la importación de BD y el despliegue completo. Debe confirmarse el destino antes de cualquier futura intervención remota.

## Verificaciones reproducibles

```bash
python3 -B scripts/tests/test_stage1.py
docker compose config --quiet
docker compose -f projects/sitio-cero/docker-compose.yml --env-file projects/sitio-cero/.env config --quiet
bash -n scripts/cpanel/deploy.sh
bash -n scripts/cpanel/package-code.sh
bash -n scripts/cpanel/package-full-deploy.sh
```

Resultados registrados:

| Comprobación | Resultado |
|---|---|
| Regresión de despliegue, conservación, recuperación y empaquetado | 21 pruebas aprobadas |
| Sintaxis PHP | 16 archivos, sin errores ni advertencias de lint |
| Sintaxis de los scripts Bash | Aprobada |
| Configuración Compose principal y secundaria | Válida |
| Arranque sin secretos privados obligatorios | Rechazado de forma controlada |
| Coincidencias de secretos conocidos en archivos publicables revisados | Ninguna |
| Verificación HMAC de los tres respaldos cifrados | Aprobada |
| Respaldo alterado | Rechazado antes de descifrar |
| Recuperación sobre una carpeta ya existente | Rechazada sin sobrescribir |

## Evidencia privada y recuperación

Directorio local: `.private/etapa-1-20261116T212649Z/`.

Contiene los respaldos cifrados previos, sus autenticadores HMAC, llave de recuperación, manifiestos y resultados de las comprobaciones. Está excluido de Git. Los resultados detallados se conservan en:

- `repository-recovery-result.json`
- `runtime-recovery-result.json`
- `hardening-rehearsal-result.json`
- `local-application-result.json`
- `backup-verifier-result.json`
- `final-static-result.json`

Verificación, sin restaurar ni importar:

```bash
python3 -B scripts/security/verify-backup.py \
  .private/etapa-1-20261116T212649Z/wordpress-before.tar.gz.enc \
  --key .private/etapa-1-20261116T212649Z/recovery.key
```

Para recuperar archivos se exige una carpeta nueva mediante `--restore-to`. Para obtener un SQL privado se usa `--decrypt-to`; esa opción no lo importa en ninguna BD. No introducir una restauración completa en el flujo de publicación ordinario.

La protección utilizada es AES-256-CBC con PBKDF2-SHA256 (600.000 iteraciones), más HMAC-SHA256 verificado antes del descifrado. La llave es aleatoria y privada. Sigue pendiente guardar respaldo y llave en ubicaciones protegidas independientes del equipo; no se transfirieron fuera del entorno local.

## Pendientes expresos

1. Sanear coordinadamente el historial compartido y revisar clones/copias externas.
2. Verificar y rotar credenciales de hosting u otras instalaciones cuando se autorice ese alcance. Las de la instalación que usa otra copia de trabajo no se modificaron.
3. Validar configuración efectiva y publicación real en el servidor correspondiente.
4. Completar una copia de recuperación independiente del disco local.
5. Continuar con las etapas 2 a 5 del plan aceptado.

No se creó un commit ni se hizo push. Los cambios propios de esta etapa se preparan para revisión sin incorporar documentos o modificaciones previas ajenas.
