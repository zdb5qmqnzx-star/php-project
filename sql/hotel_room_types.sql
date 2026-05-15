-- Hotel Room Types Table
CREATE TABLE IF NOT EXISTS hotel_room_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id INT NOT NULL,
    room_type ENUM('simple', 'double', 'suite') NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    availability INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE,
    UNIQUE KEY unique_hotel_room_type (hotel_id, room_type)
);