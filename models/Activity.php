<?php
require_once __DIR__ . '/Database.php';

class Activity {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($filters = []) {
        $sql = "SELECT a.*, d.name as destination_name, d.city 
                FROM activities a 
                LEFT JOIN destinations d ON a.destination_id = d.id 
                WHERE 1=1";
        $params = [];
        
        if (!empty($filters['destination_id'])) {
            $sql .= " AND a.destination_id = ?";
            $params[] = $filters['destination_id'];
        }
        if (!empty($filters['category'])) {
            $sql .= " AND a.category = ?";
            $params[] = $filters['category'];
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND a.price <= ?";
            $params[] = $filters['max_price'];
        }
        
        $sql .= " ORDER BY a.price ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT a.*, d.name as destination_name, d.city 
            FROM activities a 
            LEFT JOIN destinations d ON a.destination_id = d.id 
            WHERE a.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getByDestination($destinationId) {
        $stmt = $this->db->prepare("
            SELECT * FROM activities 
            WHERE destination_id = ? 
            ORDER BY price ASC
        ");
        $stmt->execute([$destinationId]);
        return $stmt->fetchAll();
    }
    
    public function getCategories() {
        $stmt = $this->db->query("SELECT DISTINCT category FROM activities WHERE category IS NOT NULL ORDER BY category");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO activities (destination_id, name, category, price, duration, location, image, description) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['destination_id'],
            $data['name'],
            $data['category'],
            $data['price'],
            $data['duration'] ?? null,
            $data['location'] ?? null,
            $data['image'] ?? null,
            $data['description'] ?? null
        ]);
    }
    
    public function update($id, $data) {
        $fields = ['destination_id', 'name', 'category', 'price', 'duration', 'location', 'image', 'description'];
        $updates = [];
        $values = [];
        
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $updates[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        
        $values[] = $id;
        $sql = "UPDATE activities SET " . implode(', ', $updates) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM activities WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function countAll() {
        return $this->db->query("SELECT COUNT(*) FROM activities")->fetchColumn();
    }
}
