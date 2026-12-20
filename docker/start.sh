#!/bin/sh
# Démarrage du conteneur : prépare le volume storage, migre, met en cache puis lance supervisord.
set -eu

cd /var/www/html

# Le volume persistant monté sur storage est vide au premier déploiement.
mkdir -p storage/app/public storage/app/private storage/framework/cache/data \
    storage/framework/sessions storage/framework/views storage/logs

php artisan storage:link --force

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

# Seeders idempotents (firstOrCreate) : catégories, paramètres et compte admin, jamais écrasés.
if [ "${RUN_SEEDERS:-true}" = "true" ]; then
    php artisan db:seed --force
fi

# Caches applicatifs (catalogue, sitemap, paramètres) recalculés avec le code et l'APP_URL du déploiement.
php artisan cache:clear

php artisan optimize

chown -R www-data:www-data storage bootstrap/cache

exec /usr/bin/supervisord -c /etc/supervisor/daou.conf
