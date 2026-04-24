#!/usr/bin/env bash
set -euo pipefail

echo "=== Generation cles JWT ==="
JWT_PASSPHRASE="${JWT_PASSPHRASE:-changeme}"
mkdir -p config/jwt
openssl genrsa -out config/jwt/private.pem -aes256 -passout "pass:${JWT_PASSPHRASE}" 4096 2>/dev/null
openssl rsa -pubout -in config/jwt/private.pem -out config/jwt/public.pem -passin "pass:${JWT_PASSPHRASE}" 2>/dev/null
echo "Cles JWT generees."

echo "=== Migration base de donnees ==="
php bin/console doctrine:database:create --if-not-exists --no-interaction
php bin/console doctrine:migrations:diff --allow-empty-diff --no-interaction || true
php bin/console doctrine:migrations:migrate --no-interaction

echo "=== Fixtures ==="
php bin/console doctrine:fixtures:load --no-interaction

echo "=== Cache ==="
php bin/console cache:clear --env=dev

echo "=== Setup termine ==="
echo "Acces : http://localhost:8000/api"
