
set -e


if [ ! -f "/app/artisan" ]; then
  echo ">> Creating base Laravel project in /tmp..."
  rm -rf /tmp/laravel
  composer create-project laravel/laravel /tmp/laravel
  cp -a /tmp/laravel/. /app/
fi


composer install --no-interaction --prefer-dist || true


cp -a /overlay/. /app/ || true

# Permisos
chmod -R 777 /app/storage /app/bootstrap/cache || true

# .env
if [ ! -f "/app/.env" ]; then
  cp /app/.env.example /app/.env
fi


/usr/local/bin/php -r "file_put_contents('.env', preg_replace('/^APP_URL=.*/m','APP_URL='.getenv('APP_URL'), file_get_contents('.env')));"
/usr/local/bin/php -r "file_put_contents('.env', preg_replace('/^DB_CONNECTION=.*/m','DB_CONNECTION='.getenv('DB_CONNECTION'), file_get_contents('.env')));"
/usr/local/bin/php -r "file_put_contents('.env', preg_replace('/^DB_HOST=.*/m','DB_HOST='.getenv('DB_HOST'), file_get_contents('.env')));"
/usr/local/bin/php -r "file_put_contents('.env', preg_replace('/^DB_PORT=.*/m','DB_PORT='.getenv('DB_PORT'), file_get_contents('.env')));"
/usr/local/bin/php -r "file_put_contents('.env', preg_replace('/^DB_DATABASE=.*/m','DB_DATABASE='.getenv('DB_DATABASE'), file_get_contents('.env')));"
/usr/local/bin/php -r "file_put_contents('.env', preg_replace('/^DB_USERNAME=.*/m','DB_USERNAME='.getenv('DB_USERNAME'), file_get_contents('.env')));"
/usr/local/bin/php -r "file_put_contents('.env', preg_replace('/^DB_PASSWORD=.*/m','DB_PASSWORD='.getenv('DB_PASSWORD'), file_get_contents('.env')));"

# APP_KEY
php artisan key:generate --force || true


if ! grep -q '"laravel/sanctum"' /app/composer.json; then
  composer require laravel/sanctum
fi
if ! ls /app/database/migrations/*personal_access_tokens* >/dev/null 2>&1; then
  php artisan vendor:publish --provider="Laravel\\Sanctum\\SanctumServiceProvider" --tag=migrations --force
fi


php artisan migrate --force || true

#Servidor Laravel
php artisan serve --host=0.0.0.0 --port=8000
