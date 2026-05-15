<?php
require_once __DIR__ . '/Database.php';

class Destination {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($filters = []) {
        $sql = "SELECT * FROM destinations WHERE 1=1";
        $params = [];
        
        if (!empty($filters['country'])) {
            $sql .= " AND country = ?";
            $params[] = $filters['country'];
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND avg_price <= ?";
            $params[] = $filters['max_price'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (name LIKE ? OR city LIKE ? OR country LIKE ?)";
            $search = '%' . $filters['search'] . '%';
            $params[] = $search;
            $params[] = $search;
            $params[] = $search;
        }
        
        $sql .= " ORDER BY rating DESC, name ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM destinations WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getFeatured($limit = 6) {
        $stmt = $this->db->query("SELECT * FROM destinations ORDER BY rating DESC LIMIT $limit");
        return $stmt->fetchAll();
    }
    
public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO destinations (name, country, city, description, image, climate, currency, avg_price, rating, map_link) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['name'],
            $data['country'],
            $data['city'],
            $data['description'] ?? '',
            $data['image'] ?? null,
            $data['climate'] ?? '',
            $data['currency'] ?? 'MAD',
            $data['avg_price'],
            $data['rating'] ?? 0,
            $data['map_link'] ?? ''
        ]);
    }
    
    public function update($id, $data) {
        $fields = ['name', 'country', 'city', 'description', 'image', 'climate', 'currency', 'avg_price', 'rating', 'map_link', 'latitude', 'longitude'];
        $updates = [];
        $values = [];
        
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $updates[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        
        $values[] = $id;
        $sql = "UPDATE destinations SET " . implode(', ', $updates) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM destinations WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
public function countAll() {
        return $this->db->query("SELECT COUNT(*) FROM destinations")->fetchColumn();
    }
    
    public function getStats($destinationId) {
        $stats = [
            'hotels_count' => 0,
            'hotels_avg_price' => 0,
            'restaurants_count' => 0,
            'restaurants_avg_price' => 0,
            'transports_count' => 0,
            'transports_avg_price' => 0,
            'activities_count' => 0,
            'activities_avg_price' => 0,
            'overall_avg_price' => 0,
            'overall_rating' => 0
        ];
        
        // Hotels
        $stmt = $this->db->prepare("SELECT COUNT(*) as count, AVG(price_per_night) as avg_price, AVG(rating) as avg_rating FROM hotels WHERE destination_id = ?");
        $stmt->execute([$destinationId]);
        $hotelStats = $stmt->fetch();
        if ($hotelStats) {
            $stats['hotels_count'] = (int)$hotelStats->count;
            $stats['hotels_avg_price'] = (float)$hotelStats->avg_price;
            $stats['overall_rating'] += (float)$hotelStats->avg_rating;
        }
        
        // Restaurants
        $stmt = $this->db->prepare("SELECT COUNT(*) as count, AVG(avg_price) as avg_price, AVG(rating) as avg_rating FROM restaurants WHERE destination_id = ?");
        $stmt->execute([$destinationId]);
        $restoStats = $stmt->fetch();
        if ($restoStats) {
            $stats['restaurants_count'] = (int)$restoStats->count;
            $stats['restaurants_avg_price'] = (float)$restoStats->avg_price;
            $stats['overall_rating'] += (float)$restoStats->avg_rating;
        }
        
        // Transports
        $stmt = $this->db->prepare("SELECT COUNT(*) as count, AVG(price) as avg_price, AVG(rating) as avg_rating FROM transports WHERE destination_id = ?");
        $stmt->execute([$destinationId]);
        $transportStats = $stmt->fetch();
        if ($transportStats) {
            $stats['transports_count'] = (int)$transportStats->count;
            $stats['transports_avg_price'] = (float)$transportStats->avg_price;
            $stats['overall_rating'] += (float)$transportStats->avg_rating;
        }
        
        // Activities
        $stmt = $this->db->prepare("SELECT COUNT(*) as count, AVG(price) as avg_price, AVG(rating) as avg_rating FROM activities WHERE destination_id = ?");
        $stmt->execute([$destinationId]);
        $activityStats = $stmt->fetch();
        if ($activityStats) {
            $stats['activities_count'] = (int)$activityStats->count;
            $stats['activities_avg_price'] = (float)$activityStats->avg_price;
            $stats['overall_rating'] += (float)$activityStats->avg_rating;
        }
        
        // Calculate overall average price (weighted by count)
        $totalCount = $stats['hotels_count'] + $stats['restaurants_count'] + $stats['transports_count'] + $stats['activities_count'];
        if ($totalCount > 0) {
            $totalPrice = ($stats['hotels_avg_price'] * $stats['hotels_count']) + 
                         ($stats['restaurants_avg_price'] * $stats['restaurants_count']) + 
                         ($stats['transports_avg_price'] * $stats['transports_count']) + 
                         ($stats['activities_avg_price'] * $stats['activities_count']);
            $stats['overall_avg_price'] = $totalPrice / $totalCount;
        }
        
        // Calculate overall rating (average of all ratings)
        $ratingsCount = 0;
        if ($stats['hotels_count'] > 0) $ratingsCount++;
        if ($stats['restaurants_count'] > 0) $ratingsCount++;
        if ($stats['transports_count'] > 0) $ratingsCount++;
        if ($stats['activities_count'] > 0) $ratingsCount++;
        
        if ($ratingsCount > 0) {
            $stats['overall_rating'] = $stats['overall_rating'] / $ratingsCount;
        }
        
        return $stats;
    }
}
