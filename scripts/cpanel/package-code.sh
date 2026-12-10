#!/usr/bin/env bash
set -euo pipefail
umask 077
export COPYFILE_DISABLE=1
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd -P)"
REPOPATH="$(cd "${SCRIPT_DIR}/../.." && pwd -P)"
OUTPUT_DIR="${OUTPUT_DIR:-${REPOPATH}/.private/packages}"
SOURCE_THEME="${REPOPATH}/wp-content/themes/sitio-cero"
SOURCE_MU="${REPOPATH}/wp-content/mu-plugins/cpt-menu-alpha-order.php"
SOURCE_CORE="${REPOPATH}/wp-content/mu-plugins/sitio-cero-content"
SOURCE_LOADER="${REPOPATH}/wp-content/mu-plugins/sitio-cero-content.php"
[ "$#" -eq 0 ] || { printf 'ERROR: no arguments are supported.\n' >&2; exit 1; }
[ -f "${SOURCE_THEME}/style.css" ] && [ -f "${SOURCE_THEME}/functions.php" ] && [ -f "${SOURCE_MU}" ] && [ -f "${SOURCE_LOADER}" ] || { printf 'ERROR: project-owned code is incomplete.\n' >&2; exit 1; }
command -v php >/dev/null 2>&1 || { printf 'ERROR: PHP CLI is required.\n' >&2; exit 1; }
php -n "${SCRIPT_DIR}/validate-code.php" "${REPOPATH}"
[ -z "$(find "${SOURCE_THEME}" -type l -print -quit)" ] && [ ! -L "${SOURCE_MU}" ] || { printf 'ERROR: symbolic links are not permitted in the package.\n' >&2; exit 1; }
[ ! -L "${SOURCE_LOADER}" ] && [ ! -L "${SOURCE_CORE}" ] && [ -z "$(find "${SOURCE_CORE}" -type l -print -quit)" ] || { printf 'ERROR: symbolic links are not permitted in the content model.\n' >&2; exit 1; }
mkdir -p "${OUTPUT_DIR}"
PACKAGE_DIR="$(mktemp -d "${OUTPUT_DIR}/code-XXXXXXXX")"
PACKAGE="${PACKAGE_DIR}/sitio-cero-code.tar.gz"
tar -C "${REPOPATH}" --exclude='.DS_Store' --exclude='.git' --exclude='.private' -czf "${PACKAGE}" wp-content/themes/sitio-cero wp-content/mu-plugins/cpt-menu-alpha-order.php wp-content/mu-plugins/sitio-cero-content.php wp-content/mu-plugins/sitio-cero-content
printf 'OK: code-only package: %s\n' "${PACKAGE}"
