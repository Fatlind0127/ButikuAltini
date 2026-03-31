<?php
/**
 * Fix missing columns - open in browser: http://localhost/AltinButiku/fix-database.php
 * Uses same config as the web app.
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

header('Content-Type: text/html; charset=utf-8');

$db = getDB();
$fixed = [];

try {
    $cols = $db->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('email_verified_at', $cols)) {
        $db->exec("ALTER TABLE users ADD COLUMN email_verified_at TIMESTAMP NULL DEFAULT NULL AFTER role");
        $db->exec("UPDATE users SET email_verified_at = NOW() WHERE email_verified_at IS NULL");
        $fixed[] = 'email_verified_at';
    }
    
    if (!in_array('email_verification_token', $cols)) {
        $db->exec("ALTER TABLE users ADD COLUMN email_verification_token VARCHAR(64) NULL DEFAULT NULL AFTER email_verified_at");
        $fixed[] = 'email_verification_token';
    }
} catch (PDOException $e) {
    die('<p style="color:red">Error: ' . htmlspecialchars($e->getMessage()) . '</p>');
}

if (empty($fixed)) {
    echo '<p>Database OK. All required columns exist.</p>';
} else {
    echo '<p style="color:green">Fixed! Added: ' . implode(', ', $fixed) . '</p>';
}
echo '<p><a href="ButikuTini/register.php">Try Register</a> | <a href="ButikuTini/">Store</a></p>';
