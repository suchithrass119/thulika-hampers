#!/usr/bin/env bash
#
# Prepares Thulika Hampers for local development.
# Never uses sudo, never installs system software, never changes an existing .env.

set -Eeuo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")"

PHP_BIN="${PHP_BIN:-php}"
REQUIRED_EXTENSIONS=(bcmath curl dom fileinfo gd intl mbstring openssl pdo_mysql tokenizer xml zip)

CHECK_ONLY=false
MIGRATE=false

usage() {
    cat <<'EOF'
Usage: ./setup.sh [option]

  (none)      Check requirements, install dependencies, create .env, build assets
  --check     Check requirements only; change nothing
  --migrate   Also run database migrations
  --help      Show this help

Set PHP_BIN to use a specific PHP, for example: PHP_BIN=php8.2 ./setup.sh
EOF
}

info() { printf '\n==> %s\n' "$1"; }
ok()   { printf '    ok: %s\n' "$1"; }
warn() { printf '    warning: %s\n' "$1" >&2; }
fail() { printf '\nerror: %s\n' "$1" >&2; exit 1; }

for argument in "$@"; do
    case "$argument" in
        --check)   CHECK_ONLY=true ;;
        --migrate) MIGRATE=true ;;
        --help|-h) usage; exit 0 ;;
        *)         usage >&2; fail "unknown option: $argument" ;;
    esac
done

[[ "$(id -u)" -ne 0 ]] || fail "do not run this script as root or with sudo"

# --- Requirements -----------------------------------------------------------

info "Checking requirements"

command -v "$PHP_BIN" >/dev/null || fail "PHP not found: $PHP_BIN"
"$PHP_BIN" -r 'exit(PHP_VERSION_ID >= 80200 ? 0 : 1);' \
    || fail "PHP 8.2 or later is required, found $("$PHP_BIN" -r 'echo PHP_VERSION;')"
ok "PHP $("$PHP_BIN" -r 'echo PHP_VERSION;')"

missing=()
for extension in "${REQUIRED_EXTENSIONS[@]}"; do
    "$PHP_BIN" -r 'exit(extension_loaded($argv[1]) ? 0 : 1);' "$extension" || missing+=("$extension")
done
[[ ${#missing[@]} -eq 0 ]] || fail "missing PHP extensions: ${missing[*]}"
ok "PHP extensions"

COMPOSER_PATH="$(command -v composer)" || fail "Composer not found"

# Composer may be a PHP file or a shell wrapper that calls "php". Both must use PHP_BIN.
SHIM_DIR="$(mktemp -d)"
trap 'rm -rf "$SHIM_DIR"' EXIT
ln -s "$(command -v "$PHP_BIN")" "$SHIM_DIR/php"

IFS= read -r composer_first_line < "$COMPOSER_PATH" || true

composer_run() {
    if [[ "$composer_first_line" == *php* ]]; then
        "$SHIM_DIR/php" "$COMPOSER_PATH" "$@"
    else
        PATH="$SHIM_DIR:$PATH" "$COMPOSER_PATH" "$@"
    fi
}

composer_version="$(composer_run --version --no-ansi 2>/dev/null)" || fail "Composer does not run with $PHP_BIN"
[[ "$composer_version" =~ Composer\ version\ [0-9.]+ ]] || fail "unexpected output from $COMPOSER_PATH"
ok "${BASH_REMATCH[0]}"

command -v node >/dev/null || fail "Node.js not found"
command -v npm >/dev/null || fail "npm not found"
node -e 'const [a, b] = process.versions.node.split(".").map(Number); process.exit(a > 22 || (a === 22 && b >= 12) ? 0 : 1)' \
    || fail "Node.js 22.12 or later is required, found $(node -v)"
ok "Node.js $(node -v), npm $(npm -v)"

if command -v mysql >/dev/null; then
    ok "MySQL client"
else
    warn "MySQL client not found; a MySQL 8 server is needed from M005"
fi

if [[ "$CHECK_ONLY" == true ]]; then
    info "All requirements are met. Nothing was changed."
    exit 0
fi

# --- Dependencies -----------------------------------------------------------

info "Installing PHP dependencies from composer.lock"
composer_run install --no-interaction --prefer-dist
[[ -f vendor/autoload.php ]] || fail "Composer finished but vendor/autoload.php is missing"

info "Installing JavaScript dependencies from package-lock.json"
npm ci --no-fund

# --- Configuration ----------------------------------------------------------

info "Preparing configuration"
if [[ -e .env ]]; then
    ok ".env exists and was left unchanged"
    grep -Eq '^APP_KEY=.+' .env || warn "APP_KEY is empty; run: $PHP_BIN artisan key:generate"
else
    (umask 077 && cp .env.example .env)
    chmod 600 .env
    "$PHP_BIN" artisan key:generate --ansi
    ok ".env created; add your database password to it"
fi

[[ -z "$(find .env -perm /004)" ]] || warn ".env is readable by other users; run: chmod 600 .env"

# scripts/apache-local.sh installs a rule that makes group access safe.
if [[ "$PWD" == /var/www/* && ! -e /etc/apache2/conf-enabled/thulika-local.conf \
    && -n "$(find . -maxdepth 0 -perm /055)" ]]; then
    warn "this folder may be served by a web server; run: chmod 700 '$PWD'"
fi

# --- Assets and database ----------------------------------------------------

info "Preparing photographs"
"$PHP_BIN" -d memory_limit=1G scripts/build-images.php

info "Building assets"
npm run build

if [[ "$MIGRATE" == true ]]; then
    info "Running migrations"
    "$PHP_BIN" artisan migrate
else
    info "Database not touched. Run ./setup.sh --migrate once it is configured."
fi

info "Setup finished. Start the site with: $PHP_BIN artisan serve"
