#!/bin/sh
set -eu

PORT="${PORT:-8000}"
cd /var/www/html

# The demo database is rebuilt on every boot, so the API always comes back with
# the same realistic data and the documented demo token still works.
php artisan migrate:fresh --force
php artisan db:seed --class=DemoSeeder --force

php artisan config:cache
php artisan route:cache

echo "Event Management API listening on 0.0.0.0:${PORT}"
exec php artisan serve --host=0.0.0.0 --port="${PORT}"
