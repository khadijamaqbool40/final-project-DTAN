CREATE DATABASE IF NOT EXISTS `sadaf_resort_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sadaf_resort_db`;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `services` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `icon` VARCHAR(100) DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_services_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rooms` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `room_name` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `capacity` INT UNSIGNED NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('available','booked','maintenance') NOT NULL DEFAULT 'available',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_rooms_status` (`status`),
  KEY `idx_rooms_price` (`price`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_gallery_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `contacts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `subject` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_contacts_status` (`status`),
  KEY `idx_contacts_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admins` (`name`, `email`, `password`) VALUES
('Admin User', 'admin@sadafresort.com', '$2y$10$3AYEaLQ0iUQqr6db4/2tlOFiKWYxD7O1J6eHd.8dpq0QUt9v16z9m');

INSERT INTO `services` (`title`, `description`, `icon`, `image`, `status`) VALUES
('Free Wi-Fi', 'Fast and reliable internet access for all guests across the property.', 'wifi', 'uploads/services/wifi.jpg', 'active'),
('Restaurant', 'Enjoy local and international dining in a relaxed coastal setting.', 'utensils', 'uploads/services/restaurant.jpg', 'active'),
('Room Service', 'Convenient and prompt in-room service for a comfortable stay.', 'concierge-bell', 'uploads/services/room-service.jpg', 'active'),
('Parking', 'Secure parking facility for guests arriving by car.', 'car', 'uploads/services/parking.jpg', 'active');

INSERT INTO `rooms` (`room_name`, `description`, `price`, `capacity`, `image`, `status`) VALUES
('Deluxe Room', 'Comfortable coastal room with modern furnishings and a peaceful atmosphere.', 12500.00, 2, 'uploads/rooms/deluxe-room.jpg', 'available'),
('Family Suite', 'Spacious family accommodation designed for comfort and quality time together.', 17500.00, 4, 'uploads/rooms/family-suite.jpg', 'available'),
('Premium Room', 'A stylish room option with added comfort for business and leisure travelers.', 15500.00, 3, 'uploads/rooms/premium-room.jpg', 'available'),
('Executive Room', 'Perfect for guests seeking a more refined and productive stay.', 19500.00, 2, 'uploads/rooms/executive-room.jpg', 'maintenance');

INSERT INTO `gallery` (`title`, `image`, `category`) VALUES
('Beachfront View', 'uploads/gallery/beachfront.jpg', 'Beach'),
('Resort Exterior', 'uploads/gallery/resort-exterior.jpg', 'Exterior'),
('Dining Experience', 'uploads/gallery/dining.jpg', 'Dining'),
('Family Stay', 'uploads/gallery/family-stay.jpg', 'Family');

INSERT INTO `contacts` (`name`, `email`, `phone`, `subject`, `message`, `status`) VALUES
('Aisha Khan', 'aisha.khan@example.com', '+923001234567', 'Room Booking Inquiry', 'I would like to book a deluxe room for two nights.', 'new'),
('Bilal Ahmed', 'bilal.ahmed@example.com', '+923002345678', 'Wedding Event Query', 'Do you offer family event or small gathering arrangements?', 'read'),
('Hina Qureshi', 'hina.qureshi@example.com', '+923003456789', 'Restaurant Reservation', 'Please share details about your restaurant timings and menu options.', 'replied');

-- Note: The admin password stored above is generated using password_hash('admin123', PASSWORD_DEFAULT)
-- and is intended for use with PHP authentication.
