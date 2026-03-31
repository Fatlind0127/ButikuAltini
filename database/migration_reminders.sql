-- Migration: Email reminders tracking
-- Run for existing installations

USE altinbutiku;

-- Orders: track when reminders were sent
ALTER TABLE orders 
ADD COLUMN last_reminder_10d_at TIMESTAMP NULL DEFAULT NULL AFTER order_type,
ADD COLUMN last_reminder_14d_at TIMESTAMP NULL DEFAULT NULL AFTER last_reminder_10d_at;

-- Schedule tracking for weekly emails
CREATE TABLE IF NOT EXISTS email_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    schedule_type VARCHAR(50) NOT NULL UNIQUE,
    last_run_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT IGNORE INTO email_schedule (schedule_type) VALUES 
('reminder_10d'), ('reminder_14d'), ('weekly_new_products');
