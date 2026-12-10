#!/usr/bin/env bash
set -euo pipefail
umask 077
export COPYFILE_DISABLE=1

# Publish project-owned code only. Database/configuration restoration is separate.
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd -P)"
REPOPATH="$(cd "${SCRIPT_DIR}/../.." && pwd -P)"
DRY_RUN=0
fail() { printf 'ERROR: %s\n' "$1" >&2; exit 1; }
case "${1:-}" in
  --dry-run) DRY_RUN=1; shift ;;
  --help) printf 'Usage: DEPLOYPATH=/existing/wordpress bash scripts/cpanel/deploy.sh [--dry-run]\n'; exit 0 ;;
esac
[ "$#" -eq 0 ] || fail 'Unknown argument.'
[ -z "${FULL_DEPLOY_PACKAGE:-}" ] || fail 'Full WordPress deployment is disabled. Clear FULL_DEPLOY_PACKAGE.'
[ "${IMPORT_DB_ON_DEPLOY:-0}" = 0 ] || fail 'Database import is disabled in code deployments.'
[ -n "${DEPLOYPATH:-}" ] || fail 'DEPLOYPATH must identify the existing WordPress installation.'
case "${DEPLOYPATH}" in /*) ;; *) fail 'DEPLOYPATH must be absolute.' ;; esac
[ -d "${DEPLOYPATH}" ] || fail 'The destination must already exist.'
[ ! -L "${DEPLOYPATH%/}" ] || fail 'The destination must not be a symbolic link.'
SITEPATH="$(cd "${DEPLOYPATH}" && pwd -P)"
[ "${SITEPATH}" != / ] || fail 'The filesystem root is not a deployment destination.'
case "${REPOPATH}/" in "${SITEPATH}/"*) fail 'The repository must remain outside the public site.' ;; esac
case "${SITEPATH}/" in "${REPOPATH}/"*) fail 'Do not publish into the source repository.' ;; esac
[ -f "${SITEPATH}/wp-load.php" ] || fail 'The destination does not contain wp-load.php.'
[ -f "${SITEPATH}/wp-includes/version.php" ] || fail 'The destination does not contain WordPress core.'

SOURCE_THEME="${REPOPATH}/wp-content/themes/sitio-cero"
TARGET_THEME="${SITEPATH}/wp-content/themes/sitio-cero"
SOURCE_MU="${REPOPATH}/wp-content/mu-plugins"
TARGET_MU="${SITEPATH}/wp-content/mu-plugins"
OWNED_MU_FILES=(cpt-menu-alpha-order.php sitio-cero-content.php)
SOURCE_CORE="${SOURCE_MU}/sitio-cero-content"
TARGET_CORE="${TARGET_MU}/sitio-cero-content"
[ -f "${SOURCE_THEME}/style.css" ] || fail 'The source theme is incomplete.'
[ -f "${SOURCE_THEME}/functions.php" ] || fail 'The source theme is incomplete.'
command -v rsync >/dev/null 2>&1 || fail 'rsync is required; no destructive fallback is available.'
command -v php >/dev/null 2>&1 || fail 'PHP CLI is required to validate the content model.'
php -n "${SCRIPT_DIR}/validate-code.php" "${REPOPATH}" "${SITEPATH}" || fail 'The source content model or destination version is not compatible.'
for path in "${SITEPATH}/wp-content" "${SITEPATH}/wp-content/themes" "${TARGET_THEME}" "${TARGET_MU}" "${TARGET_CORE}"; do
  [ ! -L "${path}" ] || fail 'A managed destination or parent is a symbolic link.'
  if [ -e "${path}" ] && [ ! -d "${path}" ]; then fail 'A managed directory is occupied by a file.'; fi
done
[ -z "$(find "${SOURCE_THEME}" -type l -print -quit)" ] || fail 'Symbolic links are not allowed in the source theme.'
[ ! -L "${SOURCE_CORE}" ] && [ -z "$(find "${SOURCE_CORE}" -type l -print -quit)" ] || fail 'Symbolic links are not allowed in the source content model.'
if [ -d "${TARGET_CORE}" ]; then
  [ -z "$(find "${TARGET_CORE}" -type l -print -quit)" ] || fail 'Inspect symbolic links in the destination content model before publishing.'
fi
if [ -d "${TARGET_THEME}" ]; then
  [ -z "$(find "${TARGET_THEME}" -type l -print -quit)" ] || fail 'Inspect symbolic links in the destination theme before publishing.'
fi
for name in "${OWNED_MU_FILES[@]}"; do
  [ -f "${SOURCE_MU}/${name}" ] && [ ! -L "${SOURCE_MU}/${name}" ] || fail 'A project-owned MU-plugin is missing or is a symbolic link.'
  [ ! -L "${TARGET_MU}/${name}" ] || fail 'A project-owned MU-plugin destination is a symbolic link.'
  if [ -e "${TARGET_MU}/${name}" ] && [ ! -f "${TARGET_MU}/${name}" ]; then fail 'A project-owned MU-plugin destination is not a regular file.'; fi
done
if command -v php >/dev/null 2>&1; then
  while IFS= read -r -d '' file; do
    php -n -l "${file}" >/dev/null || fail 'PHP syntax validation failed.'
  done < <(find "${SOURCE_THEME}" "${SOURCE_CORE}" -type f -name '*.php' -print0)
  for name in "${OWNED_MU_FILES[@]}"; do
    php -n -l "${SOURCE_MU}/${name}" >/dev/null || fail 'MU-plugin PHP syntax validation failed.'
  done
fi
BACKUP_ROOT="${DEPLOY_BACKUP_ROOT:-${REPOPATH}/.private/deploy-backups}"
case "${BACKUP_ROOT}" in /*) ;; *) fail 'The recovery directory must be absolute.' ;; esac
case "${BACKUP_ROOT}/" in */../*|*/./*) fail 'The recovery directory must not contain dot path segments.' ;; esac
# Resolve existing ancestors before creating anything: a symlink must not put
# a recovery copy inside the public site.
backup_parent="${BACKUP_ROOT}"
while [ ! -e "${backup_parent}" ]; do backup_parent="$(dirname "${backup_parent}")"; done
[ -d "${backup_parent}" ] || fail 'The recovery parent is not a directory.'
resolved_parent="$(cd "${backup_parent}" && pwd -P)"
case "${resolved_parent}/" in "${SITEPATH}/"*) fail 'Recovery copies must remain outside the public site.' ;; esac
if [ "${DRY_RUN}" -eq 1 ]; then
  printf 'DRY RUN: %s -> %s\n' "${SOURCE_THEME}" "${TARGET_THEME}"
  if [ -d "${SITEPATH}/wp-content/themes" ]; then
    rsync -rltcn --itemize-changes --exclude='.DS_Store' --exclude='.git' --exclude='.private' "${SOURCE_THEME}/" "${TARGET_THEME}/"
  fi
  for name in "${OWNED_MU_FILES[@]}"; do printf 'DRY RUN: owned MU-plugin %s\n' "${name}"; done
  printf 'DRY RUN: owned content model %s\n' "${TARGET_CORE}"
  printf 'DRY RUN: no files, database, configuration or media were changed.\n'
  exit 0
fi
# Recovery copies contain managed code only and must remain outside the public site.
case "${BACKUP_ROOT}/" in "${SITEPATH}/"*) fail 'Recovery copies must remain outside the public site.' ;; esac
mkdir -p "${BACKUP_ROOT}"
BACKUP_ROOT="$(cd "${BACKUP_ROOT}" && pwd -P)"
case "${BACKUP_ROOT}/" in "${SITEPATH}/"*) fail 'Recovery copies must remain outside the public site.' ;; esac
BACKUP_DIR="$(mktemp -d "${BACKUP_ROOT}/code-before-XXXXXXXX")"
members=()
if [ -d "${TARGET_THEME}" ]; then members+=(wp-content/themes/sitio-cero); fi
if [ -d "${TARGET_CORE}" ]; then members+=(wp-content/mu-plugins/sitio-cero-content); fi
for name in "${OWNED_MU_FILES[@]}"; do
  if [ -f "${TARGET_MU}/${name}" ]; then members+=("wp-content/mu-plugins/${name}"); fi
done
if [ "${#members[@]}" -gt 0 ]; then
  tar -C "${SITEPATH}" -czf "${BACKUP_DIR}/code-before.tar.gz" "${members[@]}"
else
  tar -czf "${BACKUP_DIR}/code-before.tar.gz" -T /dev/null
fi
printf '%s\n' "${SITEPATH}" > "${BACKUP_DIR}/destination.txt"
printf 'Recovery copy: %s\n' "${BACKUP_DIR}"
# Public code must remain readable by the web server. Private copies retain 0600.
umask 022
mkdir -p "${TARGET_THEME}" "${TARGET_MU}" "${TARGET_CORE}"
# No deletion: destination-only files and third-party MU-plugins survive publication.
rsync -rltc --itemize-changes --exclude='.DS_Store' --exclude='.git' --exclude='.private' --exclude='/config/fields.json' "${SOURCE_CORE}/" "${TARGET_CORE}/"
rsync -tc --itemize-changes "${SOURCE_CORE}/config/fields.json" "${TARGET_CORE}/config/fields.json"
for name in "${OWNED_MU_FILES[@]}"; do rsync -tc --itemize-changes "${SOURCE_MU}/${name}" "${TARGET_MU}/${name}"; done
rsync -rltc --itemize-changes --exclude='.DS_Store' --exclude='.git' --exclude='.private' --exclude='/functions.php' --exclude='/inc/content-integrity.php' "${SOURCE_THEME}/" "${TARGET_THEME}/"
rsync -tc --itemize-changes "${SOURCE_THEME}/functions.php" "${TARGET_THEME}/functions.php"
if [ -f "${SOURCE_THEME}/inc/content-integrity.php" ]; then
  mkdir -p "${TARGET_THEME}/inc"
  rsync -tc --itemize-changes "${SOURCE_THEME}/inc/content-integrity.php" "${TARGET_THEME}/inc/content-integrity.php"
fi
printf 'OK: theme and owned MU-plugins published. Database, core, configuration and media preserved.\n'
