#!/usr/bin/env bash
#
# Runs Gitleaks and Semgrep Community Edition against this project.
# Both are installed into .tools/ (ignored by Git). No sudo, nothing outside the project.
#
#   ./scripts/security-scan.sh            install if needed, then scan
#   ./scripts/security-scan.sh --install  install only

set -Eeuo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.."

GITLEAKS_VERSION="8.30.1"
GITLEAKS_SHA256="551f6fc83ea457d62a0d98237cbad105af8d557003051f41f3e7ca7b3f2470eb"
SEMGREP_VERSION="1.190.0"

TOOLS="$PWD/.tools"
export XDG_CACHE_HOME="$TOOLS/cache" XDG_CONFIG_HOME="$TOOLS/config"
export SEMGREP_SETTINGS_FILE="$TOOLS/config/semgrep.yml" SEMGREP_LOG_FILE="$TOOLS/semgrep.log"
export SEMGREP_VERSION_CACHE_PATH="$TOOLS/cache/semgrep_version" SEMGREP_ENABLE_VERSION_CHECK=0

[[ "$(id -u)" -ne 0 ]] || { echo "error: do not run as root" >&2; exit 1; }
mkdir -p "$TOOLS/bin" "$XDG_CACHE_HOME" "$XDG_CONFIG_HOME"

if [[ "$("$TOOLS/bin/gitleaks" version 2>/dev/null || true)" != "$GITLEAKS_VERSION" ]]; then
    [[ "$(uname -m)" == x86_64 ]] || { echo "error: only x86_64 is supported" >&2; exit 1; }
    archive="$TOOLS/gitleaks.tar.gz"
    curl -fsSL --retry 4 --retry-all-errors --retry-delay 2 -o "$archive" \
        "https://github.com/gitleaks/gitleaks/releases/download/v$GITLEAKS_VERSION/gitleaks_${GITLEAKS_VERSION}_linux_x64.tar.gz"
    echo "$GITLEAKS_SHA256  $archive" | sha256sum --check --quiet
    tar -xzf "$archive" -C "$TOOLS/bin" gitleaks
    rm "$archive"
fi

if [[ "$("$TOOLS/semgrep/bin/semgrep" --version 2>/dev/null || true)" != "$SEMGREP_VERSION" ]]; then
    python3 -m venv --clear "$TOOLS/semgrep"
    "$TOOLS/semgrep/bin/pip" install --quiet --disable-pip-version-check --only-binary :all: "semgrep==$SEMGREP_VERSION"
fi

echo "Gitleaks $("$TOOLS/bin/gitleaks" version), Semgrep $("$TOOLS/semgrep/bin/semgrep" --version)"
[[ "${1:-}" != "--install" ]] || exit 0

status=0

echo; echo "==> Gitleaks: Git history"
"$TOOLS/bin/gitleaks" git --no-banner --redact --verbose . || status=1

echo; echo "==> Gitleaks: tracked and new files"
snapshot="$(mktemp -d "$TOOLS/snapshot.XXXX")"
trap 'rm -rf "$snapshot"' EXIT
git ls-files -z --cached --others --exclude-standard | xargs -0 cp --parents -t "$snapshot" 2>/dev/null || true
"$TOOLS/bin/gitleaks" dir --no-banner --redact --verbose "$snapshot" || status=1

echo; echo "==> Semgrep"
PATH="$TOOLS/semgrep/bin:$PATH" "$TOOLS/semgrep/bin/semgrep" scan --error --metrics=off --disable-version-check \
    --config p/php --config p/javascript --config p/security-audit --config p/owasp-top-ten --config p/secrets \
    --exclude vendor --exclude node_modules --exclude public/build --exclude .tools . || status=1

exit "$status"
