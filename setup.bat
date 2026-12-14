@echo off
title Pearless - Environment Setup
echo ========================================================
echo        PEARLESS APPLICATION - ENVIRONMENT SETUP
echo ========================================================
echo.

set PATH=C:\Users\Nahid\tools\php83;C:\Users\Nahid\tools\node;C:\xampp\mysql\bin;%PATH%

:: 1. Copy .env if not present
if not exist .env (
    echo [INFO] Creating .env file from .env.example...
    copy .env.example .env
)

:: 2. Composer Install
echo.
echo [1/5] Installing PHP dependencies (composer install)...
call composer install
if %ERRORLEVEL% neq 0 (
    echo [ERROR] Composer install failed. Make sure PHP and Composer are in your PATH.
    pause
    exit /b %ERRORLEVEL%
)

:: 3. Key Generate
echo.
echo [2/5] Generating application encryption key...
call php artisan key:generate --ansi

:: 4. Storage Link
echo.
echo [3/5] Creating storage symbolic link...
call php artisan storage:link

:: 5. Database Migrations & Seeds
echo.
echo [4/5] Running database migrations and seeders...
echo (Make sure MySQL is running in XAMPP and 'pearless1' database is created)
call php artisan migrate:fresh --seed --force
if %ERRORLEVEL% neq 0 (
    echo [WARNING] Database migration encountered an issue. Check if MySQL is running and the database exists.
)

:: 6. NPM Install
echo.
echo [5/5] Installing frontend npm dependencies...
call npm install
if %ERRORLEVEL% neq 0 (
    echo [ERROR] NPM install failed. Make sure Node.js is installed.
    pause
    exit /b %ERRORLEVEL%
)

echo.
echo ========================================================
echo [SUCCESS] Environment Setup Complete!
echo You can now double-click 'run.bat' to start the app.
echo ========================================================
echo.
pause
