<?php
require_once __DIR__ . '/Database.php';

class Review {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO reviews (user_id, item_type, item_id, rating, comment) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['user_id'],
            $data['item_type'],
            $data['item_id'],
            $data['rating'],
            $data['comment']
        ]);
    }
    
    public function getByItem($itemType, $itemId) {
        $stmt = $this->db->prepare("
            SELECT r.*, u.name as user_name 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.item_type = ? AND r.item_id = ?
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$itemType, $itemId]);
        return $stmt->fetchAll();
    }
    
    public function getAverageRating($itemType, $itemId) {
        $stmt = $this->db->prepare("
            SELECT AVG(rating) as avg, COUNT(*) as count 
            FROM reviews 
            WHERE item_type = ? AND item_id = ?
        ");
        $stmt->execute([$itemType, $itemId]);
        return $stmt->fetch();
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM reviews WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
