<?php
require_once __DIR__ . '/Database.php';

class Notification {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($userId, $message) {
        $stmt = $this->db->prepare("
            INSERT INTO notifications (user_id, message) 
            VALUES (?, ?)
        ");
        return $stmt->execute([$userId, $message]);
    }
    
    public function getUserNotifications($userId) {
        $stmt = $this->db->prepare("
            SELECT * FROM notifications 
            WHERE user_id = ? 
            ORDER BY created_at DESC
            LIMIT 10
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    public function markAsRead($id) {
        $stmt = $this->db->prepare("
            UPDATE notifications SET is_read = TRUE WHERE id = ?
        ");
        return $stmt->execute([$id]);
    }
    
    public function markAllAsRead($userId) {
        $stmt = $this->db->prepare("
            UPDATE notifications SET is_read = TRUE WHERE user_id = ?
        ");
        return $stmt->execute([$userId]);
    }
    
    public function getUnreadCount($userId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM notifications 
            WHERE user_id = ? AND is_read = FALSE
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }
}
