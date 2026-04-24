.PHONY: up down install migrate fixtures jwt test

up:
	docker compose up -d

down:
	docker compose down

install:
	composer install

migrate:
	php bin/console doctrine:migrations:diff --allow-empty-diff
	php bin/console doctrine:migrations:migrate --no-interaction

fixtures:
	php bin/console doctrine:fixtures:load --no-interaction

jwt:
	mkdir -p config/jwt
	openssl genrsa -out config/jwt/private.pem -aes256 -passout pass:$$JWT_PASSPHRASE 4096
	openssl rsa -pubout -in config/jwt/private.pem -out config/jwt/public.pem -passin pass:$$JWT_PASSPHRASE

test:
	php bin/phpunit

cc:
	php bin/console cache:clear

setup: up install migrate fixtures jwt cc
	@echo "=== Backend prêt sur http://localhost:8000 ==="
