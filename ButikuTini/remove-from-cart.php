<?php
require_once 'init.php';
requireVerifiedUser();
$productId = (int)($_GET['product_id'] ?? $_POST['product_id'] ?? 0);
$size = trim($_GET['size'] ?? $_POST['size'] ?? '');
$color = trim($_GET['color'] ?? $_POST['color'] ?? '');
if ($productId) removeFromCart($productId, $size, $color);
$redirect = (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], SITE_URL) === 0)
    ? $_SERVER['HTTP_REFERER'] : 'cart.php';
header('Location: ' . $redirect);
exit;
