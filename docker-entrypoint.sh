#!/bin/bash

set -e

# Wait for MySQL to be ready
echo "Waiting for MySQL to be ready..."
until mysqladmin ping -h"${DB_HOST}" -u"${DB_USERNAME}" -p"${DB_PASSWORD}" --silent; do
  echo 'MySQL is unavailable - sleeping'
  sleep 1
done
echo 'MySQL is up'

# Run migrations and seeders if needed
echo "Checking database..."
if ! mysql -h"${DB_HOST}" -u"${DB_USERNAME}" -p"${DB_PASSWORD}" "${DB_DATABASE}" -e "SELECT 1 FROM users LIMIT 1;" 2>/dev/null; then
    echo "Running migrations..."
    mysql -h"${DB_HOST}" -u"${DB_USERNAME}" -p"${DB_PASSWORD}" "${DB_DATABASE}" < /var/www/html/database/migrations/001_create_tables.sql
    
    echo "Running seeders..."
    mysql -h"${DB_HOST}" -u"${DB_USERNAME}" -p"${DB_PASSWORD}" "${DB_DATABASE}" < /var/www/html/database/seeders/001_seed_data.sql
    echo "Database initialized successfully"
fi

# Create necessary directories
mkdir -p /var/www/html/public/uploads/tickets
mkdir -p /var/www/html/storage/app
mkdir -p /var/www/html/storage/framework/cache
mkdir -p /var/www/html/storage/framework/sessions
mkdir -p /var/www/html/storage/logs

# Set permissions
chown -R www-data:www-data /var/www/html
chmod -R 755 /var/www/html/public/uploads
chmod -R 755 /var/www/html/storage

echo "Container is ready!"
exec "$@"
