#!/usr/bin/env bash
# Installs the throwaway WordPress from docker-compose.yml and activates the plugin.
# Local only: the admin login is admin / admin.
set -euo pipefail
cd "$(dirname "$0")/.."
export MSYS_NO_PATHCONV=1

wp() { docker compose run --rm cli wp "$@"; }

for _ in $(seq 1 60); do
  wp db query 'SELECT 1' >/dev/null 2>&1 && break
  sleep 2
done

if ! wp core is-installed >/dev/null 2>&1; then
  wp core install --url=http://localhost:8088 --title="Kitlet test shop" \
    --admin_user=admin --admin_password=admin --admin_email=admin@example.test --skip-email
fi
wp plugin activate kitlet
echo "WordPress is at http://localhost:8088 (admin / admin)."
