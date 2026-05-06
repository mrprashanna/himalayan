#!/bin/bash
set -e

echo "Running migrations..."
php artisan migrate --force

echo "Seeding database..."
php artisan db:seed --force

echo "Creating storage link..."
php artisan storage:link --force

echo "Caching config..."
php artisan optimize

echo "Starting application..."
exec /start-container.sh
