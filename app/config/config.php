<?php
/**
 * GitLearn Configuration File
 * Non-profit educational project by Nodesign Co., Ltd.
 */

// Database Configuration - Local Development
// For development, use local MySQL to avoid remote access issues
define('DB_HOST', '137.59.105.28'); // Remote MySQL server IP
define('DB_NAME', 'ojyhozlf2ngc_learmgot');
define('DB_USER', 'ojyhozlf2ngc_learmgot'); 
define('DB_PASS', 'learmgot');
define('DB_CHARSET', 'utf8mb4');

// Admin Configuration (hardcoded as per requirements)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'gitlearn2024');

// Security Configuration
define('CSRF_TOKEN_NAME', 'csrf_token');
define('MAX_ERROR_TEXT_LENGTH', 5000);

// Application Settings
define('APP_NAME', 'GitLearn');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'https://git.io.vn'); // Production URL

// Error Reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('UTC');
?>
