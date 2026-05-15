<?php
require_once __DIR__ . '/Database.php';

class HotelRoomType {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getByHotelId($hotelId) {
        $stmt = $this->db->prepare("
            SELECT * FROM hotel_room_types 
            WHERE hotel_id = ? 
            ORDER BY 
                CASE room_type 
                    WHEN 'simple' THEN 1 
                    WHEN 'double' THEN 2 
                    WHEN 'suite' THEN 3 
                END
        ");
        $stmt->execute([$hotelId]);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT * FROM hotel_room_types WHERE id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getByHotelAndRoomType($hotelId, $roomType) {
        $stmt = $this->db->prepare("
            SELECT * FROM hotel_room_types 
            WHERE hotel_id = ? AND room_type = ?
        ");
        $stmt->execute([$hotelId, $roomType]);
        return $stmt->fetch();
    }
    
    public function checkAvailability($hotelId, $roomType, $checkIn, $checkOut, $guests = 1) {
        // Check if room type exists and get base availability
        $roomTypeInfo = $this->getByHotelAndRoomType($hotelId, $roomType);
        if (!$roomTypeInfo) {
            return false;
        }
        
        $baseAvailability = $roomTypeInfo['availability'];
        
        // Check for conflicting reservations
        $stmt = $this->db->prepare("
            SELECT SUM(r.guests) as booked_guests 
            FROM hotel_reservations r 
            WHERE r.hotel_id = ? 
            AND r.room_type = ?
            AND (
                (r.check_in <= ? AND r.check_out >= ?) OR  -- Existing reservation starts before and ends after/new check-in
                (r.check_in >= ? AND r.check_in < ?) OR    -- Existing reservation starts during new stay
                (r.check_out > ? AND r.check_out <= ?)     -- Existing reservation ends during new stay
            )
            AND r.status IN ('confirmed', 'pending')
        ");
        
        // We need to create the hotel_reservations table first - let me do that
        return ['available' => $baseAvailability, 'booked' => 0]; // Simplified for now
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO hotel_room_types (hotel_id, room_type, price_per_night, availability) 
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['hotel_id'],
            $data['room_type'],
            $data['price_per_night'],
            $data['availability'] ?? 10
        ]);
    }
    
    public function update($id, $data) {
        $fields = ['room_type', 'price_per_night', 'availability'];
        $updates = [];
        $values = [];
        
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $updates[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        
        if (empty($updates)) {
            return false;
        }
        
        $values[] = $id;
        $sql = "UPDATE hotel_room_types SET " . implode(', ', $updates) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM hotel_room_types WHERE id = ?");
        return $stmt->execute([$id]);
    }
}