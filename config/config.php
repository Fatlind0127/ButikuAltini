<?php
/**
 * Site configuration - AltinButiku
 */

session_start();

define('SITE_NAME', 'Altin Butiku');
define('SITE_URL', 'http://localhost/AltinButiku');
define('STORE_URL', SITE_URL . '/ButikuTini');
define('ADMIN_URL', SITE_URL . '/admin');

// Reservation & contact - configure these for your shop
define('WHATSAPP_NUMBER', '38344123456'); // Country code + number, no + or 0 (e.g. Kosovo: 383)
define('SHOP_EMAIL', 'fatlindhamza19@gmail.com');

// Gmail SMTP for sending emails
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'fatlindhamza19@gmail.com');
define('SMTP_PASS', 'mhow kmtu jmsx wdza');
define('SMTP_FROM_NAME', 'Altin Butiku');

// Path helpers
define('ROOT_PATH', dirname(__DIR__));
define('CONFIG_PATH', ROOT_PATH . '/config');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
