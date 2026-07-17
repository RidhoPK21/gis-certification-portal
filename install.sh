#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

php tools/preflight.php

if [[ ! -f .env ]]; then
  cp .env.example .env
  echo "File .env dibuat dari .env.example. Isi kredensial database sebelum melanjutkan."
  exit 0
fi

php artisan key:generate --force
php artisan gis:install --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Instalasi selesai. Arahkan document root web server ke folder public/."
