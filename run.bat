@echo off
title Pearless - Application Runner
echo ========================================================
echo        PEARLESS APPLICATION - STARTING UP
echo ========================================================
echo.
set PATH=C:\Users\Nahid\tools\php83;C:\Users\Nahid\tools\node;C:\xampp\mysql\bin;%PATH%

echo Starting Laravel Backend Server on http://127.0.0.1:8000 ...
start "Laravel Backend Server (Port 8000)" cmd /k "php artisan serve"

echo Starting Vite Frontend Dev Server ...
start "Vite Frontend Server" cmd /k "npm run dev"

echo.
echo ========================================================
echo Both servers have been launched in separate windows!
echo Opening browser at http://127.0.0.1:8000 ...
echo ========================================================
echo.
timeout /t 3 >nul
start http://127.0.0.1:8000
