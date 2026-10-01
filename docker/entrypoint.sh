#!/bin/sh
# Production entrypoint for every PHP role (web, queue, scheduler).
# Env is only known at runtime, so the framework caches are built here, not in the image.
set -e

php artisan storage:link --quiet 2>/dev/null || true # already linked at build time; kept for safety
php artisan optimize # config, routes, views, events (+ Filament components/icons)

exec "$@"
