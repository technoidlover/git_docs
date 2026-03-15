<?php
/**
 * GitLearn Root Index - Redirect to Public Directory
 * This file redirects requests from root to the public directory
 * Used for cPanel deployments where document root cannot be changed
 */

// Get the current URL path
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];

// Remove script name from request URI to get the path
$path = str_replace(dirname($script_name), '', $request_uri);
$path = ltrim($path, '/');

// If accessing root or index files, redirect to public
if (empty($path) || $path === 'index.php' || $path === '/') {
    // Redirect to public directory
    header('Location: public/index.php');
    exit;
}

// Check if the requested file exists in public directory
$public_file = __DIR__ . '/public/' . $path;

// If it's a PHP file and exists, include it
if (file_exists($public_file) && pathinfo($public_file, PATHINFO_EXTENSION) === 'php') {
    // Change working directory to public for proper includes
    chdir(__DIR__ . '/public');
    include $public_file;
    exit;
}

// If it's a static file, serve it
if (file_exists($public_file) && is_file($public_file)) {
    $mime_types = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf'
    ];
    
    $extension = strtolower(pathinfo($public_file, PATHINFO_EXTENSION));
    if (isset($mime_types[$extension])) {
        header('Content-Type: ' . $mime_types[$extension]);
    }
    
    readfile($public_file);
    exit;
}

// Try with .php extension
if (file_exists(__DIR__ . '/public/' . $path . '.php')) {
    chdir(__DIR__ . '/public');
    include __DIR__ . '/public/' . $path . '.php';
    exit;
}

// 404 - File not found
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | GitLearn</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 600px;
            padding: 2rem;
        }
        h1 {
            font-size: 4rem;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        h2 {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.8;
        }
        .btn {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 0.75rem 2rem;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
        }
        .btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        code {
            background: rgba(0,0,0,0.2);
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <h2>Page Not Found</h2>
        <p>The requested page <code><?php echo htmlspecialchars($path ?: '/'); ?></code> could not be found.</p>
        <p>You might be looking for one of these:</p>
        <div style="margin: 2rem 0;">
            <a href="public/" class="btn" style="margin: 0.5rem;">🏠 Homepage</a>
            <a href="public/git-docs.php" class="btn" style="margin: 0.5rem;">📚 Git Docs</a>
            <a href="public/ext-fix.php" class="btn" style="margin: 0.5rem;">🔧 Fix Errors</a>
            <a href="public/ext-quick.php" class="btn" style="margin: 0.5rem;">⚡ Quick Commands</a>
        </div>
    </div>
</body>
</html>
