#!/usr/bin/env sh
set -eu

cd /app

if [ -f composer.json ] && [ ! -d vendor ]; then
  composer install --no-interaction --prefer-dist
fi

if [ -d runtime ]; then
  chmod -R ug+rwX runtime || true
fi

if [ -d web/assets ]; then
  chmod -R ug+rwX web/assets || true
fi

exec "$@"

