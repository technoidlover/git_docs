<?php
/**
 * Support Controller
 * Handles support form submissions and admin responses
 */

require_once __DIR__ . '/../models/SupportModel.php';
require_once __DIR__ . '/../lib/helpers.php';

class SupportController {
    private $supportModel;
    
    public function __construct() {
        $this->supportModel = new SupportModel();
        startSession();
    }
    
    public function submitSupport() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Invalid request method'];
        }
        
        // Verify CSRF token
        if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            return ['success' => false, 'message' => 'Invalid security token'];
        }
        
        // Validate input
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $subject = sanitize($_POST['subject'] ?? '');
        $message = sanitize($_POST['message'] ?? '');
        
        $errors = [];
        
        if (empty($name)) {
            $errors[] = 'Name is required';
        }
        
        if (empty($email) || !isValidEmail($email)) {
            $errors[] = 'Valid email is required';
        }
        
        if (empty($subject)) {
            $errors[] = 'Subject is required';
        }
        
        if (empty($message)) {
            $errors[] = 'Message is required';
        }
        
        if (strlen($message) > 2000) {
            $errors[] = 'Message is too long (maximum 2000 characters)';
        }
        
        if (!empty($errors)) {
            return ['success' => false, 'message' => implode(', ', $errors)];
        }
        
        try {
            $id = $this->supportModel->submitMessage($name, $email, $subject, $message);
            return ['success' => true, 'message' => 'Your message has been submitted successfully!', 'id' => $id];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to submit message. Please try again.'];
        }
    }
    
    public function getAllMessages($status = null) {
        try {
            return $this->supportModel->getAllMessages($status);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function getMessageById($id) {
        try {
            return $this->supportModel->getMessageById($id);
        } catch (Exception $e) {
            return null;
        }
    }
    
    public function respondToMessage() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Invalid request method'];
        }
        
        if (!isAdmin()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        
        // Verify CSRF token
        if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            return ['success' => false, 'message' => 'Invalid security token'];
        }
        
        $id = (int) ($_POST['message_id'] ?? 0);
        $response = sanitize($_POST['response'] ?? '');
        $admin_name = sanitize($_POST['admin_name'] ?? 'Admin');
        
        if (empty($response)) {
            return ['success' => false, 'message' => 'Response is required'];
        }
        
        try {
            $result = $this->supportModel->addAdminResponse($id, $response, $admin_name);
            if ($result > 0) {
                return ['success' => true, 'message' => 'Response added successfully'];
            } else {
                return ['success' => false, 'message' => 'Message not found'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to add response'];
        }
    }
    
    public function updateMessageStatus($id, $status) {
        if (!isAdmin()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        
        try {
            $result = $this->supportModel->updateMessageStatus($id, $status);
            return ['success' => $result > 0, 'message' => $result > 0 ? 'Status updated' : 'Message not found'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to update status'];
        }
    }
    
    public function deleteMessage($id) {
        if (!isAdmin()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        
        try {
            $result = $this->supportModel->deleteMessage($id);
            return ['success' => $result > 0, 'message' => $result > 0 ? 'Message deleted' : 'Message not found'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to delete message'];
        }
    }
    
    public function getStats() {
        try {
            return $this->supportModel->getMessageStats();
        } catch (Exception $e) {
            return ['total' => 0, 'pending' => 0, 'answered' => 0];
        }
    }
}
?>
