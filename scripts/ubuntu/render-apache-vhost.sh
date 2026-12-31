#!/usr/bin/env bash
#
# Prints Apache configuration for this project. Changes nothing. Does not use sudo.
#
#   bash scripts/ubuntu/render-apache-vhost.sh           # dedicated virtual host
#   bash scripts/ubuntu/render-apache-vhost.sh --deny    # default-host deny rule

set -Eeuo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
PROJECT="$ROOT"
MODE="vhost"

fail() { printf 'error: %s\n' "$1" >&2; exit 1; }

for argument in "$@"; do
    case "$argument" in
        --deny) MODE="deny" ;;
        --help|-h)
            printf 'Usage: bash scripts/ubuntu/render-apache-vhost.sh [--deny] [project-path]\n'
            exit 0
            ;;
        *)
            PROJECT="$argument"
            ;;
    esac
done

if [[ "$MODE" == "deny" ]]; then
    TEMPLATE="$ROOT/scripts/apache/thulika-deny-default.ubuntu.conf"
else
    TEMPLATE="$ROOT/scripts/apache/thulika.localhost.ubuntu.conf"
fi

[[ -f "$TEMPLATE" ]] || fail "template missing: $TEMPLATE"
[[ -f "$PROJECT/artisan" && -f "$PROJECT/public/index.php" ]] \
    || fail "not a Thulika project: $PROJECT"
[[ "$PROJECT" == /* ]] || fail "project path must be absolute"
[[ "$PROJECT" != *['"$`']* ]] || fail "project path contains unsupported characters"

sed "s|PROJECT_ROOT|${PROJECT}|g" "$TEMPLATE"
