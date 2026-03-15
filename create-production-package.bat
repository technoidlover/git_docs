@echo off
echo ================================================
echo GitLearn Production Deployment Package Creator
echo ================================================
echo.

echo Creating deployment package for git.io.vn...

:: Create deployment directory
if not exist "deploy" mkdir deploy
if not exist "deploy\gitlearn" mkdir deploy\gitlearn

echo.
echo [1/5] Copying public files...
xcopy "public\*" "deploy\gitlearn\" /E /I /Y > nul

echo [2/5] Copying application files...
xcopy "app" "deploy\gitlearn\app\" /E /I /Y > nul

echo [3/5] Creating production config...
copy "app\config\config.php" "deploy\gitlearn\app\config\config.php" > nul

echo [4/5] Adding deployment instructions...
copy "CPANEL_DEPLOYMENT.md" "deploy\" > nul
copy "QUICK_DEPLOY.md" "deploy\" > nul

echo [5/5] Creating .htaccess for security...
echo ^<FilesMatch "^(config\.php|\.sql)$"^> > "deploy\gitlearn\.htaccess"
echo     Order allow,deny >> "deploy\gitlearn\.htaccess"
echo     Deny from all >> "deploy\gitlearn\.htaccess"
echo ^</FilesMatch^> >> "deploy\gitlearn\.htaccess"
echo. >> "deploy\gitlearn\.htaccess"
echo ^<FilesMatch "^(app/).*"^> >> "deploy\gitlearn\.htaccess"
echo     Order allow,deny >> "deploy\gitlearn\.htaccess"
echo     Deny from all >> "deploy\gitlearn\.htaccess"
echo ^</FilesMatch^> >> "deploy\gitlearn\.htaccess"

echo.
echo ================================================
echo ✅ Deployment package created successfully!
echo ================================================
echo.
echo Package location: deploy\gitlearn\
echo.
echo Next steps for git.io.vn deployment:
echo 1. Upload all files from 'deploy\gitlearn\' to your domain's document root
echo 2. Database is already configured for: 137.59.105.28
echo 3. Visit https://git.io.vn/test-connection.php to verify connection
echo 4. Visit https://git.io.vn/setup.php if database setup needed
echo 5. Visit https://git.io.vn/ to use GitLearn!
echo.
echo Admin credentials:
echo - Username: admin
echo - Password: gitlearn2024
echo.
echo ================================================
pause
