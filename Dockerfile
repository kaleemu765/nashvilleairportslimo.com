# ============================================================
# Stage 1: Build frontend assets
# ============================================================
FROM node:20-alpine AS assets-builder

WORKDIR /app

COPY package*.json ./
RUN npm install

COPY . .
RUN npm run build

# ============================================================
# Stage 2: Install Composer dependencies (no scripts)
# ============================================================
FROM composer:2.8 AS composer-builder

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-scripts \
    --prefer-dist \
    --ignore-platform-reqs

COPY . .
RUN composer dump-autoload --no-dev --optimize --no-scripts

# ============================================================
# Stage 3: Production image
# ============================================================
FROM php:8.4-fpm-alpine AS production

# Install system packages
RUN apk add --no-cache \
    nginx \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    freetype-dev \
    icu-dev \
    zip \
    unzip \
    && rm -rf /var/cache/apk/*

# Install PHP extensions
RUN docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        gd \
        bcmath \
        opcache \
        exif \
        pcntl \
        intl

WORKDIR /var/www/html

# Copy application source
COPY --chown=www-data:www-data . .

# Copy vendor from composer stage (overrides local vendor if any)
COPY --chown=www-data:www-data --from=composer-builder /app/vendor ./vendor

# Copy compiled frontend assets
COPY --chown=www-data:www-data --from=assets-builder /app/public/build ./public/build

# Copy Docker config files
COPY docker/nginx/default.conf /etc/nginx/http.d/default.conf
COPY docker/php/php.ini /usr/local/etc/php/conf.d/app.ini
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/www.conf
COPY docker/entrypoint.sh /entrypoint.sh

# Tune php-fpm pool settings for low-memory multi-site hosts
RUN sed -i 's|^pm = .*|pm = dynamic|' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's|^pm\.start_servers = .*|pm.start_servers = 1|' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's|^pm\.min_spare_servers = .*|pm.min_spare_servers = 1|' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's|^pm\.max_spare_servers = .*|pm.max_spare_servers = 2|' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's|^pm\.max_children = .*|pm.max_children = 5|' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's|^pm\.max_requests = .*|pm.max_requests = 500|' /usr/local/etc/php-fpm.d/www.conf

# Create required storage directories and set permissions
RUN mkdir -p \
        storage/logs \
        storage/framework/sessions \
        storage/framework/views \
        storage/framework/cache/data \
        storage/app/public \
        bootstrap/cache \
    && chown -R www-data:www-data . \
    && chmod -R 755 . \
    && chmod -R 775 storage bootstrap/cache \
    && chmod +x /entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
CMD ["nginx", "-g", "daemon off;"]
