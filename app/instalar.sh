#!/bin/bash
set -e

# Instal·lació de l'aplicació CEFIRE Horaris dins del contenidor "workspace"
# de Laradock (PHP 8.4, MySQL 8.4, Node/Vite).

echo "=== Instal·lant dependències de Composer ==="
composer install --no-interaction --prefer-dist

echo "=== Preparant el fitxer .env ==="
if [ ! -f .env ]; then
    cp .env.example .env
fi

echo "=== Generant clau de l'aplicació ==="
php artisan key:generate --force

echo "=== Esperant connexió amb MySQL ==="
until php -r "new PDO('mysql:host=' . env('DB_HOST') . ';port=' . env('DB_PORT') . ';dbname=' . env('DB_DATABASE'), env('DB_USERNAME'), env('DB_PASSWORD'));" 2>/dev/null; do
    echo "Esperant que MySQL estiga llest..."
    sleep 2
done

echo "=== Executant migracions i seeds ==="
php artisan migrate:fresh --force
php artisan db:seed --force

echo "=== Enllaç d'emmagatzematge ==="
php artisan storage:link || true

echo "=== Netejant i optimitzant caches ==="
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo "=== Compilant assets frontend amb Vite ==="
if [ -f package-lock.json ]; then
    npm ci
else
    npm install
fi
npm run build

echo "=== Instal·lació completada amb èxit! ==="
