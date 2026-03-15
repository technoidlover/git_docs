<?php
/**
 * GitLearn Production Configuration for git.io.vn
 * Non-profit educational project by Nodesign Co., Ltd.
 */

// Database Configuration for git.io.vn
define('DB_HOST', '137.59.105.28'); // Remote MySQL server IP
define('DB_NAME', 'ojyhozlf2ngc_learmgot');
define('DB_USER', 'ojyhozlf2ngc_learmgot'); 
define('DB_PASS', 'learmgot');
define('DB_CHARSET', 'utf8mb4');

// Admin Configuration - CHANGE THESE FOR PRODUCTION!
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'gitlearn2024'); // CHANGE THIS IN PRODUCTION!

// Security Configuration
define('CSRF_TOKEN_NAME', 'csrf_token');
define('MAX_ERROR_TEXT_LENGTH', 5000);

// Application Settings for git.io.vn
define('APP_NAME', 'GitLearn');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'https://git.io.vn');

// Production Error Reporting (disabled for security)
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../../logs/error.log');

// Set timezone
date_default_timezone_set('UTC');

// Session security for production
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 1); // HTTPS required
ini_set('session.cookie_samesite', 'Strict');
?>
