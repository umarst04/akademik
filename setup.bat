@echo off
setlocal enabledelayedexpansion

echo ================================
echo Setup Laragon Environment (Windows)
echo ================================
echo.

echo 1. Installing composer dependencies...
composer install
if errorlevel 1 goto error

echo.
echo 2. Creating .env file...
copy .env.example .env
if errorlevel 1 goto error

echo.
echo 3. Generating APP_KEY...
php artisan key:generate
if errorlevel 1 goto error

echo.
echo 4. Creating database...
echo Jika MySQL meminta password dan Anda tidak punya, tekan ENTER
mysql -u root -e "CREATE DATABASE IF NOT EXISTS akademik_db;"

echo.
echo 5. Running migrations...
php artisan migrate --force
if errorlevel 1 goto error

echo.
echo 6. Seeding database with sample data...
php artisan db:seed
if errorlevel 1 goto error

echo.
echo ================================
echo Setup Complete!
echo ================================
echo.
echo Akun Default:
echo Email: admin@akademik.com
echo Password: password123
echo.
echo Untuk menjalankan server, gunakan:
echo php artisan serve
echo.
echo Akses aplikasi di: http://localhost:8000
echo.
pause
exit /b 0

:error
echo.
echo Error terjadi selama setup!
pause
exit /b 1
