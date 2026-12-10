#!/usr/bin/env bash
set -euo pipefail
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd -P)"
printf 'INFO: full snapshots are no longer deployment packages; generating project-owned code only.\n'
exec /bin/bash "${SCRIPT_DIR}/package-code.sh" "$@"
