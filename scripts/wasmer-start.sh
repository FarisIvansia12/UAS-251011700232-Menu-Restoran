#!/usr/bin/env bash

set -euo pipefail

php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction
rm -rf public/storage
mkdir -p public/storage
php scripts/prepare-storage.php
exec php -S 0.0.0.0:8080 -t public
