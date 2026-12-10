#!/bin/sh
# Startskript für den app-Container: richtet beim ersten Start alles ein
set -e

# PHP-Pakete installieren (landen im Docker-Volume "vendor")
composer install --no-interaction --no-progress

# .env anlegen, falls noch keine da ist
if [ ! -f .env ]; then
    cp .env.example .env
    echo ".env aus .env.example erstellt"
fi

# App-Schlüssel erzeugen, falls noch keiner gesetzt ist
if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force
fi

# Link public/storage -> storage/app/public (relativ, damit er im Container funktioniert)
if [ ! -e public/storage ]; then
    ln -s ../storage/app/public public/storage
fi

# Auf die Datenbank warten, dann Tabellen anlegen und Beispieldaten einspielen
versuche=0
until php artisan migrate --force; do
    versuche=$((versuche + 1))
    if [ "$versuche" -ge 20 ]; then
        echo "Datenbank nicht erreichbar, Abbruch."
        exit 1
    fi
    echo "Warte auf Datenbank ..."
    sleep 3
done
php artisan db:seed --force

# PHP-Server starten
cd public
exec php -S 0.0.0.0:8000 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
