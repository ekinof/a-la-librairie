# Executables
DOCKER_COMP = docker compose
# The CI has no TTY: docker compose exec needs -T there. GitHub Actions sets CI=true.
PHP_CONT    = $(DOCKER_COMP) exec $(if $(CI),-T) php
PHP         = $(PHP_CONT) php
COMPOSER    = $(PHP_CONT) composer
SYMFONY     = $(PHP) bin/console
PHPSTAN     = $(PHP_CONT) vendor/bin/phpstan
PHPCS       = $(PHP_CONT) vendor/bin/phpcs
PHPCBF      = $(PHP_CONT) vendor/bin/phpcbf
PHPMD       = $(PHP_CONT) vendor/bin/phpmd
RECTOR      = $(PHP_CONT) vendor/bin/rector
ARKITECT    = $(PHP_CONT) vendor/bin/phparkitect
PARATEST    = $(PHP_CONT) vendor/bin/paratest
YARN        = $(DOCKER_COMP) exec $(if $(CI),-T) node corepack yarn

# The number of ParaTest processes. Each process uses its own database: app_test1, app_test2...
PROCESSES  ?= 4

.DEFAULT_GOAL = help
.PHONY        : help up down xdebug.on xdebug.off composer sf test.db test test.coverage test.js \
                style.phpstan style.phpcs style.phpcs-fix style.phpmd \
                style.rector style.rector-fix style.arkitect style.js style.check style.fix

help: ## Show this help
	@grep -E '(^[a-zA-Z0-9\./_-]+:.*?##.*$$)|(^##)' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}{printf "\033[32m%-20s\033[0m %s\n", $$1, $$2}' | sed -e 's/\[32m##/[33m/'

## Docker
up: ## Start the containers
	@$(DOCKER_COMP) up --wait

down: ## Stop the containers
	@$(DOCKER_COMP) down --remove-orphans

xdebug.on: ## Restart the php container with Xdebug enabled (step debugging and development helpers)
	@XDEBUG_MODE=develop,debug $(DOCKER_COMP) up --detach --wait php

xdebug.off: ## Restart the php container with Xdebug disabled
	@XDEBUG_MODE=off $(DOCKER_COMP) up --detach --wait php

## Composer and Symfony
composer: ## Run a composer command, e.g. make composer c='req symfony/orm-pack'
	@$(eval c ?=)
	@$(COMPOSER) $(c)

sf: ## Run a Symfony console command, e.g. make sf c=about
	@$(eval c ?=)
	@$(SYMFONY) $(c)

## Tests
test.db: ## Create and migrate the test databases: app_test for bin/phpunit, app_test1 to app_testN for ParaTest
	@$(PHP_CONT) sh -c 'for token in "" $$(seq 1 $(PROCESSES)); do \
		TEST_TOKEN=$$token php bin/console --env=test doctrine:database:create --if-not-exists --quiet \
		&& TEST_TOKEN=$$token php bin/console --env=test doctrine:migrations:migrate --no-interaction --quiet \
		|| exit 1; \
	done'

test: ## Run the tests in parallel with ParaTest, e.g. make test c='--filter=Book'
	@$(eval c ?=)
	@$(PARATEST) --processes=$(PROCESSES) $(c)

test.coverage: ## Generate the code coverage report in var/coverage/
	@$(DOCKER_COMP) exec $(if $(CI),-T) -e XDEBUG_MODE=coverage php vendor/bin/paratest --processes=$(PROCESSES) --coverage-html=var/coverage

test.js: ## Run the front-end tests with Vitest
	@$(YARN) test

## Code quality
style.phpstan: ## Run PHPStan (level 8)
	@$(PHPSTAN) analyse --memory-limit=512M

style.phpcs: ## Check the code style with PHP_CodeSniffer
	@$(PHPCS)

style.phpcs-fix: ## Fix the code style with PHP Code Beautifier
	@$(PHPCBF)

style.phpmd: ## Run PHP Mess Detector
	@$(PHPMD) analyze --cache

style.rector: ## Preview the Rector changes (dry run)
	@$(RECTOR) process --dry-run

style.rector-fix: ## Apply the Rector changes
	@$(RECTOR) process

style.arkitect: ## Check the architecture rules with PHPArkitect
	@$(ARKITECT) check

style.js: ## Check the TypeScript types of the front end
	@$(YARN) type-check

style.check: style.phpstan style.phpcs style.phpmd style.rector style.arkitect ## Run all the checks

style.fix: style.phpcs-fix style.rector-fix ## Fix the code style and apply Rector
