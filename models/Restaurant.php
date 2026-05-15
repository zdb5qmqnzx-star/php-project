<?php
require_once __DIR__ . '/Database.php';

class Restaurant {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($filters = []) {
        $sql = "SELECT r.*, d.name as destination_name, d.city 
                FROM restaurants r 
                LEFT JOIN destinations d ON r.destination_id = d.id 
                WHERE 1=1";
        $params = [];
        
        if (!empty($filters['destination_id'])) {
            $sql .= " AND r.destination_id = ?";
            $params[] = $filters['destination_id'];
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND r.avg_price <= ?";
            $params[] = $filters['max_price'];
        }
        if (!empty($filters['specialty'])) {
            $sql .= " AND r.specialty LIKE ?";
            $params[] = '%' . $filters['specialty'] . '%';
        }
        
        $sql .= " ORDER BY r.rating DESC, r.avg_price ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT r.*, d.name as destination_name, d.city 
            FROM restaurants r 
            LEFT JOIN destinations d ON r.destination_id = d.id 
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getByDestination($destinationId) {
        $stmt = $this->db->prepare("
            SELECT * FROM restaurants 
            WHERE destination_id = ? 
            ORDER BY rating DESC, avg_price ASC
        ");
        $stmt->execute([$destinationId]);
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO restaurants (destination_id, name, specialty, avg_price, location, hours, image, rating, map_link) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['destination_id'],
            $data['name'],
            $data['specialty'],
            $data['avg_price'],
            $data['location'],
            $data['hours'] ?? null,
            $data['image'] ?? null,
            $data['rating'] ?? 0,
            $data['map_link'] ?? ''
        ]);
    }
    
    public function update($id, $data) {
        $fields = ['destination_id', 'name', 'specialty', 'avg_price', 'location', 'hours', 'image', 'rating', 'map_link'];
        $updates = [];
        $values = [];
        
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $updates[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        
        $values[] = $id;
        $sql = "UPDATE restaurants SET " . implode(', ', $updates) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM restaurants WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function countAll() {
        return $this->db->query("SELECT COUNT(*) FROM restaurants")->fetchColumn();
    }
}
