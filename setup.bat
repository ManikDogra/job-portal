@echo off
REM Job Portal Application Setup Script

echo ========================================
echo Job Portal Application - Setup
echo ========================================
echo.

REM Check if we're in the right directory
if not exist "artisan" (
    echo Error: Please run this script from the project root directory
    exit /b 1
)

echo [1/5] Installing PHP dependencies...
call composer install
if errorlevel 1 goto error

echo [2/5] Generating application key...
call php artisan key:generate
if errorlevel 1 goto error

echo [3/5] Installing NPM dependencies...
call npm install
if errorlevel 1 goto error

echo [4/5] Building frontend assets...
call npm run build
if errorlevel 1 goto error

echo [5/5] Running database migrations...
echo.
echo Note: Make sure MySQL is running in XAMPP!
echo Press Enter to continue or Ctrl+C to cancel...
pause
call php artisan migrate
if errorlevel 1 goto error

echo.
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo To start the development server, run:
echo   php artisan serve
echo.
echo Then visit: http://localhost:8000
echo.
echo For frontend development with hot reload, run in another terminal:
echo   npm run dev
echo.
goto end

:error
echo.
echo ========================================
echo Error occurred during setup!
echo ========================================
exit /b 1

:end
