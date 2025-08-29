PHP := docker compose exec coinrates php
CONSOLE := $(PHP) bin/console

up:
	docker compose up -d --build
down:
	docker compose down

logs:
	docker compose logs -f

init:
	@echo "init project..."
	$(CONSOLE) doctrine:database:drop --force
	$(CONSOLE) doctrine:database:create --if-not-exists || true
	$(CONSOLE) doctrine:migrations:migrate --no-interaction --allow-no-migration
	$(CONSOLE) messenger:setup-transports
	$(CONSOLE) doctrine:fixtures:load --no-interaction

reset:
	$(MAKE) init

scheduler-run:
	$(CONSOLE) messenger:consume scheduler_default -vv

debug-scheduler:
	$(CONSOLE) debug:scheduler

fetch-now:
	$(CONSOLE) app:rates:fetch binance