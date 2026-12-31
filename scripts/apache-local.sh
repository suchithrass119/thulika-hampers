#!/usr/bin/env bash
#
# Optional legacy helper. The permanent local site is the dedicated virtual host
# for http://thulika.localhost, documented in docs/LOCAL-APACHE-SETUP.md.
# This script still serves only public/, and only to this computer.
#
#   sudo ./scripts/apache-local.sh            enable
#   sudo ./scripts/apache-local.sh --remove   undo
#        ./scripts/apache-local.sh --print    show the Apache rule, change nothing

set -Eeuo pipefail

PROJECT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
WEB_ROOT="${WEB_ROOT:-/var/www/html}"
CONF_NAME="thulika-local"
CONF_FILE="/etc/apache2/conf-available/$CONF_NAME.conf"
APACHE_GROUP="www-data"

fail() { printf 'error: %s\n' "$1" >&2; exit 1; }

[[ "$PROJECT" == "$WEB_ROOT"/* ]] || fail "$PROJECT is not inside $WEB_ROOT"
URL_PATH="${PROJECT#"$WEB_ROOT"}/public"

print_rule() {
    cat <<EOF
# Created by scripts/apache-local.sh in $PROJECT
<Directory "$PROJECT">
    Options -Indexes
    AllowOverride None
    Require all denied
</Directory>

<Directory "$PROJECT/public">
    Require local
    DirectoryIndex index.php
    FallbackResource $URL_PATH/index.php
</Directory>
EOF
}

close_project() { chmod 700 "$PROJECT"; chmod 600 "$PROJECT/.env"; }
status() { curl -s -o /dev/null -w '%{http_code}' "http://localhost$1" || true; }

case "${1:-}" in
    --print) print_rule; exit 0 ;;
    ""|--remove) ;;
    *) fail "unknown option: $1" ;;
esac

[[ "$(id -u)" -eq 0 ]] || fail "run with sudo"
[[ -f "$PROJECT/.env" ]] || fail ".env is missing; run ./setup.sh first"

if [[ "${1:-}" == "--remove" ]]; then
    close_project
    a2disconf -q "$CONF_NAME"
    rm -f "$CONF_FILE"
    systemctl reload apache2
    echo "Removed. Apache can no longer read the project."
    exit 0
fi

# The rule goes live first. Only then is the project opened to Apache's group.
print_rule > "$CONF_FILE"
a2enconf -q "$CONF_NAME"
if ! apache2ctl configtest; then
    a2disconf -q "$CONF_NAME"
    rm -f "$CONF_FILE"
    fail "Apache rejected the rule; it was removed and nothing was reloaded"
fi
systemctl reload apache2
sleep 1

chgrp "$APACHE_GROUP" "$PROJECT" "$PROJECT/.env"
chmod 750 "$PROJECT"
chmod 640 "$PROJECT/.env"

for private in .env composer.json .git/config; do
    code="$(status "${URL_PATH%/public}/$private")"
    if [[ "$code" != 403 ]]; then
        close_project
        fail "$private returned $code instead of 403; the project was closed again"
    fi
done

code="$(status "$URL_PATH/index.php")"
[[ "$code" == 200 ]] || fail "private files are blocked, but the site returned $code; see /var/log/apache2/error.log"

echo "Ready: http://localhost$URL_PATH/index.php"
