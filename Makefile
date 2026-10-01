# Everything runs in Docker; never use the host php/composer.
.DEFAULT_GOAL := help
.PHONY: help up down build shell logs install migrate fresh seed test lint npm-dev npm-build ssr artisan filament-user \
	prod-build prod-up prod-down prod-logs prod-shell prod-artisan prod-migrate prod-user deploy rollback

DC   := docker compose
EXEC := $(DC) exec app
NODE := $(DC) run --rm --no-deps vite

## ---- Local development ----

help: ## Show this help
	@grep -hE '^[a-zA-Z_-]+:.*?## ' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-16s\033[0m %s\n", $$1, $$2}'

up: ## Start the dev stack
	$(DC) up -d

down: ## Stop the dev stack
	$(DC) down

build: ## Build the dev image
	$(DC) build

shell: ## Open a shell in the app container
	$(EXEC) bash

logs: ## Follow logs (all services)
	$(DC) logs -f --tail=100

install: ## composer + npm install, .env, app key, storage link
	$(EXEC) composer install
	$(EXEC) sh -c '[ -f .env ] || cp .env.example .env'
	$(EXEC) sh -c 'grep -q "^APP_KEY=base64" .env || php artisan key:generate'
	$(EXEC) php artisan storage:link --force
	$(NODE) npm install
	$(DC) restart vite queue

migrate: ## Run migrations
	$(EXEC) php artisan migrate

fresh: ## Drop everything, migrate and seed
	$(EXEC) php artisan migrate:fresh --seed

seed: ## Run seeders
	$(EXEC) php artisan db:seed

test: ## Run the test suite
	$(EXEC) php artisan test

lint: ## Fix code style with Pint
	$(EXEC) vendor/bin/pint

npm-dev: ## Run the Vite dev server in the foreground
	$(DC) up vite

npm-build: ## Build client + SSR bundles
	$(NODE) npm run build

ssr: npm-build ## Build and start the SSR server (then set INERTIA_SSR_ENABLED=true in .env)
	$(DC) --profile ssr up -d ssr

artisan: ## Run an artisan command: make artisan ARG="route:list"
	$(EXEC) php artisan $(ARG)

filament-user: ## Create a Filament admin user
	$(EXEC) php artisan make:filament-user

## ---- Deploy ----
# Override for a dry run, e.g. make prod-up PROD_ENV=/tmp/prod.env PROD_PROJECT=portfolio-prodtest
PROD_ENV     ?= .env.production
PROD_PROJECT ?= portfolio-prod
PROD      := PROD_ENV=$(PROD_ENV) docker compose -p $(PROD_PROJECT) -f docker-compose.prod.yml --env-file $(PROD_ENV)
PROD_EXEC := $(PROD) exec app

prod-build: ## [prod] Build the app and SSR images
	$(PROD) build

prod-up: ## [prod] Start the production stack (waits until healthy)
	$(PROD) up -d --wait --remove-orphans

prod-down: ## [prod] Stop the production stack (volumes are kept)
	$(PROD) down

prod-logs: ## [prod] Follow production logs
	$(PROD) logs -f --tail=100

prod-shell: ## [prod] Open a shell in the production app container
	$(PROD_EXEC) bash

prod-artisan: ## [prod] Run an artisan command: make prod-artisan ARG="about"
	$(PROD_EXEC) php artisan $(ARG)

prod-migrate: ## [prod] Run migrations
	$(PROD_EXEC) php artisan migrate --force

prod-user: ## [prod] Create a Filament admin user
	$(PROD_EXEC) php artisan make:filament-user

deploy: ## [prod] Pull, build, restart, migrate, re-cache
	git pull --ff-only
	$(PROD) build
	$(PROD) up -d --wait --remove-orphans
	$(PROD_EXEC) php artisan migrate --force
	$(PROD_EXEC) php artisan optimize
	$(PROD_EXEC) php artisan queue:restart
	$(PROD) ps

rollback: ## [prod] Print the rollback procedure (does not run anything)
	@echo "Rollback (manual on purpose):"
	@echo "  1. git log --oneline / git tag      # find the last good commit or tag"
	@echo "  2. git checkout <tag-or-commit>      # detached HEAD is fine"
	@echo "  3. make prod-build prod-up"
	@echo "     (not 'make deploy': it runs git pull, which fails on a detached HEAD)"
	@echo "  4. Database: only if the bad release ran a reversible migration,"
	@echo "     make prod-artisan ARG=\"migrate:rollback --step=1 --force\" BEFORE step 2."
	@echo "     Otherwise restore from backup (see README). Back up first: README > Backups."
	@echo "  5. Back to normal: git checkout main && make deploy"
