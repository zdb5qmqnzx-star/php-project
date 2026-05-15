<?php
require_once __DIR__ . '/Database.php';

class Reservation {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO reservations (user_id, item_type, item_id, item_name, check_in, check_out, guests, total_price, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['user_id'],
            $data['item_type'],
            $data['item_id'],
            $data['item_name'] ?? null,
            $data['check_in'] ?? null,
            $data['check_out'] ?? null,
            $data['guests'] ?? 1,
            $data['total_price'],
            $data['status'] ?? 'pending'
        ]);
    }
    
    public function getUserReservations($userId) {
        $stmt = $this->db->prepare("
            SELECT * FROM reservations 
            WHERE user_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
    
    public function getAll() {
        return $this->db->query("SELECT * FROM reservations ORDER BY created_at DESC")->fetchAll();
    }
    
    public function getStats() {
        $stmt = $this->db->query("
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(total_price) as revenue
            FROM reservations
        ");
        return $stmt->fetch();
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM reservations WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
