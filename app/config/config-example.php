<?php
/**
 * GitLearn Configuration File
 * Non-profit educational project by Nodesign Co., Ltd.
 */

// Database Configuration
// QUAN TRỌNG: Thay đổi các giá trị bên dưới với thông tin MySQL server thực tế của bạn

// Các tùy chọn phổ biến cho DB_HOST:
// - 'localhost' (nếu MySQL cùng server)
// - 'mysql.git.io.vn' (nếu có subdomain MySQL)
// - '123.456.789.0' (IP address của MySQL server)
// - 'your-server.com' (hostname của server)
define('DB_HOST', 'localhost'); // ← THAY ĐỔI THÀNH HOST THỰC TẾ

define('DB_NAME', 'gitlearn');  // Tên database (có thể là cpanel_user_gitlearn)

// Username thường có format: cpanel_username_dbuser trên cPanel
define('DB_USER', 'root'); // ← THAY ĐỔI THÀNH USERNAME THỰC TẾ

define('DB_PASS', ''); // ← THAY ĐỔI THÀNH PASSWORD THỰC TẾ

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
define('APP_URL', 'http://localhost'); // Will be https://git.io.vn in production

// Error Reporting (Disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
