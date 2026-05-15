#!/usr/bin/env bash
# UzTruck-Master — one-command Docker launch (Sail + migrate + seed + assets)
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

SAIL="${ROOT}/vendor/bin/sail"
COMPOSER_IMAGE="${SAIL_COMPOSER_IMAGE:-laravelsail/php84-composer:latest}"
export WWWUSER="${WWWUSER:-$(id -u)}"
export WWWGROUP="${WWWGROUP:-$(id -g)}"

log() { printf '\n\033[1;36m▶ %s\033[0m\n' "$*"; }
die() { printf '\n\033[1;31m✖ %s\033[0m\n' "$*" >&2; exit 1; }

require_docker() {
    if ! docker info >/dev/null 2>&1; then
        die "Docker is not running. Start Docker Desktop and run this script again."
    fi
}

ensure_env() {
    if [[ ! -f .env ]]; then
        log "Creating .env from .env.example"
        cp .env.example .env
    fi
}

composer_install_host() {
    if [[ -x vendor/bin/sail ]]; then
        return 0
    fi

    mkdir -p "${ROOT}/.composer-cache"

    log "Installing Composer dependencies (one-time, via Docker)"
    docker run --rm \
        -u "${WWWUSER}:${WWWGROUP}" \
        -v "${ROOT}:/var/www/html" \
        -w /var/www/html \
        -e COMPOSER_HOME=/var/www/html/.composer-cache \
        -e COMPOSER_CACHE_DIR=/var/www/html/.composer-cache \
        -e COMPOSER_PROCESS_TIMEOUT=600 \
        "${COMPOSER_IMAGE}" \
        composer install --no-interaction --prefer-dist --optimize-autoloader
}

install_npm_assets() {
    # Remove stale Docker volume from older compose files (causes EACCES on node_modules)
    docker volume rm chinese_trucks_project_sail-node-modules 2>/dev/null || true

    if [[ -d node_modules ]] && [[ ! -w node_modules ]]; then
        log "Fixing node_modules permissions (root-owned from old volume)"
        docker run --rm -v "${ROOT}:/var/www/html" alpine sh -c "rm -rf /var/www/html/node_modules"
    fi

    if [[ -f package-lock.json ]]; then
        "${SAIL}" npm ci --no-audit --no-fund
    else
        "${SAIL}" npm install --no-audit --no-fund
    fi
}

wait_for_mysql() {
    log "Waiting for MySQL to accept connections"
    local db_pass
    db_pass="$(grep -E '^DB_PASSWORD=' .env 2>/dev/null | head -1 | cut -d= -f2- | tr -d "\"'" | xargs)"
    db_pass="${db_pass:-password}"
    local i=0
    until "${SAIL}" exec -T mysql mysqladmin ping -h localhost -uroot -p"${db_pass}" --silent 2>/dev/null; do
        i=$((i + 1))
        if [[ $i -ge 60 ]]; then
            die "MySQL did not become ready in time."
        fi
        sleep 2
    done
}

ensure_app_key() {
    if grep -q '^APP_KEY=$' .env 2>/dev/null || grep -q '^APP_KEY=\s*$' .env 2>/dev/null; then
        log "Generating APP_KEY"
        "${SAIL}" artisan key:generate --force
    else
        log "APP_KEY already set — skipping key:generate"
    fi
}

main() {
    require_docker
    ensure_env
    composer_install_host

    [[ -x "${SAIL}" ]] || die "Sail not found at ${SAIL}. Run composer install first."

    log "Starting containers (Sail up -d)"
    "${SAIL}" up -d

    # Load DB password for health wait
    # shellcheck disable=SC1091
    set -a && source .env 2>/dev/null || true && set +a
    wait_for_mysql

    ensure_app_key

    log "Running migrations and DiagnosticSeeder"
    "${SAIL}" artisan migrate --seed --force

    log "Installing npm dependencies inside the container"
    install_npm_assets

    log "Building frontend assets (npm run build)"
    "${SAIL}" npm run build

    printf '\n\033[1;32m✔ UzTruck-Master is ready at %s\033[0m\n' "${APP_URL:-http://localhost}"
    printf '  Workshop UI: %s\n' "${APP_URL:-http://localhost}"
    printf '  API search:  %s/api/diagnostics/search?q=141\n\n' "${APP_URL:-http://localhost}"
}

main "$@"
