#!/bin/sh
set -e

echo "Waiting for PostgreSQL at ${DB_HOST:-db}:${DB_PORT:-5432}..."

max_tries=30
count=0
until php -r "
    try {
        new PDO(
            'pgsql:host=' . (getenv('DB_HOST') ?: 'db') . ';port=' . (getenv('DB_PORT') ?: '5432') . ';dbname=' . (getenv('DB_DATABASE') ?: 'coffee_IT120'),
            getenv('DB_USERNAME') ?: 'postgres',
            getenv('DB_PASSWORD') ?: ''
        );
        exit(0);
    } catch (Throwable \$e) {
        exit(1);
    }
" >/dev/null 2>&1; do
    count=$((count + 1))
    if [ "$count" -ge "$max_tries" ]; then
        echo "PostgreSQL is not reachable after ${max_tries} attempts. Exiting."
        exit 1
    fi
    sleep 1
done

echo "PostgreSQL is ready."

# Ensure storage link exists
php artisan storage:link >/dev/null 2>&1 || true

# Run database migrations and seed default admin account (idempotent)
php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force

exec "$@"
