#!/usr/bin/env bash
# Production deploy for Hushmand License Server (single VPS path).
set -euo pipefail

APP_DIR="${APP_DIR:-$(cd "$(dirname "$0")" && pwd)}"
WEB_USER="${WEB_USER:-www-data}"
WEB_GROUP="${WEB_GROUP:-www-data}"
PHP_BIN="${PHP_BIN:-php}"

cd "$APP_DIR"

echo "==> License Server deploy: $(date -Is)"
echo "==> App dir: ${APP_DIR}"

if [[ ! -f .env ]]; then
  echo "ERROR: .env missing. Copy .env.example and configure APP_KEY, LICENSE_SIGNING_SECRET, DB_*."
  exit 1
fi

if command -v git >/dev/null 2>&1 && git rev-parse --is-inside-work-tree >/dev/null 2>&1; then
  echo "==> git pull"
  git pull --ff-only origin main
fi

if command -v composer >/dev/null 2>&1; then
  echo "==> composer install"
  composer install --no-dev --optimize-autoloader --no-interaction
fi

ensure_writable_paths() {
  echo "==> Ensuring writable paths for ${WEB_USER}:${WEB_GROUP}"

  mkdir -p \
    storage/app/public \
    storage/app/private \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    database

  if [[ "${DB_CONNECTION:-sqlite}" == "sqlite" ]] || grep -q '^DB_CONNECTION=sqlite' .env 2>/dev/null; then
    if [[ ! -f database/database.sqlite ]]; then
      touch database/database.sqlite
      echo "==> Created database/database.sqlite"
    fi
  fi

  if id "${WEB_USER}" >/dev/null 2>&1; then
    chown -R "${WEB_USER}:${WEB_GROUP}" storage bootstrap/cache database 2>/dev/null || {
      echo "WARNING: chown failed (not root?). Fix ownership manually:"
      echo "  sudo chown -R ${WEB_USER}:${WEB_GROUP} storage bootstrap/cache database"
    }
  fi

  chmod -R ug+rwx storage bootstrap/cache 2>/dev/null || true
  chmod -R u+rwX,g+rwX storage bootstrap/cache 2>/dev/null || true

  if [[ -f database/database.sqlite ]]; then
    chmod 664 database/database.sqlite 2>/dev/null || true
    chmod 775 database 2>/dev/null || true
  fi
}

ensure_writable_paths

echo "==> migrate"
"${PHP_BIN}" artisan migrate --force --no-interaction

echo "==> clear caches"
"${PHP_BIN}" artisan config:clear --no-interaction
"${PHP_BIN}" artisan view:clear --no-interaction
"${PHP_BIN}" artisan cache:clear --no-interaction

if [[ "${APP_ENV:-production}" != "local" ]]; then
  "${PHP_BIN}" artisan config:cache --no-interaction
  "${PHP_BIN}" artisan route:cache --no-interaction
fi

# Re-apply ownership after config:cache (writes bootstrap/cache as current user)
if id "${WEB_USER}" >/dev/null 2>&1; then
  chown -R "${WEB_USER}:${WEB_GROUP}" storage bootstrap/cache database 2>/dev/null || true
fi

echo "==> Health check"
curl -fsS "http://127.0.0.1:${PORT:-8080}/up" >/dev/null 2>&1 && echo "OK /up" || echo "NOTE: curl /up failed (set PORT or check web server)"

echo "==> Deploy finished"
