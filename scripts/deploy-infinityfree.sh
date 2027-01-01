#!/usr/bin/env bash
#
# Builds, scans and uploads the static demonstration package to InfinityFree.
# The FTP password is typed locally with hidden input. It is never stored.
#
#   ./scripts/deploy-infinityfree.sh
#   ./scripts/deploy-infinityfree.sh --upload-only
#   ./scripts/deploy-infinityfree.sh --rollback

set -Eeuo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

UPLOAD_ONLY=false
ROLLBACK=false

for argument in "$@"; do
    case "$argument" in
        --upload-only) UPLOAD_ONLY=true ;;
        --rollback) ROLLBACK=true; UPLOAD_ONLY=true ;;
        --help|-h)
            cat <<'EOF'
Usage: ./scripts/deploy-infinityfree.sh [option]

  (none)         Build assets, export, scan, then upload over explicit FTPS
  --upload-only  Upload the current deploy/infinityfree package
  --rollback     Upload deploy/rollback-previous if that folder exists
EOF
            exit 0
            ;;
        *)
            printf 'error: unknown option: %s\n' "$argument" >&2
            exit 1
            ;;
    esac
done

need() {
    command -v "$1" >/dev/null 2>&1 || {
        printf 'error: %s is required\n' "$1" >&2
        exit 1
    }
}

need php
need npm

if [[ ! -t 0 ]]; then
    printf 'error: run this script in a local terminal so the FTP password can be typed with hidden input\n' >&2
    exit 1
fi

if [[ "$ROLLBACK" == true ]]; then
    if [[ ! -d "$ROOT/deploy/rollback-previous" ]]; then
        printf 'error: no deploy/rollback-previous package is available\n' >&2
        exit 1
    fi
    rm -rf "$ROOT/deploy/infinityfree"
    cp -a "$ROOT/deploy/rollback-previous" "$ROOT/deploy/infinityfree"
elif [[ "$UPLOAD_ONLY" != true ]]; then
    if [[ -d "$ROOT/deploy/infinityfree" ]]; then
        rm -rf "$ROOT/deploy/rollback-previous"
        cp -a "$ROOT/deploy/infinityfree" "$ROOT/deploy/rollback-previous"
    fi
    npm run build
    php scripts/export-static-demo.php
fi

php scripts/scan-static-demo.php "$ROOT/deploy/infinityfree"

printf 'Checking explicit FTPS before asking for the password.\n'
php scripts/deploy-infinityfree.php --probe-only

printf 'FTP hostname [ftpupload.net]: '
read -r HOST
HOST="${HOST:-ftpupload.net}"

printf 'FTP port [21]: '
read -r PORT
PORT="${PORT:-21}"

printf 'Remote directory [htdocs]: '
read -r REMOTE
REMOTE="${REMOTE:-htdocs}"

printf 'FTP username: '
read -r USERNAME

printf 'FTP password (hidden): '
read -r -s PASSWORD
printf '\n'

if [[ -z "$USERNAME" || -z "$PASSWORD" ]]; then
    printf 'error: FTP username and password are required\n' >&2
    exit 1
fi

export INFINITYFREE_FTP_HOST="$HOST"
export INFINITYFREE_FTP_PORT="$PORT"
export INFINITYFREE_FTP_REMOTE="$REMOTE"
export INFINITYFREE_FTP_USER="$USERNAME"

# Pass the password on stdin so it does not appear in the process list.
printf '%s\n' "$PASSWORD" | php scripts/deploy-infinityfree.php --password-stdin
PASSWORD=""
unset PASSWORD INFINITYFREE_FTP_USER

printf '\nUpload finished. Checking the public demonstration address.\n'
php scripts/verify-infinityfree-demo.php
