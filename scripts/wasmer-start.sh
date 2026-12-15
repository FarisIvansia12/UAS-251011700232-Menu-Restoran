#!/usr/bin/env bash

set -euo pipefail

php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction
php artisan storage:link --force
exec php -S 0.0.0.0:8080 -t public public/index.php
