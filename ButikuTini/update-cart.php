<?php
require_once 'init.php';
requireVerifiedUser();
$productId = (int)($_POST['product_id'] ?? 0);
$qty = (int)($_POST['quantity'] ?? 0);
$size = trim($_POST['size'] ?? '');
$color = trim($_POST['color'] ?? '');
updateCartItem($productId, $qty, $size, $color);
header('Location: cart.php');
exit;
