<?php
/**
 * GitLearn Configuration File for cPanel Deployment
 * Non-profit educational project by Nodesign Co., Ltd.
 */

// Database Configuration for cPanel
// Update these values according to your cPanel database settings
define('DB_HOST', 'localhost'); // Usually localhost on cPanel
define('DB_NAME', 'your_cpanel_username_gitlearn'); // Format: username_databasename
define('DB_USER', 'your_cpanel_username_gitlearn'); // Format: username_dbuser
define('DB_PASS', 'your_database_password'); // Your database password
define('DB_CHARSET', 'utf8mb4');

// Admin Configuration (change these in production!)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'your_secure_password_here');

// Security Configuration
define('CSRF_TOKEN_NAME', 'csrf_token');
define('MAX_ERROR_TEXT_LENGTH', 5000);

// Application Settings
define('APP_NAME', 'GitLearn');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'https://yourdomain.com'); // Change to your domain

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Set to 0 for production
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../../error.log');

// Set timezone
date_default_timezone_set('UTC');

// Session configuration for better security
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 1); // Enable if using HTTPS
?>
