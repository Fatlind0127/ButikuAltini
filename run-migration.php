<?php
/**
 * Run database migrations - open in browser or: php run-migration.php
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$db = getDB();
$done = [];

try {
    // Check and add email_verified_at
    $cols = $db->query("SHOW COLUMNS FROM users LIKE 'email_verified_at'")->fetch();
    if (!$cols) {
        $db->exec("ALTER TABLE users ADD COLUMN email_verified_at TIMESTAMP NULL DEFAULT NULL AFTER role");
        $db->exec("UPDATE users SET email_verified_at = NOW() WHERE email_verified_at IS NULL");
        $done[] = 'users: email_verified_at';
    }
    // Add email_verification_token (try/catch in case column already exists)
    try {
        $db->exec("ALTER TABLE users ADD COLUMN email_verification_token VARCHAR(64) NULL DEFAULT NULL AFTER email_verified_at");
        $done[] = 'users: email_verification_token';
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column') === false) throw $e;
    }

    // Products: sizes, colors
    $cols = $db->query("SHOW COLUMNS FROM products LIKE 'sizes'")->fetch();
    if (!$cols) {
        $db->exec("ALTER TABLE products ADD COLUMN sizes VARCHAR(255) DEFAULT 'S,M,L,XL' AFTER stock");
        $db->exec("ALTER TABLE products ADD COLUMN colors VARCHAR(255) DEFAULT 'Black,White,Navy,Grey' AFTER sizes");
        $done[] = 'products: sizes, colors';
    }

    // Orders: pickup_date, order_type
    $cols = $db->query("SHOW COLUMNS FROM orders LIKE 'pickup_date'")->fetch();
    if (!$cols) {
        $db->exec("ALTER TABLE orders ADD COLUMN pickup_date DATE NULL DEFAULT NULL AFTER notes");
        $db->exec("ALTER TABLE orders ADD COLUMN order_type ENUM('reservation','sale') DEFAULT 'reservation' AFTER pickup_date");
        $done[] = 'orders: pickup_date, order_type';
    }

    // Order items: size, color
    $cols = $db->query("SHOW COLUMNS FROM order_items LIKE 'size'")->fetch();
    if (!$cols) {
        $db->exec("ALTER TABLE order_items ADD COLUMN size VARCHAR(20) NULL DEFAULT NULL AFTER product_name");
        $db->exec("ALTER TABLE order_items ADD COLUMN color VARCHAR(50) NULL DEFAULT NULL AFTER size");
        $done[] = 'order_items: size, color';
    }

    // Orders: reminder columns
    $cols = $db->query("SHOW COLUMNS FROM orders LIKE 'last_reminder_10d_at'")->fetch();
    if (!$cols) {
        $db->exec("ALTER TABLE orders ADD COLUMN last_reminder_10d_at TIMESTAMP NULL DEFAULT NULL");
        $db->exec("ALTER TABLE orders ADD COLUMN last_reminder_14d_at TIMESTAMP NULL DEFAULT NULL");
        $done[] = 'orders: last_reminder_10d_at, last_reminder_14d_at';
    }

    // Product variants (stock per size+color)
    $tables = $db->query("SHOW TABLES LIKE 'product_variants'")->fetch();
    if (!$tables) {
        $db->exec("CREATE TABLE product_variants (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT NOT NULL,
            size VARCHAR(50) NOT NULL,
            color VARCHAR(50) NOT NULL,
            quantity INT NOT NULL DEFAULT 0,
            UNIQUE KEY uk_product_size_color (product_id, size, color),
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        )");
        $done[] = 'product_variants table';
    }

    // Categories: T-Shirts, Hoodies, Jeans
    $stmt = $db->query("SELECT COUNT(*) FROM categories WHERE slug IN ('t-shirts', 'hoodies', 'jeans')");
    if ((int)$stmt->fetchColumn() < 3) {
        $cats = [['T-Shirts', 't-shirts', 1], ['Hoodies', 'hoodies', 2], ['Jeans', 'jeans', 3]];
        foreach ($cats as $c) {
            $db->prepare('INSERT IGNORE INTO categories (name, slug, display_order) VALUES (?, ?, ?)')->execute($c);
        }
        $done[] = 'categories: T-Shirts, Hoodies, Jeans';
    }
    // Remove old sample categories
    $deleted = $db->exec("DELETE FROM categories WHERE slug IN ('printed-t-shirts', 'mono-t-shirts', 'graphic-hoodies')");
    if ($deleted > 0) {
        $done[] = 'removed: printed-t-shirts, mono-t-shirts, graphic-hoodies';
    }

    // Users: verification code for email/password change
    $cols = $db->query("SHOW COLUMNS FROM users LIKE 'verification_code'")->fetch();
    if (!$cols) {
        $db->exec("ALTER TABLE users ADD COLUMN verification_code VARCHAR(6) NULL DEFAULT NULL AFTER email_verification_token");
        $db->exec("ALTER TABLE users ADD COLUMN verification_code_expires TIMESTAMP NULL DEFAULT NULL AFTER verification_code");
        $db->exec("ALTER TABLE users ADD COLUMN pending_email VARCHAR(255) NULL DEFAULT NULL AFTER verification_code_expires");
        $done[] = 'users: verification_code, verification_code_expires, pending_email';
    }

    // Email schedule table
    $tables = $db->query("SHOW TABLES LIKE 'email_schedule'")->fetch();
    if (!$tables) {
        $db->exec("CREATE TABLE email_schedule (id INT AUTO_INCREMENT PRIMARY KEY, schedule_type VARCHAR(50) NOT NULL UNIQUE, last_run_at TIMESTAMP NULL, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)");
        $db->exec("INSERT INTO email_schedule (schedule_type) VALUES ('reminder_10d'), ('reminder_14d'), ('weekly_new_products')");
        $done[] = 'email_schedule table';
    }

} catch (PDOException $e) {
    die('Migration error: ' . $e->getMessage());
}

if (empty($done)) {
    echo "Database is up to date. No changes needed.";
} else {
    echo "Migration complete! Added: " . implode(', ', $done);
}
echo "\n<a href='ButikuTini/'>Go to Store</a> | <a href='admin/'>Admin</a>";
