#!/bin/sh
# Démarrage du conteneur de staging.
set -e

# La plateforme impose le port d'écoute avec la variable PORT.
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Sans APP_KEY fournie par la plateforme, une clé temporaire est créée à chaque démarrage.
if [ -z "$APP_KEY" ]; then
    APP_KEY="$(php artisan key:generate --show --no-ansi)"
    export APP_KEY
fi

# La base SQLite du staging est recréée à chaque déploiement.
touch database/database.sqlite
php artisan migrate --force
php artisan config:cache
chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground
