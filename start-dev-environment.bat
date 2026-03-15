@echo off
echo ============================================
echo GitLearn Development Environment Setup
echo ============================================
echo.

echo Checking MySQL service...
sc query mysql >nul 2>&1
if %ERRORLEVEL% == 0 (
    echo MySQL service found. Starting...
    net start mysql >nul 2>&1
    if %ERRORLEVEL% == 0 (
        echo ✓ MySQL started successfully
    ) else (
        echo ✓ MySQL is already running
    )
) else (
    echo ⚠ MySQL service not found. Please start XAMPP/WAMP or install MySQL
    echo.
    echo Options:
    echo 1. Start XAMPP Control Panel and start MySQL
    echo 2. Start WAMP and ensure MySQL is running
    echo 3. Start MySQL service manually
    echo.
    pause
    goto :end
)

echo.
echo Checking database connection...
php -r "
try {
    \$pdo = new PDO('mysql:host=localhost', 'root', '');
    echo '✓ Database connection successful\n';
} catch(Exception \$e) {
    echo '✗ Database connection failed: ' . \$e->getMessage() . '\n';
    echo 'Please ensure MySQL is running and accessible\n';
    exit(1);
}
"

if %ERRORLEVEL% neq 0 (
    echo.
    echo Please fix database connection before continuing.
    pause
    goto :end
)

echo.
echo Starting GitLearn server...
echo Server will be available at: http://localhost:8000
echo.
echo To setup database, visit: http://localhost:8000/setup.php
echo To access admin panel, visit: http://localhost:8000/admin.php
echo.
echo Press Ctrl+C to stop the server
echo ============================================
echo.

cd /d "%~dp0"
php -S localhost:8000 router.php

:end
pause
