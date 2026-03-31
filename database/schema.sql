-- AltinButiku Database Schema
-- Run this in phpMyAdmin or MySQL to create the database

CREATE DATABASE IF NOT EXISTS altinbutiku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE altinbutiku;

-- Users table (admin + clients share same table, role determines access)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    role ENUM('admin', 'client') DEFAULT 'client',
    email_verified_at TIMESTAMP NULL DEFAULT NULL,
    email_verification_token VARCHAR(64) NULL DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Categories for products
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    image VARCHAR(255) DEFAULT NULL,
    parent_id INT DEFAULT NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Products
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT DEFAULT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    description TEXT,
    short_description VARCHAR(500) DEFAULT NULL,
    price DECIMAL(10, 2) NOT NULL,
    sale_price DECIMAL(10, 2) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    stock INT DEFAULT 0,
    sizes VARCHAR(255) DEFAULT 'S,M,L,XL',
    colors VARCHAR(255) DEFAULT 'Black,White,Navy,Grey,Blue,Light Blue,Green,Dark Green,Red,Brown',
    status ENUM('active', 'draft', 'sold') DEFAULT 'active',
    label ENUM('none', 'new', 'sale', 'sold') DEFAULT 'none',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_slug (slug),
    INDEX idx_status (status),
    INDEX idx_category (category_id)
);

-- Orders
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    total DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    shipping_city VARCHAR(100) DEFAULT NULL,
    shipping_country VARCHAR(100) DEFAULT NULL,
    shipping_postcode VARCHAR(20) DEFAULT NULL,
    notes TEXT,
    pickup_date DATE DEFAULT NULL,
    order_type ENUM('reservation','sale') DEFAULT 'reservation',
    last_reminder_10d_at TIMESTAMP NULL DEFAULT NULL,
    last_reminder_14d_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
);

-- Order items
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    size VARCHAR(20) DEFAULT NULL,
    color VARCHAR(50) DEFAULT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

-- Email schedule tracking
CREATE TABLE IF NOT EXISTS email_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    schedule_type VARCHAR(50) NOT NULL UNIQUE,
    last_run_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
INSERT IGNORE INTO email_schedule (schedule_type) VALUES ('reminder_10d'), ('reminder_14d'), ('weekly_new_products');

-- Newsletter subscribers
CREATE TABLE newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin
-- Email: admin@altinbutiku.com  |  Password: password
-- CHANGE THIS PASSWORD after first login!
INSERT INTO users (email, password_hash, full_name, role) VALUES
('admin@altinbutiku.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');

-- Sample categories
INSERT INTO categories (name, slug, display_order) VALUES
('T-Shirts', 't-shirts', 1),
('Hoodies', 'hoodies', 2),
('Jeans', 'jeans', 3);

-- Sample products (using placeholder images - add real images to images/ folder)
INSERT INTO products (category_id, name, slug, short_description, price, sale_price, image, stock, status, label) VALUES
(1, 'Seven Zero Five', 'seven-zero-five', 'High quality printed design', 40.00, NULL, 'item1.jpg', 50, 'active', 'none'),
(1, 'Street Style Tee', 'street-style-tee', 'Urban street wear', 40.00, 32.00, 'item2.jpg', 30, 'active', 'new'),
(2, 'Classic Mono Black', 'classic-mono-black', 'Minimalist black t-shirt', 40.00, NULL, 'item3.jpg', 25, 'active', 'sale'),
(2, 'Basic White', 'basic-white', 'Essential white tee', 40.00, NULL, 'item4.jpg', 0, 'active', 'sold'),
(3, 'Graphic Hoodie Grey', 'graphic-hoodie-grey', 'Cozy graphic hoodie', 80.00, NULL, 'item1.jpg', 20, 'active', 'none'),
(3, 'Urban Hoodie', 'urban-hoodie', 'Street style hoodie', 80.00, 65.00, 'item2.jpg', 15, 'active', 'sale');
