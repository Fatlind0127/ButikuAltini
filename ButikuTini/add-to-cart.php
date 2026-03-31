<?php
require_once 'init.php';
requireVerifiedUser(); // Must be logged in and verified to add to cart
$productId = (int)($_POST['product_id'] ?? $_GET['product_id'] ?? 0);
$qty = max(1, (int)($_POST['quantity'] ?? $_GET['quantity'] ?? 1));
$size = trim($_POST['size'] ?? $_GET['size'] ?? '');
$color = trim($_POST['color'] ?? $_GET['color'] ?? '');

if ($productId && addToCart($productId, $qty, $size, $color)) {
    $_SESSION['cart_message'] = 'Product added to cart!';
} elseif ($productId) {
    $_SESSION['cart_error'] = 'Could not add product. It may be out of stock.';
}

$redirect = (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], SITE_URL) === 0)
    ? $_SERVER['HTTP_REFERER'] : (STORE_URL . '/shop.php');
header('Location: ' . $redirect);
exit;
