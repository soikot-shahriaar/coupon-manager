-- Coupon & Deal Manager CMS Database Setup
-- Run this script to create the required database and tables

-- Create database
CREATE DATABASE IF NOT EXISTS coupon_manager;
USE coupon_manager;

-- Create users table for admin authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create coupons table
CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    coupon_code VARCHAR(50) UNIQUE NOT NULL,
    discount_type ENUM('percentage', 'fixed') NOT NULL,
    discount_value DECIMAL(10,2) NOT NULL,
    minimum_amount DECIMAL(10,2) DEFAULT 0,
    usage_limit INT DEFAULT NULL,
    used_count INT DEFAULT 0,
    start_date DATE NOT NULL,
    expiry_date DATE NOT NULL,
    status ENUM('active', 'inactive', 'expired') DEFAULT 'active',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_coupon_code (coupon_code),
    INDEX idx_status (status),
    INDEX idx_expiry_date (expiry_date)
);

-- Create coupon_usage table to track individual coupon uses
CREATE TABLE IF NOT EXISTS coupon_usage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coupon_id INT NOT NULL,
    user_email VARCHAR(100),
    user_ip VARCHAR(45),
    used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE CASCADE,
    INDEX idx_coupon_id (coupon_id),
    INDEX idx_used_at (used_at)
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password_hash) VALUES 
('admin', 'admin@example.com', '$2y$10$iMgl1lFUxtipXpleoBy5SehcC8OlO9WuE1pL6KVsAeNqR.g8VZnf2');

-- Insert sample coupons
INSERT INTO coupons (title, description, coupon_code, discount_type, discount_value, minimum_amount, usage_limit, start_date, expiry_date, created_by) VALUES
('Welcome Discount', 'Get 20% off on your first purchase', 'WELCOME20', 'percentage', 20.00, 50.00, 100, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1),
('Summer Sale', 'Fixed $15 discount on orders above $100', 'SUMMER15', 'fixed', 15.00, 100.00, 50, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 15 DAY), 1),
('Flash Deal', 'Limited time 30% off everything', 'FLASH30', 'percentage', 30.00, 0.00, 25, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 1),
('Free Shipping', 'Get free shipping on any order', 'FREESHIP', 'fixed', 10.00, 25.00, NULL, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 60 DAY), 1),
('Expired Deal', 'This deal has expired', 'EXPIRED10', 'percentage', 10.00, 0.00, 100, DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 1);

-- Update expired coupons status
UPDATE coupons SET status = 'expired' WHERE expiry_date < CURDATE();

