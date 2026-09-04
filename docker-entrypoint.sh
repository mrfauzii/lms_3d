#!/bin/bash
set -e

# Ensure storage directory structure
mkdir -p /var/www/html/storage/app/public/ar_assets/models
mkdir -p /var/www/html/storage/app/public/ar_assets/markers
mkdir -p /var/www/html/storage/app/public/ar_assets/patterns

# Create public storage symlink if not already linked
php artisan storage:link || true

# Run database migrations safely
php artisan migrate --force || true

# Run bulk 3D GLB Draco compression on existing models
php artisan ar:compress-glb || true

# Start apache
exec "$@"
