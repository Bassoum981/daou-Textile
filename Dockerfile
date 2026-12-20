# Image de production Daou Textile (Coolify) : Apache + PHP 8.5, worker de file et planificateur via supervisord.

# --- Base PHP commune : extensions requises par Laravel, Filament (intl) et Media Library (GD WebP, exif).
FROM php:8.5-apache AS base

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/

RUN apt-get update \
    && apt-get install -y --no-install-recommends curl supervisor unzip \
    && install-php-extensions bcmath exif gd intl opcache pcntl pdo_mysql zip \
    && a2enmod rewrite headers \
    && sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && echo 'ServerName localhost' > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername \
    && rm -rf /var/lib/apt/lists/*

COPY docker/php.ini /usr/local/etc/php/conf.d/zz-daou.ini

WORKDIR /var/www/html

# --- Dépendances Composer (sans dev, sans scripts : l'application n'est pas encore copiée).
FROM base AS vendor

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts --prefer-dist --optimize-autoloader

# --- Assets Vite : le thème Filament importe vendor/filament, d'où la copie de vendor.
FROM node:22-alpine AS frontend

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY . .
COPY --from=vendor /var/www/html/vendor ./vendor
RUN npm run build

# --- Image finale.
FROM base

COPY --from=vendor /var/www/html/vendor ./vendor
COPY . .
COPY --from=frontend /app/public/build ./public/build
COPY docker/supervisord.conf /etc/supervisor/daou.conf
COPY docker/start.sh /usr/local/bin/daou-start

RUN chmod +x /usr/local/bin/daou-start \
    && mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && php artisan package:discover --ansi \
    && php artisan filament:assets \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=60s --retries=3 CMD curl -fsS http://localhost/up || exit 1

CMD ["daou-start"]
