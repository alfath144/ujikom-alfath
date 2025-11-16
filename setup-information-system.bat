@echo off
echo ============================================
echo  SMKN 4 Gallery - Information System Setup
echo ============================================
echo.

echo [1/3] Checking database connection...
php artisan db:show 2>nul
if errorlevel 1 (
    echo [ERROR] Database connection failed!
    echo.
    echo Please make sure:
    echo 1. XAMPP MySQL is running
    echo 2. Database 'smkn-4-gallery' exists
    echo 3. Database credentials in .env are correct
    echo.
    pause
    exit /b 1
)

echo [SUCCESS] Database connected!
echo.

echo [2/3] Running migration for information_sections table...
php artisan migrate --path=database/migrations/2025_11_08_000001_create_information_sections_table.php
if errorlevel 1 (
    echo [ERROR] Migration failed!
    pause
    exit /b 1
)

echo [SUCCESS] Migration completed!
echo.

echo [3/3] Seeding dummy data (17 information entries)...
php artisan db:seed --class=InformationSeeder
if errorlevel 1 (
    echo [ERROR] Seeding failed!
    echo.
    echo Note: Make sure you have at least one admin user in the database.
    echo Run: php artisan db:seed --class=SuperAdminSeeder
    pause
    exit /b 1
)

echo [SUCCESS] Seeding completed!
echo.

echo ============================================
echo  Setup Complete! 
echo ============================================
echo.
echo The Information Management System is ready!
echo.
echo Test the system at:
echo  - Public:  http://localhost/information_public
echo  - User:    http://localhost/information_user  (login required)
echo  - Admin:   http://localhost/information_admin (admin login required)
echo.
echo For detailed documentation, see:
echo  INFORMATION_SYSTEM_IMPLEMENTATION.md
echo.
pause
