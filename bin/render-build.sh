#!/usr/bin/env bash
# exit on error
set -o errexit

composer install --optimize-autoloader --no-dev
php artisan key:generate --force
npm install
npm run build
php artisan migrate --force
php artisan storage:link
