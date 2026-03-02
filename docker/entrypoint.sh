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

# Regenerate package manifest with full PHP extensions available
# (composer dump-autoload used --no-scripts so this was skipped at build time)
su -s /bin/sh www-data -c "php /var/www/html/artisan package:discover --ansi" || true

# Start php-fpm in the background
php-fpm -D

exec "$@"
