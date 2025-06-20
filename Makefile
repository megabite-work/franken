ifneq ("$(wildcard .env.local)", "")
    ENV_FILE := .env.local
else
    ENV_FILE := .env
endif

export ENV_FILE

include $(ENV_FILE)

DC = docker compose --env-file $(ENV_FILE)
APP = $(DC) exec -u www-data app
DB = $(DC) exec -it db
CI = composer install --prefer-dist --no-progress --no-scripts --no-interaction
CIP = composer install --no-progress --no-scripts --no-interaction --no-dev --optimize-autoloader

##################
# Docker compose
##################

dc_build:
	@$(DC) build

dc_start:
	@$(DC) start

dc_stop:
	@$(DC) stop

dc_restart:
	@$(DC) restart

dc_up:
	@$(DC) up --build -d --remove-orphans

dc_ps:
	@$(DC) ps

dc_logs:
	@$(DC) logs -f

dc_down:
	@$(DC) down -v --rmi=local --remove-orphans

##################
# App
##################

app_bash:
	@$(APP) bash

db_bash:
	@$(DB) bash

psql:
	@$(DB) psql -U $(DB_USER) -d $(DB_NAME)

ci:
	@$(APP) $(CI)

cip:
	@$(APP) $(CIP)

composer: ## Run composer, pass the parameter "c=" to run a given command, example: make composer c='req symfony/orm-pack'
	@$(eval c ?=)
	@$(APP) composer $(c)

npm-install:
	@echo "====================="
	@echo "NPM install"
	@echo "====================="
	@$(APP) npm install

npm-build:
	@echo "====================="
	@echo "NPM build"
	@echo "====================="
	@$(APP) npm run build

app_refresh:
	@$(APP) $(CIP)
	@$(APP) php bin/console d:m:m -n
	@$(APP) php bin/console c:c

load-myid-locations:
	@echo "====================="
	@echo "Load myid locations"
	@echo "====================="
	@$(APP) php ./bin/console app:myid-location:import --file=data/myid_locations.csv

load-fixtures:
	@echo "====================="
	@echo "Load fixtures"
	@echo "WAIT 20 seconds for the database to be ready"
	@echo "====================="
	# @sleep 20
	@$(APP) php ./bin/console d:d:d --force
	@$(APP) php ./bin/console d:d:c
	@$(APP) php ./bin/console d:m:m -n
	@$(APP) php ./bin/console d:f:l -n
	@$(APP) php ./bin/console app:myid-location:import --file=data/myid_locations.csv

###
deploy:
	@echo "Pull the latest image"
	docker compose pull
	@echo "Up the container"
	docker compose up --force-recreate --build -d
	@echo "Delete old image"
	docker image prune -f
	@echo "Migrate database"
	@$(APP) php ./bin/console d:m:m -n
	@echo "Done"

.PHONY: deploy
