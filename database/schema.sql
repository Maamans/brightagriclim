-- ============================================================
-- AgriConnect SL - Full Setup (MySQL command line)
-- Run: mysql -u root -p < schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS agriconnect_sl
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE agriconnect_sl;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    district VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'farmer', 'buyer') NOT NULL DEFAULT 'farmer',
    status ENUM('pending', 'approved', 'rejected', 'suspended') NOT NULL DEFAULT 'pending',
    email_verified TINYINT(1) DEFAULT 0,
    account_notes TEXT DEFAULT NULL,
    warning_count INT DEFAULT 0,
    password_change_required TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Agricultural products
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

-- Market prices (admin managed)
CREATE TABLE IF NOT EXISTS market_prices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    current_price DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) DEFAULT 'kg',
    updated_by INT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Farming tips
CREATE TABLE IF NOT EXISTS farming_tips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category ENUM('crop_management', 'pest_control', 'irrigation', 'harvesting') NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Grant opportunities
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

-- Grant applications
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

-- Feedback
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

-- OTP storage table
CREATE TABLE IF NOT EXISTS email_otp (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    otp VARCHAR(6) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL DEFAULT NULL,
    used TINYINT(1) DEFAULT 0,
    INDEX idx_email (email),
    INDEX idx_otp (otp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password reset table
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL DEFAULT NULL,
    used TINYINT(1) DEFAULT 0,
    INDEX idx_email (email),
    INDEX idx_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin account
-- Email: admin@agriconnect.sl
-- Password: admin123
INSERT IGNORE INTO users (full_name, phone, district, email, password, role, status) VALUES
('System Administrator', '+23276000000', 'Western Area', 'admin@agriconnect.sl',
 '$2y$10$CjcsiCaXFzBoGo7Ht0THo.L6o11KHL4IvQITIAIC0Nib4NWR6Kh32', 'admin', 'approved');

-- Sample market prices
INSERT IGNORE INTO market_prices (product_name, current_price, unit) VALUES
('Rice', 8500.00, 'bag'),
('Cassava', 3500.00, 'kg'),
('Cocoa', 12000.00, 'kg'),
('Groundnut', 6000.00, 'kg'),
('Palm Oil', 4500.00, 'litre');

-- Sample farming tips
INSERT IGNORE INTO farming_tips (title, category, content) VALUES
('Rice Planting Season Guide', 'crop_management',
 'In Sierra Leone, rice planting is best done at the start of the rainy season (May-June). Use improved seed varieties and maintain proper spacing of 20cm between plants.'),
('Managing Fall Armyworm', 'pest_control',
 'Monitor crops weekly for worm damage. Use neem-based organic pesticides early in the morning. Remove and destroy heavily infested plants.'),
('Rainwater Harvesting', 'irrigation',
 'Build simple earth bunds to capture rainwater. Use mulching to retain soil moisture during dry spells in the harmattan season.'),
('Cassava Harvest Timing', 'harvesting',
 'Harvest cassava 8-12 months after planting when leaves turn yellow. Handle tubers carefully to avoid bruising which reduces market value.');

-- Sample grants
INSERT IGNORE INTO grants (title, description, deadline, eligibility) VALUES
('Smallholder Farmer Support Fund 2026',
 'Financial support for smallholder farmers to purchase seeds, tools, and fertilizers.',
 '2026-08-31', 'Registered farmers in Sierra Leone with less than 5 hectares of farmland.'),
('Youth in Agriculture Grant',
 'Support for young farmers aged 18-35 to start or expand agricultural businesses.',
 '2026-07-15', 'Sierra Leone citizens aged 18-35 engaged in farming activities.'),
('Women Farmers Empowerment Program',
 'Grants specifically for women-led farming cooperatives and individual farmers.',
 '2026-09-30', 'Women farmers or women-led agricultural groups in any district.');
