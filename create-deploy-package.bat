@echo off
echo Creating GitLearn deployment package...
echo.

REM Create temporary directory for clean package
if exist "gitlearn-deploy" rmdir /s /q "gitlearn-deploy"
mkdir "gitlearn-deploy"

echo Copying files for deployment...

REM Copy main structure
xcopy /e /i /y "app" "gitlearn-deploy\app\"
xcopy /e /i /y "public" "gitlearn-deploy\public\"

REM Copy root files
copy /y "index.php" "gitlearn-deploy\"
copy /y "README.md" "gitlearn-deploy\"
copy /y "DEPLOY-CPANEL.md" "gitlearn-deploy\"

REM Copy config template for cPanel
copy /y "app\config\config-cpanel.php" "gitlearn-deploy\app\config\config.php"

echo.
echo Package created in 'gitlearn-deploy' folder
echo.
echo Before uploading to cPanel:
echo 1. Edit app/config/config.php with your database credentials
echo 2. Change admin password in config.php
echo 3. Upload the entire gitlearn-deploy folder to your hosting
echo 4. Run setup.php to create database
echo.
echo Ready for deployment!
pause
