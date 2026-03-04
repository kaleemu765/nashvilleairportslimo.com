#!/bin/sh
set -e

# Ensure all required storage subdirectories exist
# (the volume is mounted at /var/www/html/storage so dirs may be missing)
mkdir -p \
    /var/www/html/storage/logs \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/app/public \
    /var/www/html/bootstrap/cache

# Fix permissions on mounted volumes
chown -R www-data:www-data \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache

chmod -R 775 \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache

# Run artisan bootstrap steps as root so there are no file-permission barriers.
# Root can always read the mounted .env and write/delete any cache file.
# PHP-FPM (www-data) only needs read access to the generated cache files,
# which root creates as world-readable (644) by default.
php /var/www/html/artisan package:discover --ansi || true

# Wipe any stale cache that may have been baked into the image, then
# rebuild with the production .env that is now mounted and readable.
php /var/www/html/artisan optimize:clear --quiet
php /var/www/html/artisan optimize --quiet
php /var/www/html/artisan storage:link --quiet 2>/dev/null || true

# Start php-fpm in the background
php-fpm -D

exec "$@"
