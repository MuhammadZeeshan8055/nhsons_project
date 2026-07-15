#!/bin/bash
# Do not use set -e — DB wait failures must not stop Apache startup

cd /app

# Ensure .env exists (do not overwrite host .env — Docker Compose env vars override it)
if [ ! -f .env ]; then
  if [ -f .env.docker ]; then
    cp .env.docker .env
  elif [ -f ".env .example" ]; then
    cp ".env .example" .env
  fi
fi

# Defaults. Use ${VAR-default} (not :-) so empty password stays empty for XAMPP root
export DB_HOST="${DB_HOST-host.docker.internal}"
export DB_PORT="${DB_PORT-3306}"
export DB_DATABASE="${DB_DATABASE-nhsons}"
export DB_USERNAME="${DB_USERNAME-root}"
export DB_PASSWORD="${DB_PASSWORD-}"
export APP_URL="${APP_URL-http://localhost:8000}"

# Install PHP dependencies if vendor is missing (first start with named volume)
if [ ! -f vendor/autoload.php ]; then
  echo "Installing Composer packages..."
  composer install --no-interaction --prefer-dist --optimize-autoloader || true
fi

# APP_KEY
if [ -f .env ] && ! grep -q "^APP_KEY=base64:" .env 2>/dev/null; then
  php artisan key:generate --force || true
fi

chown -R application:application storage bootstrap/cache 2>/dev/null || true
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# Short wait only (do not block Apache for minutes)
echo "Checking MySQL at ${DB_HOST}:${DB_PORT}..."
for i in 1 2 3 4 5; do
  if php -r "try { new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD') === false ? '' : getenv('DB_PASSWORD')); exit(0); } catch (Exception \$e) { fwrite(STDERR, \$e->getMessage()); exit(1); }"; then
    echo "MySQL is ready."
    break
  fi
  if [ "$i" -eq 5 ]; then
    echo "WARNING: MySQL not ready yet — Apache will still start."
  else
    sleep 1
  fi
done

if [ "${RUN_MIGRATIONS}" = "true" ]; then
  echo "Running migrations & seeders..."
  php artisan migrate --force || true
  php artisan db:seed --force || true
fi

php artisan config:clear || true
php artisan cache:clear || true

echo "Laravel entrypoint finished."
