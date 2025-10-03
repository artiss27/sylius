# General:

1. `docker compose up -d --build`
1. `make init-sylius`
1. `make assets-dev` # или assets-build для прод-сборки


магазин: http://localhost:8080

админка: http://localhost:8080/admin

почта (перехват): http://localhost:8025

# Creater Admin:
`docker compose exec php php bin/console sylius:admin:create`

# установка пакетов:
`docker compose exec php bash -lc 'composer require meilisearch/meilisearch-php:^1.6'`


# пересборка контейнера php без кеша:
`docker compose build --no-cache php`
`docker compose up -d php`

# запрос в бд:
`docker compose exec php php bin/console dbal:run-sql "SELECT code, name, hostname FROM sylius_channel;"`

# search:
проверить содержимок индекса поиска:
`curl -s \
  -H "Authorization: Bearer dev_master_key" \
  "http://localhost:7700/indexes/products/documents?limit=5" | jq .`

првоерка контролера поиска:

простой запрос:
`curl -s 'http://localhost:8080/api/search?q=shirt&limit=3'`

с фильтрами по каналу и наличию:
`curl -s 'http://localhost:8080/api/search?q=shirt&filters=channel%20=%20"FASHION_WEB"%20AND%20in_stock%20=%20true&limit=3'`

сортировка по цене:
`curl -s 'http://localhost:8080/api/search?q=&filters=channel%20=%20"FASHION_WEB"&sort=price:asc&limit=3'`


# Import:
положи CSV
`mkdir -p app/var/import`
скопируй taxons.csv в app/var/import/taxons.csv

dry-run (валидируем CSV без записи)
`docker compose exec php php bin/console app:import:taxons var/import/taxons.csv --dry-run`

реальный импорт
`docker compose exec php php bin/console app:import:taxons var/import/taxons.csv`

# migrations:

сгенерить миграцию
`docker compose exec php php bin/console doctrine:migrations:diff`

применить
`docker compose exec php php bin/console doctrine:migrations:migrate -n`

проверим:
`docker compose exec php php bin/console doctrine:schema:validate`

# Clearing cache (use the Makefile)

To avoid mismatched environments and to ensure the cache is cleared inside the project containers, please always use the Makefile target instead of calling `php bin/console cache:clear` directly:

- From the repository root run:

    make cc-bigmem

This will run the cache clear with an increased PHP memory limit in the project's PHP container.

You can also run the helper script:

    ./scripts/clear-cache.sh
