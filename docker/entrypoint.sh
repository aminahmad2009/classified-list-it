#!/bin/sh
set -e
# Run once on container start, before Apache starts.
# In Coolify, run these as a deploy command instead if preferred.
php artisan migrate --force || true
php artisan storage:link || true
exec "$@"
