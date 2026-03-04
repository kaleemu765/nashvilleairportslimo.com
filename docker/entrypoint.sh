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

# Build optimized cache now that .env is mounted and all extensions are available.
# Running here (not in the pipeline) guarantees env vars are present and avoids
# timing races with the pipeline's sleep-based wait.
su -s /bin/sh www-data -c "php /var/www/html/artisan optimize:clear --quiet" || true
su -s /bin/sh www-data -c "php /var/www/html/artisan optimize --quiet" || true
su -s /bin/sh www-data -c "php /var/www/html/artisan storage:link --quiet" 2>/dev/null || true

# Start php-fpm in the background
php-fpm -D

exec "$@"
