#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

echo "Configuring Apache on port ${PORT}..."

sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

echo "Running Laravel migrations..."
php artisan migrate --force

echo "Optimizing Laravel..."
php artisan optimize

echo "Starting Apache..."
exec apache2-foreground