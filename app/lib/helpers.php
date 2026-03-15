<?php
/**
 * Helper Functions
 * Common utility functions for the GitLearn application
 */

/**
 * Sanitize user input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Redirect function
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Format date for display
 */
function formatDate($date) {
    return date('M d, Y H:i', strtotime($date));
}

/**
 * Get current page name
 */
function getCurrentPage() {
    return basename($_SERVER['PHP_SELF'], '.php');
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Require admin access
 */
function requireAdmin() {
    if (!isAdmin()) {
        redirect('admin.php');
    }
}

/**
 * Start session safely
 */
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Include header
 */
function includeHeader($title = 'GitLearn - Learn Git Commands') {
    $currentPage = getCurrentPage();
    include 'includes/header.php';
}

/**
 * Include footer
 */
function includeFooter() {
    include 'includes/footer.php';
}

/**
 * Limit text length
 */
function limitText($text, $limit) {
    if (strlen($text) > $limit) {
        return substr($text, 0, $limit) . '...';
    }
    return $text;
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Get base URL for the application
 */
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    return $protocol . '://' . $host . $path;
}

/**
 * Get current full URL
 */
function getCurrentUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $uri = $_SERVER['REQUEST_URI'];
    return $protocol . '://' . $host . $uri;
}

/**
 * Generate SEO-friendly URL slug
 */
function generateSlug($text) {
    // Convert to lowercase
    $text = strtolower($text);
    // Replace spaces and special characters with hyphens
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    // Remove multiple consecutive hyphens
    $text = preg_replace('/-+/', '-', $text);
    // Trim hyphens from start and end
    return trim($text, '-');
}

/**
 * Get page meta description based on content
 */
function getMetaDescription($content, $maxLength = 160) {
    // Strip HTML tags and get clean text
    $text = strip_tags($content);
    // Remove extra whitespace
    $text = preg_replace('/\s+/', ' ', trim($text));
    // Limit length
    if (strlen($text) > $maxLength) {
        $text = substr($text, 0, $maxLength);
        // Cut at last complete word
        $lastSpace = strrpos($text, ' ');
        if ($lastSpace !== false) {
            $text = substr($text, 0, $lastSpace);
        }
        $text .= '...';
    }
    return $text;
}

/**
 * Generate breadcrumb navigation
 */
function generateBreadcrumb($currentPage = null) {
    $breadcrumb = ['<a href="/">Home</a>'];
    
    if ($currentPage) {
        switch ($currentPage) {
            case 'git-docs':
                $breadcrumb[] = '<span>Git Documentation</span>';
                break;
            case 'support':
                $breadcrumb[] = '<span>Support</span>';
                break;
            case 'admin':
                $breadcrumb[] = '<span>Admin</span>';
                break;
            default:
                $breadcrumb[] = '<span>' . ucwords(str_replace('-', ' ', $currentPage)) . '</span>';
        }
    }
    
    return implode(' › ', $breadcrumb);
}

/**
 * Generate sitemap data
 */
function getSitemapData() {
    return [
        [
            'url' => getBaseUrl() . '/',
            'lastmod' => date('Y-m-d'),
            'changefreq' => 'weekly',
            'priority' => '1.0'
        ],
        [
            'url' => getBaseUrl() . '/git-docs',
            'lastmod' => date('Y-m-d'),
            'changefreq' => 'daily',
            'priority' => '0.9'
        ],
        [
            'url' => getBaseUrl() . '/support',
            'lastmod' => date('Y-m-d'),
            'changefreq' => 'weekly',
            'priority' => '0.8'
        ]
    ];
}
?>
