CREATE DATABASE IF NOT EXISTS carpool_finder CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE carpool_finder;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 phone VARCHAR(30) DEFAULT NULL,
 password VARCHAR(255) NOT NULL,
 role ENUM('passenger','driver','admin') NOT NULL DEFAULT 'passenger',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE rides (
 id INT AUTO_INCREMENT PRIMARY KEY,
 driver_id INT NOT NULL,
 from_city VARCHAR(100) NOT NULL,
 to_city VARCHAR(100) NOT NULL,
 departure_at DATETIME NOT NULL,
 seats_total INT NOT NULL,
 seats_available INT NOT NULL,
 price DECIMAL(10,2) NOT NULL DEFAULT 0,
 notes TEXT DEFAULT NULL,
 status ENUM('active','cancelled','completed') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (driver_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX ride_search (from_city,to_city,departure_at,status)
);
CREATE TABLE bookings (
 id INT AUTO_INCREMENT PRIMARY KEY,
 ride_id INT NOT NULL,
 passenger_id INT NOT NULL,
 seats INT NOT NULL DEFAULT 1,
 status ENUM('confirmed','cancelled') NOT NULL DEFAULT 'confirmed',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (ride_id) REFERENCES rides(id) ON DELETE CASCADE,
 FOREIGN KEY (passenger_id) REFERENCES users(id) ON DELETE CASCADE,
 UNIQUE KEY one_booking_per_user (ride_id,passenger_id)
);
-- Optional: after registering your account, promote it to admin:
-- UPDATE users SET role='admin' WHERE email='your-email@example.com';
