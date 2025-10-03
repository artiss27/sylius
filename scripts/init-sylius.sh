#!/usr/bin/env bash
set -euo pipefail

SYLIUS_VERSION="${SYLIUS_STANDARD_VERSION:-^2.1}"
APP_DIR="/app"

if [ -f "$APP_DIR/composer.json" ]; then
  echo "[init] Sylius already present, skipping create-project"
else
  echo "[init] Creating Sylius Standard ($SYLIUS_VERSION) in $APP_DIR"
  composer create-project sylius/sylius-standard:"$SYLIUS_VERSION" "$APP_DIR" --no-interaction
fi

# Ensure local env points to docker services
if [ ! -f "$APP_DIR/.env.local" ]; then
  cat > "$APP_DIR/.env.local" <<'EOF'
###> symfony/framework-bundle ###
APP_ENV=dev
APP_SECRET=dev_secret_change_me
###< symfony/framework-bundle ###

###> doctrine/doctrine-bundle ###
DATABASE_URL="postgresql://sylius:sylius@db:5432/sylius?serverVersion=17&charset=utf8"
###< doctrine/doctrine-bundle ###

###> redis ###
REDIS_URL="redis://redis:6379"
###< redis ###

###> mailer ###
MAILER_DSN="smtp://mailpit:1025"
###< mailer ###

###> meilisearch ###
MEILISEARCH_HOST=http://meili:7700
MEILISEARCH_KEY=dev_master_key
###< meilisearch ###
EOF
fi

cd "$APP_DIR"

# Install PHP deps first (faster feedback)
composer install --no-interaction

# Build frontend assets (uses Node 22 service via Makefile normally)
# Here we keep it optional to avoid pulling Node into PHP image.

# Run Sylius installer non-interactively with sensible defaults
# If the installer complains, it usually means DB is not ready yet.
php -d detect_unicode=0 bin/console sylius:install -n || true

# Generate JWT keys if API enabled (Sylius >= 2 ships modern API Platform)
if [ -f config/packages/lexik_jwt_authentication.yaml ]; then
  mkdir -p var/jwt
  if [ ! -f var/jwt/private.pem ]; then
    openssl genrsa -out var/jwt/private.pem -aes256 -passout pass:dev_jwt 4096
    openssl rsa -pubout -in var/jwt/private.pem -out var/jwt/public.pem -passin pass:dev_jwt
  fi
fi

# File permissions for dev
mkdir -p public/media var
chmod -R g+rwX public/media var || true

echo "[init] Done. Open http://localhost:${APP_PORT:-8080}"