-- Use the correct database
USE qcell_appraisal;

-- Add email_verified column to users table
ALTER TABLE users ADD COLUMN email_verified TINYINT(1) DEFAULT 0;

-- Create OTP storage table
CREATE TABLE IF NOT EXISTS email_otp (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    otp VARCHAR(6) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    used TINYINT(1) DEFAULT 0,
    INDEX idx_email (email),
    INDEX idx_otp (otp)
);
