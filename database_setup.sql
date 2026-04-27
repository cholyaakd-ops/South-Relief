-- Database setup for South Sudan Relief website
-- Create database
CREATE DATABASE IF NOT EXISTS south_sudan_relief;
USE south_sudan_relief;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'donor') NOT NULL DEFAULT 'donor',
    phone VARCHAR(20),
    country VARCHAR(100),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_created_at (created_at)
);

-- Create donations table
CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('paypal', 'momo', 'credit_card', 'visa') NOT NULL,
    phone VARCHAR(20),
    card_number VARCHAR(20),
    expiry VARCHAR(5),
    transaction_id VARCHAR(255),
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at),
    INDEX idx_amount (amount)
);

-- Create admin_logs table for tracking admin activities
CREATE TABLE IF NOT EXISTS admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    action VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_admin_id (admin_id),
    INDEX idx_created_at (created_at)
);

-- Create donation_campaigns table for different relief campaigns
CREATE TABLE IF NOT EXISTS donation_campaigns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    target_amount DECIMAL(15, 2),
    current_amount DECIMAL(15, 2) DEFAULT 0,
    status ENUM('active', 'inactive', 'completed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status)
);

-- Insert sample campaign
INSERT INTO donation_campaigns (name, description, target_amount, status) 
VALUES ('South Sudan Flood Relief 2026', 'Emergency relief for flood-affected families in Juba, Bor, and Malakal', 50000, 'active');

-- Create settlements table for tracking payment processing
CREATE TABLE IF NOT EXISTS settlements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donation_id INT NOT NULL,
    settlement_amount DECIMAL(10, 2),
    settlement_date TIMESTAMP,
    payment_gateway VARCHAR(100),
    gateway_reference_id VARCHAR(255),
    status ENUM('pending', 'settled', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donation_id) REFERENCES donations(id) ON DELETE CASCADE,
    INDEX idx_donation_id (donation_id),
    INDEX idx_status (status)
);

-- Create admin users
-- Note: Replace 'hashed_password' with actual bcrypt hashed passwords in production
-- Password: admin@123
INSERT IGNORE INTO users (username, email, password_hash, role) 
VALUES (
    'admin_main',
    'admin@southsudanrelief.org',
    '$2y$10$yJVJlpKwLUblmLmfVVJ5vu2TZfXfYt8RqYZ3.0T5Yb8rg9Q8t5D.K',
    'admin'
);

-- Display success message
SELECT 'Database setup completed successfully!' as status;
