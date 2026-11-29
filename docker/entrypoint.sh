#!/bin/sh
set -eu

: "${APP_KEY:?APP_KEY must be configured in the Render environment}"
: "${DB_URL:?DB_URL must be configured in the Render environment}"

php artisan migrate --force --seed
php artisan config:cache
php artisan view:cache

exec /usr/bin/supervisord -n -c /etc/supervisord.conf
