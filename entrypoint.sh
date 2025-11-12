#!/bin/sh

set -e

# Generate app key if missing
if [ ! -f storage/oauth-private.key ]; then
  echo "Running Laravel setup..."
  php artisan key:generate --force
  #php artisan config:cache
  #php artisan route:cache
  #php artisan view:cache
fi
php -S 0.0.0.0:80 -t public

#exec php-fpm
