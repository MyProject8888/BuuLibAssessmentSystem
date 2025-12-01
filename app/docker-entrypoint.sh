#!/bin/bash
set -e

# Create required directories if they don't exist
mkdir -p /var/www/html/storage/framework/cache
mkdir -p /var/www/html/storage/framework/sessions
mkdir -p /var/www/html/storage/framework/views
mkdir -p /var/www/html/storage/app/public
mkdir -p /var/www/html/bootstrap/cache

# Set proper permissions
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Generate application key if it doesn't exist
if [ -z "$(grep '^APP_KEY=' .env | grep -v '=$')" ]; then
    php artisan key:generate
fi

# Run migrations if the database is ready
#if [ "$DB_HOST" != "" ]; then
    # Wait for the database to be ready
#    until nc -z -v -w30 $DB_HOST 5432; do
#      echo "Waiting for database connection..."
      # Wait for 5 seconds before check again
#      sleep 5
#    done

#    php artisan migrate --force
#fi


# Run migrations if the database is ready
if [ "$DB_HOST" != "" ]; then
    # แก้ตรงนี้: เปลี่ยน 5432 เป็น 3306 (Port ของ MySQL)
    # และเอา comment (#) ออกเพื่อให้มันทำงาน
    echo "Waiting for database connection at $DB_HOST:3306..."

    # วนลูปเช็คจนกว่า Database จะตอบกลับ
    while ! nc -z $DB_HOST 3306; do
      sleep 1
    done

    echo "Database is ready!"

    # รัน migration
    php artisan migrate --force
fi

# ... (โค้ดส่วนล่างเหมือนเดิม) ...

# Execute the provided command (which is typically php-fpm)
exec "$@"
