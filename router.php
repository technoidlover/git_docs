<?php
/**
 * Router for GitLearn Development Server
 * Allows running from root directory with access to all files
 */

// Get the requested URI
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);

// Remove leading slash and query parameters
$path = ltrim($path, '/');

// Default to index.php if empty
if (empty($path) || $path === '/') {
    $path = 'index.php';
}

// Handle special static files first (robots.txt, sitemap.xml, etc.)
$specialFiles = ['robots.txt', 'sitemap.xml', 'favicon.ico'];
if (in_array($path, $specialFiles)) {
    $publicFile = __DIR__ . '/public/' . $path;
    if (file_exists($publicFile)) {
        // Set appropriate content type
        if ($path === 'robots.txt') {
            header('Content-Type: text/plain');
        } elseif ($path === 'sitemap.xml') {
            header('Content-Type: application/xml');
        } elseif ($path === 'favicon.ico') {
            header('Content-Type: image/x-icon');
        }
        readfile($publicFile);
        return true;
    }
}

// Static files (CSS, JS, images, etc.) - serve directly
if (preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot|map|xml|txt)$/', $path)) {
    // Try public/assets directory first
    $assetsFile = __DIR__ . '/public/assets/' . $path;
    if (file_exists($assetsFile)) {
        return false; // Let PHP built-in server handle it
    }
    
    // Try public directory
    $publicFile = __DIR__ . '/public/' . $path;
    if (file_exists($publicFile)) {
        return false; // Let PHP built-in server handle it
    }
    
    // Try assets subdirectory patterns
    if (preg_match('/^(css|js|images|fonts)\//', $path)) {
        $assetsSubFile = __DIR__ . '/public/assets/' . $path;
        if (file_exists($assetsSubFile)) {
            return false;
        }
    }
    
    // Try root directory
    $rootFile = __DIR__ . '/' . $path;
    if (file_exists($rootFile)) {
        return false;
    }
    
    // File not found
    http_response_code(404);
    echo "Static file not found: $path";
    return true;
}

// Define main application pages
$mainPages = [
    'index.php',
    'admin.php', 
    'git-docs.php',
    'ext-fix.php',
    'ext-quick.php',
    'support.php',
    'seo-status.php',
    'sitemap.php'
];

// Define utility pages  
$utilityPages = [
    'setup.php',
    'test-connection.php',
    'clean-database.php',
    'database-status.php'
];

// All allowed pages
$allowedPages = array_merge($mainPages, $utilityPages);

// Check if it's an allowed page
if (in_array($path, $allowedPages)) {
    $publicFile = __DIR__ . '/public/' . $path;
    if (file_exists($publicFile)) {
        // Set working directory to public for proper relative includes
        $oldCwd = getcwd();
        chdir(__DIR__ . '/public');
        
        try {
            require $publicFile;
        } finally {
            // Restore original working directory
            chdir($oldCwd);
        }
        return true;
    }
}

// Check if file exists in root directory
$rootFile = __DIR__ . '/' . $path;
if (file_exists($rootFile) && pathinfo($rootFile, PATHINFO_EXTENSION) === 'php') {
    require $rootFile;
    return true;
}

// Try with .php extension
if (file_exists($rootFile . '.php')) {
    require $rootFile . '.php';
    return true;
}

// 404 Not Found
http_response_code(404);
echo "<!DOCTYPE html>
<html>
<head>
    <title>404 - GitLearn Not Found</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 100px; background: #f8f9fa; }
        h1 { color: #dc3545; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn { background: #667eea; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 5px; display: inline-block; }
        .btn:hover { background: #5a6fd8; }
        ul { text-align: left; max-width: 300px; margin: 20px auto; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>404 - Page Not Found</h1>
        <p>The requested page <code>" . htmlspecialchars($path) . "</code> was not found.</p>
        
        <h3>Available Pages:</h3>
        <ul>
            <li><a href='/'>Home</a></li>
            <li><a href='/git-docs.php'>Git Documentation</a></li>
            <li><a href='/ext-fix.php'>Fix Git Errors</a></li>
            <li><a href='/ext-quick.php'>Quick Git Commands</a></li>
            <li><a href='/support.php'>Support</a></li>
            <li><a href='/admin.php'>Admin Panel</a></li>
            <li><a href='/seo-status.php'>SEO Status</a></li>
        </ul>
        
        <h3>Technical Pages:</h3>
        <ul>
            <li><a href='/sitemap.php'>Dynamic Sitemap</a></li>
            <li><a href='/sitemap.xml'>XML Sitemap</a></li>
            <li><a href='/robots.txt'>Robots.txt</a></li>
        </ul>
        
        <h3>Database Tools:</h3>
        <ul>
            <li><a href='/database-status.php'>Database Status</a></li>
            <li><a href='/test-connection.php'>Test Connection</a></li>
            <li><a href='/setup.php'>Setup Database</a></li>
            <li><a href='/clean-database.php'>Clean Database</a></li>
        </ul>
        
        <a href='/' class='btn'>🏠 Go to Homepage</a>
    </div>
</body>
</html>";
