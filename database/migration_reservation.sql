-- Migration: Reservation flow, email verification, size/color
-- Run this in phpMyAdmin or MySQL for EXISTING installations
-- (New installs: use the updated schema.sql)

USE altinbutiku;

-- Users: email verification
ALTER TABLE users 
ADD COLUMN email_verified_at TIMESTAMP NULL DEFAULT NULL AFTER role,
ADD COLUMN email_verification_token VARCHAR(64) NULL DEFAULT NULL AFTER email_verified_at;

-- Admin and existing users: mark as verified
UPDATE users SET email_verified_at = NOW() WHERE email_verified_at IS NULL;

-- Products: sizes and colors (comma-separated, e.g. "S,M,L,XL" and "Black,White,Navy")
ALTER TABLE products 
ADD COLUMN sizes VARCHAR(255) DEFAULT 'S,M,L,XL' AFTER stock,
ADD COLUMN colors VARCHAR(255) DEFAULT 'Black,White,Navy,Grey' AFTER sizes;

-- Orders: pickup date for reservation
ALTER TABLE orders 
ADD COLUMN pickup_date DATE NULL DEFAULT NULL AFTER notes,
ADD COLUMN order_type ENUM('reservation','sale') DEFAULT 'reservation' AFTER pickup_date;

-- Order items: size and color
ALTER TABLE order_items 
ADD COLUMN size VARCHAR(20) NULL DEFAULT NULL AFTER product_name,
ADD COLUMN color VARCHAR(50) NULL DEFAULT NULL AFTER size;
