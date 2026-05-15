<?php
require_once __DIR__ . '/Database.php';

class Hotel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($filters = []) {
        $sql = "SELECT h.*, d.name as destination_name, d.city 
                FROM hotels h 
                LEFT JOIN destinations d ON h.destination_id = d.id 
                WHERE 1=1";
        $params = [];
        
        if (!empty($filters['destination_id'])) {
            $sql .= " AND h.destination_id = ?";
            $params[] = $filters['destination_id'];
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND h.price_per_night <= ?";
            $params[] = $filters['max_price'];
        }
        if (!empty($filters['min_stars'])) {
            $sql .= " AND h.stars >= ?";
            $params[] = $filters['min_stars'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (h.name LIKE ? OR h.address LIKE ?)";
            $search = '%' . $filters['search'] . '%';
            $params[] = $search;
            $params[] = $search;
        }
        
        $sql .= " ORDER BY h.stars DESC, h.price_per_night ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT h.*, d.name as destination_name, d.city 
            FROM hotels h 
            LEFT JOIN destinations d ON h.destination_id = d.id 
            WHERE h.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getByDestination($destinationId) {
        $stmt = $this->db->prepare("
            SELECT * FROM hotels 
            WHERE destination_id = ? 
            ORDER BY stars DESC, price_per_night ASC
        ");
        $stmt->execute([$destinationId]);
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO hotels (destination_id, name, address, price_per_night, stars, image, description, services, availability, map_link) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['destination_id'],
            $data['name'],
            $data['address'],
            $data['price_per_night'],
            $data['stars'],
            $data['image'] ?? null,
            $data['description'],
            $data['services'] ?? '[]',
            $data['availability'] ?? 10,
            $data['map_link'] ?? ''
        ]);
    }
    
    public function update($id, $data) {
        $fields = ['destination_id', 'name', 'address', 'price_per_night', 'stars', 'image', 'description', 'services', 'availability', 'map_link'];
        $updates = [];
        $values = [];
        
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $updates[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        
        $values[] = $id;
        $sql = "UPDATE hotels SET " . implode(', ', $updates) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM hotels WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function countAll() {
        return $this->db->query("SELECT COUNT(*) FROM hotels")->fetchColumn();
    }
}
