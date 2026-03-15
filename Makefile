.PHONY: up down build shell bash artisan migrate seed test install dev npm-install npm-build npm-dev

up:
	docker-compose up -d

down:
	docker-compose down

build:
	docker-compose build

shell: bash

bash:
	docker-compose exec app bash

artisan:
	docker-compose exec app php artisan $(CMD)

migrate:
	docker-compose exec app php artisan migrate

seed:
	docker-compose exec app php artisan db:seed

test:
	docker-compose exec app php artisan test

install:
	docker-compose exec app composer install

npm-install:
	docker-compose exec npm npm install

npm-build:
	docker-compose exec npm npm run build

npm-dev:
	docker-compose exec npm npm run dev
