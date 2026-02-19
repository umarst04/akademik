#!/bin/bash

echo "================================"
echo "Setup Laragon Environment"
echo "================================"

# Navigate to project directory
cd "$(dirname "$0")"

echo "1. Installing composer dependencies..."
composer install

echo ""
echo "2. Creating .env file..."
cp .env.example .env

echo ""
echo "3. Generating APP_KEY..."
php artisan key:generate

echo ""
echo "4. Creating database..."
echo "MySQL akan meminta password. Jika tidak ada password, tekan ENTER saja."
mysql -u root -e "CREATE DATABASE IF NOT EXISTS akademik_db;"

echo ""
echo "5. Running migrations..."
php artisan migrate --force

echo ""
echo "6. Seeding database with sample data..."
php artisan db:seed

echo ""
echo "================================"
echo "Setup Complete!"
echo "================================"
echo ""
echo "Akun Default:"
echo "Email: admin@akademik.com"
echo "Password: password123"
echo ""
echo "Untuk menjalankan server, gunakan:"
echo "php artisan serve"
echo ""
echo "Akses aplikasi di: http://localhost:8000"
echo ""
