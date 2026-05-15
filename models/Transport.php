<?php
require_once __DIR__ . '/Database.php';

class Transport {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($filters = []) {
        $sql = "SELECT t.*, d.name as destination_name, d.city 
                FROM transports t 
                LEFT JOIN destinations d ON t.destination_id = d.id 
                WHERE 1=1";
        $params = [];
        
        if (!empty($filters['destination_id'])) {
            $sql .= " AND t.destination_id = ?";
            $params[] = $filters['destination_id'];
        }
        if (!empty($filters['type'])) {
            $sql .= " AND t.type = ?";
            $params[] = $filters['type'];
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND t.price <= ?";
            $params[] = $filters['max_price'];
        }
        
        $sql .= " ORDER BY t.price ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT t.*, d.name as destination_name, d.city 
            FROM transports t 
            LEFT JOIN destinations d ON t.destination_id = d.id 
            WHERE t.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getByDestination($destinationId) {
        $stmt = $this->db->prepare("
            SELECT * FROM transports 
            WHERE destination_id = ? 
            ORDER BY price ASC
        ");
        $stmt->execute([$destinationId]);
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO transports (destination_id, type, price, departure_city, departure_time, arrival_time, arrival_city, company, availability, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['destination_id'],
            $data['type'],
            $data['price'],
            $data['departure_city'] ?? null,
            $data['departure_time'] ?? null,
            $data['arrival_time'] ?? null,
            $data['arrival_city'] ?? null,
            $data['company'],
            $data['availability'] ?? 20,
            $data['image'] ?? null
        ]);
    }
    
    public function update($id, $data) {
        $fields = ['destination_id', 'type', 'price', 'departure_city', 'departure_time', 'arrival_time', 'arrival_city', 'company', 'availability', 'image'];
        $updates = [];
        $values = [];
        
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $updates[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        
        $values[] = $id;
        $sql = "UPDATE transports SET " . implode(', ', $updates) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM transports WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function countAll() {
        return $this->db->query("SELECT COUNT(*) FROM transports")->fetchColumn();
    }
}
