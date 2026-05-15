<?php
require_once __DIR__ . '/Database.php';

class TripPlanner {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO trip_planner (user_id, destination_id, title, budget, duration, people, preferences, generated_plan, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['user_id'],
            $data['destination_id'],
            $data['title'] ?? 'Mon voyage',
            $data['budget'],
            $data['duration'],
            $data['people'] ?? 1,
            json_encode($data['preferences'] ?? []),
            json_encode($data['generated_plan'] ?? []),
            $data['status'] ?? 'draft'
        ]);
    }
    
    public function update($id, $data) {
        $fields = ['title', 'budget', 'duration', 'people', 'preferences', 'generated_plan', 'total_spent', 'status'];
        $updates = [];
        $values = [];
        
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $updates[] = "$field = ?";
                $values[] = is_array($data[$field]) ? json_encode($data[$field]) : $data[$field];
            }
        }
        
        $values[] = $id;
        $sql = "UPDATE trip_planner SET " . implode(', ', $updates) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }
    
    public function getUserTrips($userId) {
        $stmt = $this->db->prepare("
            SELECT tp.*, d.name as destination_name, d.city 
            FROM trip_planner tp
            LEFT JOIN destinations d ON tp.destination_id = d.id
            WHERE tp.user_id = ?
            ORDER BY tp.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT tp.*, d.name as destination_name, d.city 
            FROM trip_planner tp
            LEFT JOIN destinations d ON tp.destination_id = d.id
            WHERE tp.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getAll() {
        return $this->db->query("SELECT * FROM trip_planner ORDER BY created_at DESC")->fetchAll();
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM trip_planner WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
