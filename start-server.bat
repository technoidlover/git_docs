@echo off
echo ===============================================
echo Starting GitLearn Development Server from ROOT
echo ===============================================
echo.

:: Kill any existing PHP processes
echo Stopping any existing PHP servers...
taskkill /f /im php.exe 2>nul
timeout /t 2 /nobreak >nul

:: Clear screen
cls

echo ===============================================
echo GitLearn Development Server
echo ===============================================
echo.
echo Server starting from ROOT directory...
echo.
echo Available URLs:
echo - Homepage:        http://localhost:8000/
echo - Admin Panel:     http://localhost:8000/admin.php
echo - Git Docs:        http://localhost:8000/git-docs.php
echo - Fix Errors:      http://localhost:8000/ext-fix.php
echo - Quick Commands:  http://localhost:8000/ext-quick.php
echo - Support:         http://localhost:8000/support.php
echo.
echo Database Tools:
echo - Database Status: http://localhost:8000/database-status.php
echo - Test Connection: http://localhost:8000/test-connection.php
echo - Setup Database:  http://localhost:8000/setup.php
echo - Clean Database:  http://localhost:8000/clean-database.php
echo.
echo ===============================================
echo Press Ctrl+C to stop the server
echo ===============================================
echo.

cd /d "%~dp0"
php -S localhost:8000 router.php
pause
