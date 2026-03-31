<?php
require_once 'init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty(trim($_POST['email'] ?? ''))) {
    header('Location: index.php');
    exit;
}
$email = trim($_POST['email']);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['newsletter_error'] = 'Invalid email address.';
} else {
    try {
        $db = getDB();
        $stmt = $db->prepare('INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)');
        $stmt->execute([$email]);
        $_SESSION['newsletter_success'] = 'Thank you for subscribing! Get 10% off on your first purchase when you create an account and place an order.';
    } catch (Exception $e) {
        $_SESSION['newsletter_error'] = 'Something went wrong. Please try again.';
    }
}
header('Location: index.php');
exit;
