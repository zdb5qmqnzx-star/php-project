<?php
require_once __DIR__ . '/Database.php';

class Favorite {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function add($userId, $itemType, $itemId) {
        $stmt = $this->db->prepare("
            INSERT INTO favorites (user_id, item_type, item_id) 
            VALUES (?, ?, ?)
            ON CONFLICT (user_id, item_type, item_id) DO NOTHING
        ");
        return $stmt->execute([$userId, $itemType, $itemId]);
    }
    
    public function remove($userId, $itemType, $itemId) {
        $stmt = $this->db->prepare("
            DELETE FROM favorites 
            WHERE user_id = ? AND item_type = ? AND item_id = ?
        ");
        return $stmt->execute([$userId, $itemType, $itemId]);
    }
    
    public function isFavorite($userId, $itemType, $itemId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM favorites 
            WHERE user_id = ? AND item_type = ? AND item_id = ?
        ");
        $stmt->execute([$userId, $itemType, $itemId]);
        return $stmt->fetchColumn() > 0;
    }
    
    public function getUserFavorites($userId) {
        $stmt = $this->db->prepare("SELECT * FROM favorites WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
