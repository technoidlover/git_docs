<?php
/**
 * FAQ Model
 * Handles Git FAQ data
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../lib/db.php';

class FaqModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAllFaqs($category = null) {
        $sql = "SELECT * FROM git_faq";
        $params = [];
        
        if ($category !== null) {
            $sql .= " WHERE category = ?";
            $params[] = $category;
        }
        
        $sql .= " ORDER BY category, question, id";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getFaqById($id) {
        $sql = "SELECT * FROM git_faq WHERE id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    public function searchFaqs($query) {
        $searchTerm = "%$query%";
        $sql = "SELECT * FROM git_faq 
                WHERE question LIKE ? OR answer LIKE ? OR tags LIKE ?
                ORDER BY category, question, id";
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm]);
    }
    
    public function getFaqsByCategory($category) {
        $sql = "SELECT * FROM git_faq WHERE category = ? ORDER BY question, id";
        return $this->db->fetchAll($sql, [$category]);
    }
    
    public function getCategories() {
        $sql = "SELECT DISTINCT category FROM git_faq 
                ORDER BY category";
        return $this->db->fetchAll($sql);
    }
    
    public function addFaq($question, $answer, $category, $tags = '') {
        $sql = "INSERT INTO git_faq (question, answer, category, tags, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        return $this->db->insert($sql, [$question, $answer, $category, $tags]);
    }
    
    public function updateFaq($id, $question, $answer, $category, $tags = '') {
        $sql = "UPDATE git_faq 
                SET question = ?, answer = ?, category = ?, tags = ?, updated_at = NOW()
                WHERE id = ?";
        return $this->db->update($sql, [$question, $answer, $category, $tags, $id]);
    }
    
    public function deleteFaq($id) {
        $sql = "DELETE FROM git_faq WHERE id = ?";
        return $this->db->delete($sql, [$id]);
    }
    
    public function getFaqStats() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    COUNT(DISTINCT category) as categories
                FROM git_faq";
        return $this->db->fetchOne($sql);
    }
}
?>
