-- ============================================================
-- AgriConnect SL - phpMyAdmin Import File
--
-- HOW TO IMPORT (follow these steps exactly):
-- 1. Open phpMyAdmin (http://localhost/phpmyadmin)
-- 2. Click "New" in the left sidebar
-- 3. Database name: agriconnect_sl
-- 4. Collation: utf8mb4_unicode_ci
-- 5. Click "Create"
-- 6. Click on "agriconnect_sl" in the left sidebar (IMPORTANT!)
-- 7. Click the "Import" tab
-- 8. Choose this file: import.sql
-- 9. Click "Go"
--
-- Do NOT paste into the SQL tab on the home page.
-- You must select the database first to avoid #1046 errors.
-- ============================================================

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    district VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'farmer', 'buyer') NOT NULL DEFAULT 'farmer',
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    farmer_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) DEFAULT 'kg',
    price DECIMAL(10,2) NOT NULL,
    location VARCHAR(100) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS market_prices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    current_price DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) DEFAULT 'kg',
    updated_by INT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS farming_tips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category ENUM('crop_management', 'pest_control', 'irrigation', 'harvesting') NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS grants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    deadline DATE NOT NULL,
    eligibility TEXT NOT NULL,
    posted_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS grant_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    grant_id INT NOT NULL,
    farmer_id INT NOT NULL,
    message TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (grant_id) REFERENCES grants(id) ON DELETE CASCADE,
    FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin: admin@agriconnect.sl / admin123
INSERT INTO users (full_name, phone, district, email, password, role, status) VALUES
('System Administrator', '+23276000000', 'Western Area', 'admin@agriconnect.sl',
 '$2y$10$CjcsiCaXFzBoGo7Ht0THo.L6o11KHL4IvQITIAIC0Nib4NWR6Kh32', 'admin', 'approved');

INSERT INTO market_prices (product_name, current_price, unit) VALUES
('Rice', 8500.00, 'bag'),
('Cassava', 3500.00, 'kg'),
('Cocoa', 12000.00, 'kg'),
('Groundnut', 6000.00, 'kg'),
('Palm Oil', 4500.00, 'litre');

INSERT INTO farming_tips (title, category, content) VALUES
('Rice Planting Season Guide', 'crop_management',
 'In Sierra Leone, rice planting is best done at the start of the rainy season (May-June). Use improved seed varieties and maintain proper spacing of 20cm between plants.'),
('Managing Fall Armyworm', 'pest_control',
 'Monitor crops weekly for worm damage. Use neem-based organic pesticides early in the morning. Remove and destroy heavily infested plants.'),
('Rainwater Harvesting', 'irrigation',
 'Build simple earth bunds to capture rainwater. Use mulching to retain soil moisture during dry spells in the harmattan season.'),
('Cassava Harvest Timing', 'harvesting',
 'Harvest cassava 8-12 months after planting when leaves turn yellow. Handle tubers carefully to avoid bruising which reduces market value.');

INSERT INTO grants (title, description, deadline, eligibility) VALUES
('Smallholder Farmer Support Fund 2026',
 'Financial support for smallholder farmers to purchase seeds, tools, and fertilizers.',
 '2026-08-31', 'Registered farmers in Sierra Leone with less than 5 hectares of farmland.'),
('Youth in Agriculture Grant',
 'Support for young farmers aged 18-35 to start or expand agricultural businesses.',
 '2026-07-15', 'Sierra Leone citizens aged 18-35 engaged in farming activities.'),
('Women Farmers Empowerment Program',
 'Grants specifically for women-led farming cooperatives and individual farmers.',
 '2026-09-30', 'Women farmers or women-led agricultural groups in any district.');
