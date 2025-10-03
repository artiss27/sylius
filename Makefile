SHELL := /bin/bash

up:
	@docker compose up -d --build

down:
	@docker compose down --remove-orphans

restart: down up

logs:
	@docker compose logs -f --tail=100

bash:
	@docker compose exec php bash

composer:
	@docker compose exec php composer $$CMD

console:
	@docker compose exec php php bin/console $$CMD

init-sylius:
	@docker compose exec -T -e SYLIUS_STANDARD_VERSION=$${SYLIUS_STANDARD_VERSION} php bash -lc 'bash -s' < scripts/init-sylius.sh

assets-watch:
	docker compose run --rm -T --entrypoint sh node -lc 'corepack enable && yarn install --network-timeout 600000 && yarn watch'

assets-build:
	docker compose run --rm -T --entrypoint sh node -lc 'corepack enable && yarn install --network-timeout 600000 && yarn build'

assets-build-prod:
	docker compose run --rm -T --entrypoint sh node -lc 'corepack enable && yarn install --network-timeout 600000 && yarn run build:prod'

# Очистка кеша с увеличенным лимитом памяти
cc-bigmem:
	@docker compose exec php php -d memory_limit=1G bin/console cache:clear

# Генерация миграции Doctrine
migration-diff:
	@docker compose exec php php bin/console doctrine:migrations:diff

# Применение миграций Doctrine
migrate:
	@docker compose exec php php bin/console doctrine:migrations:migrate -n

# Проверка статуса миграций Doctrine
migration-status:
	@docker compose exec php php bin/console doctrine:migrations:status

# Проверка зарегистрированных сервисов Symfony
services:
	@docker compose exec php php bin/console debug:container

# Просмотр логов PHP
php-logs:
	@docker compose logs -f --tail=100 php

# Универсальная команда для composer с передачей параметров
composer-cmd:
	@docker compose exec php composer $(CMD)

# Универсальная команда для bin/console с передачей параметров
console-cmd:
	@docker compose exec php php bin/console $(CMD)

fix-perms:
	@docker compose exec php bash -lc "chown -R app:app var public/media"

reset-db:
	@docker compose exec php bash -lc "php bin/console doctrine:database:drop --if-exists --force && php bin/console doctrine:database:create && php bin/console doctrine:migrations:migrate -n"

composer-install:
	docker compose exec php bash -lc 'composer install --no-interaction --prefer-dist --optimize-autoloader'
	docker compose exec php bash -lc 'php bin/console cache:clear || true'

composer-update:
	docker compose exec php bash -lc 'composer update --no-interaction --prefer-dist --optimize-autoloader'
	docker compose exec php bash -lc 'php bin/console cache:clear || true'

search-ensure-index:
	docker compose exec php php bin/console app:search:ensure-index

search-reindex:
	docker compose exec php php bin/console app:search:reindex FASHION_WEB #FASHION_WEB - канал