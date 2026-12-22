-- PHP MySQL Contact Manager — MySQL schema
-- Run this once, e.g.:  mysql -u root -p < database.sql
-- or import it in phpMyAdmin (XAMPP).

CREATE DATABASE IF NOT EXISTS contact_manager
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE contact_manager;

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sample contacts (safe to delete)
INSERT IGNORE INTO contacts (name, email, phone, address) VALUES
    ('Aadhithan M', 'aadhithan0520@gmail.com', '+91 78249 94521', 'Coimbatore, Tamil Nadu'),
    ('Sample Contact', 'sample@example.com', '+91 90000 00000', 'Coimbatore');
