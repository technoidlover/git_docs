<?php
/**
 * Support Model
 * Handles support messages and admin responses
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../lib/db.php';

class SupportModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function submitMessage($name, $email, $subject, $message) {
        $sql = "INSERT INTO support_messages (name, email, subject, message, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        return $this->db->insert($sql, [$name, $email, $subject, $message]);
    }
    
    public function getAllMessages($status = null) {
        $sql = "SELECT * FROM support_messages";
        $params = [];
        
        if ($status !== null) {
            $sql .= " WHERE status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getMessageById($id) {
        $sql = "SELECT * FROM support_messages WHERE id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    public function updateMessageStatus($id, $status) {
        $sql = "UPDATE support_messages SET status = ?, updated_at = NOW() WHERE id = ?";
        return $this->db->update($sql, [$status, $id]);
    }
    
    public function addAdminResponse($id, $response, $admin_name) {
        $sql = "UPDATE support_messages 
                SET admin_response = ?, admin_name = ?, status = 'answered', updated_at = NOW() 
                WHERE id = ?";
        return $this->db->update($sql, [$response, $admin_name, $id]);
    }
    
    public function deleteMessage($id) {
        $sql = "DELETE FROM support_messages WHERE id = ?";
        return $this->db->delete($sql, [$id]);
    }
    
    public function getMessageStats() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'answered' THEN 1 ELSE 0 END) as answered
                FROM support_messages";
        return $this->db->fetchOne($sql);
    }
}
?>
