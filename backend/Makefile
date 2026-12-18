BACKEND_EXEC ?= docker compose exec -T app
SHELL := /bin/bash
.PHONY: setup up down test logs network
network:
	@docker network inspect mtuci-api >/dev/null 2>&1 || docker network create mtuci-api
	@docker volume inspect mtuci_db >/dev/null 2>&1 || docker volume create mtuci_db

setup: network
	@test -f .env || (umask 077; printf 'APP_KEY=base64:%s\nDB_PASSWORD=%s\n' "$$(openssl rand -base64 32)" "$$(openssl rand -hex 18)" > .env)
	mkdir -p laravel/{bootstrap/cache,config,database/factories,storage/{logs,app/private,framework/{cache/data,views,sessions}}}
	touch laravel/.env
	docker compose build app
	docker compose run --rm --no-deps app composer install --prefer-dist --no-interaction
	docker compose up -d
	docker compose exec -T app php artisan vendor:publish --tag=laravel-assets --force
	docker compose exec -T app php artisan migrate --force
	docker compose exec -T app php artisan db:seed --force
	docker compose exec -T app php admin-setup.php
up: network
	docker compose up -d
down:
	docker compose down
test:
	$(BACKEND_EXEC) vendor/bin/pest
	$(BACKEND_EXEC) vendor/bin/pint --test app tests database
logs:
	docker compose logs -f app
