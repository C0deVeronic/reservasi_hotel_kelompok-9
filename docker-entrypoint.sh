#!/bin/bash
set -e

DB_HOST=$(php -r "echo getenv('database.default.hostname') ?: 'db';")
DB_PORT=$(php -r "echo getenv('database.default.port') ?: '3306';")
DB_NAME=$(php -r "echo getenv('database.default.database') ?: 'hotel_reservasi';")
DB_USER=$(php -r "echo getenv('database.default.username') ?: 'hotelgo';")
DB_PASS=$(php -r "echo getenv('database.default.password') ?: 'hotelgo_pass';")

echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT}..."
for i in $(seq 1 30); do
    if php -r "mysqli_report(MYSQLI_REPORT_OFF); \$c = @new mysqli('${DB_HOST}', '${DB_USER}', '${DB_PASS}', '${DB_NAME}', (int)'${DB_PORT}'); exit(\$c->connect_errno ? 1 : 0);" 2>/dev/null; then
        echo "MySQL is ready."
        break
    fi
    sleep 2
done

# Ensure permissions on mounted volumes
chown -R www-data:www-data /var/www/html/writable /var/www/html/public/uploads/rooms
chmod -R 775 /var/www/html/writable /var/www/html/public/uploads/rooms

# Run database migrations
php spark migrate --all || php spark migrate

# Seed initial demo data only if users table is empty
USER_COUNT=$(php -r "mysqli_report(MYSQLI_REPORT_OFF); \$c = @new mysqli('${DB_HOST}', '${DB_USER}', '${DB_PASS}', '${DB_NAME}', (int)'${DB_PORT}'); if (\$c->connect_errno) { echo '1'; exit; } \$r = \$c->query('SELECT COUNT(*) AS cnt FROM users'); echo \$r ? \$r->fetch_assoc()['cnt'] : '1';" 2>/dev/null)
if [ "${USER_COUNT}" = "0" ]; then
    echo "Database is empty. Running DatabaseSeeder..."
    php spark db:seed DatabaseSeeder
fi

exec "$@"
