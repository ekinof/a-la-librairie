# Executables
DOCKER_COMP = docker compose
PHP_CONT    = $(DOCKER_COMP) exec php
PHP         = $(PHP_CONT) php
COMPOSER    = $(PHP_CONT) composer
SYMFONY     = $(PHP) bin/console
PHPSTAN     = $(PHP_CONT) vendor/bin/phpstan
PHPCS       = $(PHP_CONT) vendor/bin/phpcs
PHPCBF      = $(PHP_CONT) vendor/bin/phpcbf
PHPMD       = $(PHP_CONT) vendor/bin/phpmd
RECTOR      = $(PHP_CONT) vendor/bin/rector
ARKITECT    = $(PHP_CONT) vendor/bin/phparkitect

.DEFAULT_GOAL = help
.PHONY        : help up down composer sf \
                style.phpstan style.phpcs style.phpcs-fix style.phpmd \
                style.rector style.rector-fix style.arkitect style.check style.fix

help: ## Show this help
	@grep -E '(^[a-zA-Z0-9\./_-]+:.*?##.*$$)|(^##)' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}{printf "\033[32m%-20s\033[0m %s\n", $$1, $$2}' | sed -e 's/\[32m##/[33m/'

## Docker
up: ## Start the containers
	@$(DOCKER_COMP) up --wait

down: ## Stop the containers
	@$(DOCKER_COMP) down --remove-orphans

## Composer and Symfony
composer: ## Run a composer command, e.g. make composer c='req symfony/orm-pack'
	@$(eval c ?=)
	@$(COMPOSER) $(c)

sf: ## Run a Symfony console command, e.g. make sf c=about
	@$(eval c ?=)
	@$(SYMFONY) $(c)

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

style.check: style.phpstan style.phpcs style.phpmd style.rector style.arkitect ## Run all the checks

style.fix: style.phpcs-fix style.rector-fix ## Fix the code style and apply Rector
