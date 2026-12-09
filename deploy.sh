#!/usr/bin/env bash
#
# Deploy the tmcgulberg theme over SSH: rsync the theme tree, then run
# wp-cli on the server to activate it (which triggers the one-time seed).
#
# Usage:
#   DEPLOY_HOST=user@server DEPLOY_PATH=/var/www/html/wp-content/themes/tmcgulberg ./deploy.sh
#
# Optional:
#   DEPLOY_SSH_PORT=22   DEPLOY_SSH_KEY=~/.ssh/id_ed25519   DEPLOY_WP=wp
#
set -euo pipefail

: "${DEPLOY_HOST:?Set DEPLOY_HOST (user@server)}"
: "${DEPLOY_PATH:?Set DEPLOY_PATH (remote wp-content/themes/tmcgulberg path)}"

DEPLOY_SSH_PORT="${DEPLOY_SSH_PORT:-22}"
DEPLOY_SSH_KEY="${DEPLOY_SSH_KEY:-}"
DEPLOY_WP="${DEPLOY_WP:-wp}"

SSH_OPTS=(-p "$DEPLOY_SSH_PORT")
if [[ -n "$DEPLOY_SSH_KEY" ]]; then
	SSH_OPTS+=(-i "$DEPLOY_SSH_KEY")
fi
SSH_CMD=(ssh "${SSH_OPTS[@]}" "$DEPLOY_HOST")
RSYNC_RSH="ssh -p $DEPLOY_SSH_PORT${DEPLOY_SSH_KEY:+ -i $DEPLOY_SSH_KEY}"

SRC="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)/"
echo "==> Syncing theme to ${DEPLOY_HOST}:${DEPLOY_PATH}"

rsync -az --delete \
	--rsh="$RSYNC_RSH" \
	--exclude '.git/' \
	--exclude 'image-search/' \
	--exclude 'node_modules/' \
	"$SRC" "${DEPLOY_HOST}:${DEPLOY_PATH}"

echo "==> Activating theme (runs inc/seed.php on first activation)"
"${SSH_CMD[@]}" "cd '$DEPLOY_PATH/../../..' && $DEPLOY_WP theme activate tmcgulberg || true"

echo "==> Flushing rewrites and cache"
"${SSH_CMD[@]}" "cd '$DEPLOY_PATH/../../..' && $DEPLOY_WP rewrite flush && $DEPLOY_WP cache flush"

echo "==> Done. Site: https://$(printf '%s' "$DEPLOY_HOST" | sed 's/.*@//')"
