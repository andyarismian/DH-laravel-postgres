#!/bin/sh
set -e

cd /var/www/html

# Run migrations with retry so first startup can wait for database readiness.
max_retries=30
retry_count=0

until php artisan migrate --force; do
  retry_count=$((retry_count + 1))

  if [ "$retry_count" -ge "$max_retries" ]; then
    echo "Migration failed after $max_retries attempts. Exiting."
    exit 1
  fi

  echo "Database not ready yet. Retrying migration in 5 seconds... ($retry_count/$max_retries)"
  sleep 5
done

php artisan db:seed --force

exec "$@"
