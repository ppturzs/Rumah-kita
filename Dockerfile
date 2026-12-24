# Tahap 1: build CSS/JS
FROM node:20-alpine AS assets
WORKDIR /app
COPY . .
RUN npm ci && npm run build

# Tahap 2: aplikasi Laravel
FROM php:8.4-cli
RUN apt-get update && apt-get install -y libpq-dev unzip git \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN composer install --no-dev --optimize-autoloader --no-interaction
# Percayai proxy Render supaya link memakai https
RUN sed -i "s/protected \$proxies;/protected \$proxies = '*';/" app/Http/Middleware/TrustProxies.php
CMD php artisan storage:link; php artisan migrate --force && php artisan serve --no-reload --host=0.0.0.0 --port=${PORT:-10000}
