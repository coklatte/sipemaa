@echo off
echo Starting SIPEMA Unified Project...
echo.

echo 1. Installing PHP dependencies...
composer install

echo.
echo 2. Installing Node.js dependencies...
npm install

echo.
echo 3. Setting up environment...
if not exist .env (
    copy .env.example .env
    echo Environment file created.
)

echo.
echo 4. Generating application key...
php artisan key:generate

echo.
echo 5. Running database migrations...
php artisan migrate

echo.
echo 6. Starting development servers...
echo Starting Laravel server on http://localhost:8000
echo Starting Vite server for assets
echo.
echo Press Ctrl+C to stop all servers
echo.

start "Laravel Server" cmd /k "php artisan serve"
start "Vite Server" cmd /k "npm run dev"

echo.
echo Project is starting up...
echo Frontend: http://localhost:8000
echo API: http://localhost:8000/api
echo.
pause 