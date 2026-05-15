# UzTruck-Master — Docker / Sail shortcuts
SAIL := ./vendor/bin/sail
export WWWUSER ?= $(shell id -u)
export WWWGROUP ?= $(shell id -g)

.DEFAULT_GOAL := help

.PHONY: help init up down restart build assets migrate seed fresh shell logs install composer

help: ## Show available targets
	@grep -E '^[a-zA-Z0-9_-]+:.*?##' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-14s\033[0m %s\n", $$1, $$2}'

init: ## Full launch: up, key, migrate --seed, npm build (runs scripts/init.sh)
	@bash scripts/init.sh

install: composer npm ## Install PHP and Node dependencies via Sail

composer: ## composer install inside Sail (or bootstrap image if Sail missing)
	@mkdir -p .composer-cache
	@if [ ! -x $(SAIL) ]; then \
		docker run --rm -u "$(WWWUSER):$(WWWGROUP)" -v "$$(pwd)":/var/www/html -w /var/www/html \
			-e COMPOSER_HOME=/var/www/html/.composer-cache \
			-e COMPOSER_CACHE_DIR=/var/www/html/.composer-cache \
			-e COMPOSER_PROCESS_TIMEOUT=600 \
			laravelsail/php84-composer:latest composer install --no-interaction --prefer-dist; \
	else \
		$(SAIL) composer install --no-interaction --prefer-dist; \
	fi

npm: ## npm install inside container
	@if [ -f package-lock.json ]; then \
		$(SAIL) npm ci --no-audit --no-fund; \
	else \
		$(SAIL) npm install --no-audit --no-fund; \
	fi

up: ## ./vendor/bin/sail up -d
	$(SAIL) up -d

down: ## Stop containers
	$(SAIL) down

restart: down up ## Restart containers

build: assets ## Alias for production asset build

assets: ## npm run build inside container
	$(SAIL) npm run build

migrate: ## Run migrations
	$(SAIL) artisan migrate --force

seed: ## Run database seeders
	$(SAIL) artisan db:seed --force

fresh: ## Fresh migrate + seed
	$(SAIL) artisan migrate:fresh --seed --force

key: ## Generate APP_KEY
	$(SAIL) artisan key:generate --force

optimize: ## Cache config, routes, views (production)
	$(SAIL) artisan config:cache
	$(SAIL) artisan route:cache
	$(SAIL) artisan view:cache

prod-up: ## Production compose overlay
	docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d --build

shell: ## Shell into app container
	$(SAIL) shell

logs: ## Tail app logs
	$(SAIL) logs -f laravel.test
