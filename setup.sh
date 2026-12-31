#!/usr/bin/env bash
#
# Prepares Thulika Hampers for local development.
# Never uses sudo, never installs system software, never overwrites an existing .env,
# never resets a database.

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
  --migrate   Also run migrations and the seeder when the database is ready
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

env_value() {
    local key="$1"
    [[ -f .env ]] || return 0
    # Read one key without printing the file. Values stay in this process.
    awk -F= -v key="$key" '
        $0 ~ "^" key "=" {
            sub("^" key "=", "")
            gsub(/^"/, "")
            gsub(/"$/, "")
            print
            exit
        }
    ' .env
}

# --- Requirements -----------------------------------------------------------

info "Checking requirements"

command -v "$PHP_BIN" >/dev/null || fail "PHP not found: $PHP_BIN"
"$PHP_BIN" -r 'exit(PHP_VERSION_ID >= 80200 ? 0 : 1);' \
    || fail "PHP 8.2 or later is required, found $("$PHP_BIN" -r 'echo PHP_VERSION;')"
ok "PHP $("$PHP_BIN" -r 'echo PHP_VERSION;') (local development; production needs a supported PHP)"

if "$PHP_BIN" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);'; then
    warn "this PHP is newer than the project's locked 8.2 platform; Composer still resolves for 8.2"
fi

missing=()
for extension in "${REQUIRED_EXTENSIONS[@]}"; do
    "$PHP_BIN" -r 'exit(extension_loaded($argv[1]) ? 0 : 1);' "$extension" || missing+=("$extension")
done
[[ ${#missing[@]} -eq 0 ]] || fail "missing PHP extensions: ${missing[*]}"
ok "PHP extensions"

COMPOSER_PATH="$(command -v composer)" || fail "Composer not found"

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
    mysql_version="$(mysql --version)"
    ok "$mysql_version"
    [[ "$mysql_version" == *MariaDB* ]] && warn "MariaDB was detected. This project targets MySQL 8.x; do not switch without checking compatibility."
else
    warn "MySQL client not found. The site can start without a database until M005, but tests need MySQL 8."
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
    ok ".env created from the template"
fi

if [[ -t 0 && -z "$(env_value DB_PASSWORD)" ]]; then
    printf '    Database password for the restricted MySQL user (leave empty to skip): '
    db_password=""
    IFS= read -r -s db_password || true
    printf '\n'
    if [[ -n "$db_password" ]]; then
        # Replace only an empty DB_PASSWORD line. Never rewrite other keys.
        tmp="$(mktemp)"
        awk -v password="$db_password" '
            BEGIN { done = 0 }
            /^DB_PASSWORD=/ && done == 0 { print "DB_PASSWORD=" password; done = 1; next }
            { print }
        ' .env > "$tmp"
        mv "$tmp" .env
        chmod 600 .env
        ok "DB_PASSWORD written to .env"
        unset db_password
    fi
fi

if [[ -e .env.testing ]]; then
    ok ".env.testing exists and was left unchanged"
else
    (umask 077 && cp .env.testing.example .env.testing)
    chmod 600 .env.testing
    ok ".env.testing created from the template; put the test password in that file"
fi

[[ -z "$(find .env -perm /004)" ]] || warn ".env is readable by other users; keep it owner-only, or group-readable only for Apache"
[[ ! -e .env.testing || -z "$(find .env.testing -perm /004)" ]] || warn ".env.testing is readable by other users; keep it owner-only"

if [[ "$PWD" == /var/www/* && ! -e /etc/apache2/sites-enabled/thulika.localhost.conf \
    && -n "$(find . -maxdepth 0 -perm /055)" ]]; then
    warn "this folder may be served by a web server; keep it private until the Apache site is approved"
fi

# --- Database ---------------------------------------------------------------

db_ready=false
if [[ -f vendor/autoload.php ]]; then
    if "$PHP_BIN" artisan db:show --no-interaction >/dev/null 2>&1; then
        db_ready=true
        ok "database connection succeeded"
        db_version="$("$PHP_BIN" artisan db:show --no-interaction 2>/dev/null | awk -F: '/MySQL|MariaDB|Version/ {print; exit}')"
        [[ -n "$db_version" ]] && ok "${db_version#"${db_version%%[![:space:]]*}"}"
    else
        warn "database is not reachable with the current .env user. Create a restricted MySQL 8 user; never use root. See docs/SETUP-UBUNTU.md"
    fi
fi

if [[ "$MIGRATE" == true ]]; then
    [[ "$db_ready" == true ]] || fail "cannot migrate: the database is not reachable"
    info "Running migrations"
    "$PHP_BIN" artisan migrate --force --no-interaction
    info "Seeding base data"
    "$PHP_BIN" artisan db:seed --force --no-interaction
elif [[ "$db_ready" == true ]]; then
    info "Database is reachable. Run ./setup.sh --migrate to apply pending migrations."
else
    info "Database not touched."
fi

# --- Assets -----------------------------------------------------------------

info "Preparing photographs"
"$PHP_BIN" -d memory_limit=1G scripts/build-images.php

info "Building frontend assets"
if [[ -f public/hot ]]; then
    rm -f public/hot
    warn "removed a leftover Vite hot file so Apache will use the compiled assets"
fi
npm run build
[[ -f public/build/manifest.json ]] || fail "Vite manifest was not generated"

info "Preparing storage"
mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
if [[ ! -e public/storage ]]; then
    if "$PHP_BIN" artisan storage:link --no-interaction >/dev/null 2>&1; then
        ok "public/storage link created"
    else
        warn "could not create public/storage. Private files stay in storage/app and are not published."
    fi
else
    ok "public/storage already exists"
fi

"$PHP_BIN" artisan config:clear --no-interaction >/dev/null
"$PHP_BIN" artisan about --only=environment --no-interaction >/dev/null \
    || fail "Laravel could not read the application configuration"

info "Setup finished"
printf '    Local URL after Apache is configured: http://thulika.localhost\n'
printf '    Optional troubleshooting server: %s artisan serve\n' "$PHP_BIN"
printf '    Remaining steps:\n'
printf '      1. Put the database password in .env if it is still empty.\n'
printf '      2. Ask for approval, then install the Apache site in docs/LOCAL-APACHE-SETUP.md.\n'
printf '      3. After frontend edits, run: npm run build\n'
