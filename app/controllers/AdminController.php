<?php
/**
 * Admin Controller
 * Handles admin authentication and dashboard
 */

require_once __DIR__ . '/../lib/helpers.php';

class AdminController {
    
    public function __construct() {
        startSession();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Invalid request method'];
        }
        
        // Verify CSRF token
        if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            return ['success' => false, 'message' => 'Invalid security token'];
        }
        
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Username and password are required'];
        }
        
        // Check credentials (hardcoded as per requirements)
        if ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            $_SESSION['admin_login_time'] = time();
            
            return ['success' => true, 'message' => 'Login successful'];
        } else {
            // Add a small delay to prevent brute force attacks
            sleep(1);
            return ['success' => false, 'message' => 'Invalid username or password'];
        }
    }
    
    public function logout() {
        $_SESSION['admin_logged_in'] = false;
        unset($_SESSION['admin_username']);
        unset($_SESSION['admin_login_time']);
        session_destroy();
        
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }
    
    public function getAdminInfo() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return [
            'username' => $_SESSION['admin_username'] ?? '',
            'login_time' => $_SESSION['admin_login_time'] ?? 0,
            'session_duration' => time() - ($_SESSION['admin_login_time'] ?? 0)
        ];
    }
    
    public function requireAdminAccess() {
        if (!$this->isLoggedIn()) {
            return false;
        }
        return true;
    }
    
    public function getDashboardStats() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        try {
            // Get support stats
            require_once __DIR__ . '/SupportController.php';
            $supportController = new SupportController();
            $supportStats = $supportController->getStats();
            
            // Get FAQ stats
            require_once __DIR__ . '/../models/FaqModel.php';
            $faqModel = new FaqModel();
            $faqStats = $faqModel->getFaqStats();
            
            return [
                'support' => $supportStats,
                'faq' => $faqStats,
                'admin_info' => $this->getAdminInfo()
            ];
        } catch (Exception $e) {
            return null;
        }
    }
}
?>
