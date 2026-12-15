#!/usr/bin/env bash

set -euo pipefail

php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction
rm -rf public/storage
mkdir -p public/storage
if [ -d storage/app/public ]; then
    cp -a storage/app/public/. public/storage/
fi
exec php -S 0.0.0.0:8080 -t public
