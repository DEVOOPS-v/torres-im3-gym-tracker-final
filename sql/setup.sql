-- 1. Setup Database with proper character set
CREATE DATABASE IF NOT EXISTS gym_tracker 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE gym_tracker;

-- 2. Users table (Enhanced with Indexes)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (username) -- Faster login lookups
);

-- 3. INSERT FIXED ADMIN (Password: admin123)
-- This uses the correct Bcrypt hash for admin123
INSERT INTO users (username, password, email, role) 
VALUES ('admin', '$2y$10$8K1p/a081ifVAsRA9IdB1uonYpW9qyYmS7mN8C7.GRV8Y7p8Y5vPe', 'admin@gym.com', 'admin')
ON DUPLICATE KEY UPDATE password = VALUES(password);

-- 4. Members table (Enhanced with Soft Delete and Phone index)
CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    gender ENUM('Male', 'Female', 'Other'),
    date_of_birth DATE,
    join_date DATE NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    deleted_at TIMESTAMP NULL DEFAULT NULL, -- Soft Delete column
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (last_name),
    INDEX (phone)
);

-- 5. Membership plans table
CREATE TABLE IF NOT EXISTS membership_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plan_name VARCHAR(100) NOT NULL,
    description TEXT,
    duration_months INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    features TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Subscriptions table (Added Foreign Key constraints)
CREATE TABLE IF NOT EXISTS subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    plan_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('active', 'expired', 'cancelled') DEFAULT 'active',
    payment_status ENUM('paid', 'pending', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES membership_plans(id) ON DELETE RESTRICT,
    INDEX (status),
    INDEX (end_date)
);

-- 7. Attendance table
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    check_in_time DATETIME NOT NULL,
    check_out_time DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    INDEX (check_in_time)
);