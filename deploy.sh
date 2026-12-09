#!/usr/bin/env bash
#
# deploy.sh — one-shot production deploy for tmcgulberg.com
# Usage (from your local machine):
#   ./deploy.sh user@your-server.com /var/www/tmcgulberg
#
# The script runs over SSH: pulls the latest commit, installs PHP
# (Composer) and Node dependencies, builds the frontend, migrates the
# database and refreshes every Laravel cache.

set -euo pipefail

HOST="${1:?Usage: ./deploy.sh user@host /var/www/path}"
PATH_REMOTE="${2:-/var/www/tmcgulberg}"
BRANCH="${BRANCH:-main}"

echo "==> Deploying ${BRANCH} to ${HOST}:${PATH_REMOTE}"

ssh -o StrictHostKeyChecking=accept-new "${HOST}" bash -s <<REMOTE
set -euo pipefail
cd "${PATH_REMOTE}"

echo "==> Pulling ${BRANCH}"
git fetch origin
git checkout "${BRANCH}"
git pull --ff-only origin "${BRANCH}"

echo "==> PHP dependencies (composer)"
composer install --no-dev --optimize-autoloader --no-interaction --no-progress

echo "==> Frontend build (Vite + Tailwind + Alpine)"
if [ -f package-lock.json ]; then
    npm ci --no-audit --no-fund
else
    npm install --no-audit --no-fund
fi
npm run build

echo "==> Environment"
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate --ansi
fi

echo "==> Database migrations"
php artisan migrate --force

echo "==> Storage link + caches"
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache 2>/dev/null || true

echo "==> Permissions"
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rw storage bootstrap/cache

echo "==> Done ✅"
REMOTE
