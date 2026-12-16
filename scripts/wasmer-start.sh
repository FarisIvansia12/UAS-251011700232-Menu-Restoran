#!/usr/bin/env bash

set -euo pipefail

mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/testing \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction
rm -rf public/storage
mkdir -p public/storage
php scripts/prepare-storage.php
exec php -S 0.0.0.0:8080 -t public
