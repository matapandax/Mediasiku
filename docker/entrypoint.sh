#!/bin/sh
set -eu
umask 027

cd /var/www/html

mkdir -p storage/app/private storage/app/public storage/docker \
    storage/framework/cache/data storage/framework/sessions \
    storage/framework/views storage/logs bootstrap/cache

# Persist the encryption key alongside the application data. Recreating a
# container must not invalidate encrypted sessions or change the CLI key.
app_key="${MEDIASIKU_APP_KEY:-${APP_KEY:-}}"
if [ -z "$app_key" ]; then
    if [ -s storage/docker/app-key ]; then
        app_key="$(cat storage/docker/app-key)"
    else
        app_key="$(php -r 'echo "base64:".base64_encode(random_bytes(32));')"
    fi
fi

# Reject malformed keys before putting their contents into a dotenv file.
MEDIASIKU_KEY_CHECK="$app_key" php -r '
$key = getenv("MEDIASIKU_KEY_CHECK");
if (! preg_match("/^base64:[A-Za-z0-9+\/=]+$/D", $key)
    || strlen((string) base64_decode(substr($key, 7), true)) !== 32) {
    fwrite(STDERR, "Application key must be a base64-encoded 32-byte key.\n");
    exit(1);
}
'
printf '%s\n' "$app_key" > storage/docker/app-key
printf 'APP_KEY=%s\n' "$app_key" > .env
export APP_KEY="$app_key"

if [ "${DB_CONNECTION:-sqlite}" = sqlite ]; then
    mkdir -p "$(dirname "$DB_DATABASE")"
    if [ ! -e "$DB_DATABASE" ]; then
        touch "$DB_DATABASE"
    fi
fi

chown -R www-data:www-data storage bootstrap/cache
chown www-data:www-data .env
chmod 640 .env storage/docker/app-key

gosu www-data php artisan config:clear --no-interaction
gosu www-data php artisan migrate --force --no-interaction
gosu www-data php artisan view:cache --no-interaction

exec docker-php-entrypoint "$@"
