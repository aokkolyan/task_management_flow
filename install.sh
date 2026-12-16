#!/usr/bin/env bash
# Creates a fresh Laravel app and copies the TaskFlow files into it.
# Usage: ./install.sh [project-name]
set -e
NAME=${1:-taskflow}
HERE="$(cd "$(dirname "$0")" && pwd)"

composer create-project laravel/laravel "$NAME"
for d in app bootstrap database resources routes; do cp -R "$HERE/$d" "$NAME"/; done
cd "$NAME"
composer require mpdf/mpdf
php artisan storage:link

echo
echo "Done. Next:"
echo "  1. Edit .env (database, APP_URL, mail settings)"
echo "  2. php artisan migrate --seed"
echo "  3. php artisan serve   ->  http://127.0.0.1:8000"
