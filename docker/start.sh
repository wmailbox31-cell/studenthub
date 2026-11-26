#!/usr/bin/env sh
set -eu
cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
  echo "APP_KEY is missing. Set it in Render environment variables."
  exit 1
fi

php artisan storage:link || true
php artisan migrate --force
php artisan optimize
exec apache2-foreground
