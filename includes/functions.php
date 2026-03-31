<?php
/**
 * Helper functions - AltinButiku
 */

require_once CONFIG_PATH . '/database.php';

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: ' . STORE_URL . '/login.php');
        exit;
    }
}

function requireAdmin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: ' . ADMIN_URL . '/login.php');
        exit;
    }
    if (!isAdmin()) {
        header('Location: ' . STORE_URL . '/index.php');
        exit;
    }
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    $db = getDB();
    $stmt = $db->prepare('SELECT id, email, full_name, phone, role, email_verified_at FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function isEmailVerified() {
    $u = getCurrentUser();
    return $u && ($u['role'] === 'admin' || !empty($u['email_verified_at']));
}

function requireVerifiedUser() {
    requireLogin();
    if (!isEmailVerified()) {
        $_SESSION['verify_required'] = true;
        header('Location: ' . STORE_URL . '/verify-required.php');
        exit;
    }
}

function getProductSizes($product) {
    $s = $product['sizes'] ?? 'S,M,L,XL';
    return array_map('trim', explode(',', $s));
}

function getProductColors($product) {
    $c = $product['colors'] ?? 'Black,White,Navy,Grey,Blue,Light Blue,Green,Dark Green,Red,Brown';
    return array_map('trim', explode(',', $c));
}

function getProductVariants($productId) {
    $db = getDB();
    $stmt = $db->prepare('SELECT size, color, quantity FROM product_variants WHERE product_id = ?');
    $stmt->execute([$productId]);
    $rows = $stmt->fetchAll();
    $out = [];
    foreach ($rows as $r) $out[$r['size'] . '|' . $r['color']] = (int)$r['quantity'];
    return $out;
}

function getVariantStock($productId, $size, $color) {
    $db = getDB();
    $stmt = $db->prepare('SELECT quantity FROM product_variants WHERE product_id = ? AND size = ? AND color = ?');
    $stmt->execute([$productId, $size, $color]);
    $row = $stmt->fetch();
    return $row ? (int)$row['quantity'] : null;
}

function hasVariantStock($productId) {
    $db = getDB();
    $stmt = $db->prepare('SELECT 1 FROM product_variants WHERE product_id = ? LIMIT 1');
    $stmt->execute([$productId]);
    return (bool)$stmt->fetch();
}

function getProductAvailableStock($product, $size = null, $color = null) {
    if (hasVariantStock($product['id'])) {
        if ($size !== null && $color !== null) return getVariantStock($product['id'], $size, $color);
        $variants = getProductVariants($product['id']);
        return array_sum($variants);
    }
    return (int)($product['stock'] ?? 0);
}

function getAvailableSizeColorOptions($product) {
    $sizes = getProductSizes($product);
    $colors = getProductColors($product);
    if (!hasVariantStock($product['id'])) {
        return ['sizes' => $sizes, 'colors' => $colors, 'available' => []];
    }
    $variants = getProductVariants($product['id']);
    $available = [];
    foreach ($sizes as $s) {
        foreach ($colors as $c) {
            $key = $s . '|' . $c;
            if (isset($variants[$key]) && $variants[$key] > 0) $available[$key] = $variants[$key];
        }
    }
    $hasStockSizes = array_unique(array_map(function($k) { return explode('|', $k)[0]; }, array_keys($available)));
    $hasStockColors = array_unique(array_map(function($k) { return explode('|', $k)[1]; }, array_keys($available)));
    return [
        'sizes' => array_values(array_intersect($sizes, $hasStockSizes)),
        'colors' => array_values(array_intersect($colors, $hasStockColors)),
        'available' => $available
    ];
}

function saveProductVariants($productId, $variants) {
    $db = getDB();
    $db->exec('DELETE FROM product_variants WHERE product_id = ' . (int)$productId);
    if (empty($variants)) return true;
    $stmt = $db->prepare('INSERT INTO product_variants (product_id, size, color, quantity) VALUES (?, ?, ?, ?)');
    foreach ($variants as $k => $qty) {
        $parts = explode('|', $k, 2);
        if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') {
            $stmt->execute([$productId, $parts[0], $parts[1], max(0, (int)$qty)]);
        }
    }
    return true;
}

function loginUser($userId, $email, $role) {
    $_SESSION['user_id'] = $userId;
    $_SESSION['email'] = $email;
    $_SESSION['role'] = $role;
}

function logoutUser() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function getCategories() {
    $db = getDB();
    $stmt = $db->query('SELECT * FROM categories ORDER BY display_order, name');
    return $stmt->fetchAll();
}

function getCategoryById($id) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getCategoryProductCount($categoryId) {
    $db = getDB();
    $stmt = $db->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
    $stmt->execute([$categoryId]);
    return (int)$stmt->fetchColumn();
}

function createCategory($data) {
    $db = getDB();
    $slug = (!empty(trim($data['slug'] ?? ''))) ? trim($data['slug']) : slugify($data['name']);
    $stmt = $db->prepare('SELECT id FROM categories WHERE slug = ?');
    $stmt->execute([$slug]);
    if ($stmt->fetch()) $slug .= '-' . substr(uniqid(), -4);
    $stmt = $db->prepare('INSERT INTO categories (name, slug, image, display_order) VALUES (?, ?, ?, ?)');
    return $stmt->execute([
        trim($data['name'] ?? ''),
        $slug,
        trim($data['image'] ?? '') ?: null,
        (int)($data['display_order'] ?? 0)
    ]) ? $db->lastInsertId() : false;
}

function updateCategory($id, $data) {
    $db = getDB();
    $slug = (!empty(trim($data['slug'] ?? ''))) ? trim($data['slug']) : slugify($data['name']);
    $stmt = $db->prepare('UPDATE categories SET name=?, slug=?, image=?, display_order=? WHERE id=?');
    return $stmt->execute([
        trim($data['name'] ?? ''),
        $slug,
        trim($data['image'] ?? '') ?: null,
        (int)($data['display_order'] ?? 0),
        $id
    ]);
}

function deleteCategory($id) {
    $db = getDB();
    $stmt = $db->prepare('UPDATE products SET category_id = NULL WHERE category_id = ?');
    $stmt->execute([$id]);
    $stmt = $db->prepare('DELETE FROM categories WHERE id = ?');
    return $stmt->execute([$id]);
}

function getProducts($limit = 12, $categoryId = null, $status = 'active') {
    $db = getDB();
    $sql = 'SELECT p.*, c.name as category_name FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE 1=1';
    $params = [];
    if ($status !== null) {
        $sql .= ' AND p.status = ?';
        $params[] = $status;
    }
    if ($categoryId) {
        $sql .= ' AND p.category_id = ?';
        $params[] = $categoryId;
    }
    $sql .= ' ORDER BY p.created_at DESC LIMIT ' . (int)$limit;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getProductById($id) {
    $db = getDB();
    $stmt = $db->prepare('SELECT p.*, c.name as category_name FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getProductBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare('SELECT p.*, c.name as category_name FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.slug = ? AND p.status = "active"');
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function formatPrice($price) {
    return '€' . number_format((float)$price, 2);
}

function getProductPrice($product) {
    return ($product['sale_price'] && $product['sale_price'] < $product['price']) 
        ? $product['sale_price'] : $product['price'];
}

function getAdminStats() {
    $db = getDB();
    $stats = [];
    $stmt = $db->query('SELECT COUNT(*) FROM orders');
    $stats['orders'] = (int)$stmt->fetchColumn();
    $stmt = $db->query('SELECT COALESCE(SUM(total), 0) FROM orders WHERE status NOT IN ("cancelled")');
    $stats['revenue'] = (float)$stmt->fetchColumn();
    $stmt = $db->query('SELECT COUNT(*) FROM users WHERE role = "client"');
    $stats['users'] = (int)$stmt->fetchColumn();
    $stmt = $db->query('SELECT COUNT(*) FROM products');
    $stats['products'] = (int)$stmt->fetchColumn();
    return $stats;
}

function getRecentOrders($limit = 6) {
    $db = getDB();
    $stmt = $db->prepare('SELECT o.*, u.full_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT ?');
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

/* ---------- Shopping Cart (Session-based) ---------- */

function initCart() {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
}

function cartKey($productId, $size = '', $color = '') {
    return (int)$productId . '_' . ($size ?: '') . '_' . ($color ?: '');
}

function addToCart($productId, $qty = 1, $size = '', $color = '') {
    initCart();
    $product = getProductById($productId);
    if (!$product || $product['status'] !== 'active') return false;
    $opts = getAvailableSizeColorOptions($product);
    $sizes = $opts['sizes'];
    $colors = $opts['colors'];
    $size = in_array($size, $sizes) ? $size : ($sizes[0] ?? '');
    $color = in_array($color, $colors) ? $color : ($colors[0] ?? '');
    $price = getProductPrice($product);
    $stock = getProductAvailableStock($product, $size, $color);
    $maxQty = ($stock !== null && $stock > 0) ? min($qty, $stock) : (($stock === null) ? $qty : 0);
    if ($maxQty < 1) return false;

    $key = cartKey($productId, $size, $color);
    if (isset($_SESSION['cart'][$key])) {
        $current = $_SESSION['cart'][$key]['qty'];
        $newQty = $current + $maxQty;
        if ($stock !== null && $stock > 0) $newQty = min($newQty, $stock);
        $_SESSION['cart'][$key]['qty'] = $newQty;
    } else {
        $_SESSION['cart'][$key] = [
            'product_id' => (int)$productId,
            'name' => $product['name'],
            'price' => (float)$price,
            'image' => $product['image'] ?? null,
            'qty' => $maxQty,
            'size' => $size,
            'color' => $color
        ];
    }
    return true;
}

function updateCartItem($productId, $qty, $size = '', $color = '') {
    initCart();
    $key = cartKey($productId, $size, $color);
    if ($qty <= 0) {
        removeFromCart($productId, $size, $color);
        return true;
    }
    $targetKey = isset($_SESSION['cart'][$key]) ? $key : (int)$productId;
    if (isset($_SESSION['cart'][$targetKey])) {
        $product = getProductById($productId);
        $stock = getProductAvailableStock($product, $size, $color);
        $maxQty = ($stock !== null && $stock > 0) ? min($qty, $stock) : (($stock === null) ? $qty : 0);
        $_SESSION['cart'][$targetKey]['qty'] = $maxQty;
        return true;
    }
    return false;
}

function removeFromCart($productId, $size = '', $color = '') {
    initCart();
    $key = cartKey($productId, $size, $color);
    if (isset($_SESSION['cart'][$key])) {
        unset($_SESSION['cart'][$key]);
    } else {
        unset($_SESSION['cart'][(int)$productId]);
    }
}

function getCart() {
    initCart();
    return $_SESSION['cart'];
}

function getCartCount() {
    $cart = getCart();
    $count = 0;
    foreach ($cart as $item) $count += (int)$item['qty'];
    return $count;
}

function getCartTotal() {
    $cart = getCart();
    $total = 0;
    foreach ($cart as $item) $total += $item['price'] * $item['qty'];
    return $total;
}

/** Check if user qualifies for 10% newsletter first-purchase discount */
function hasNewsletterFirstPurchaseDiscount($userId, $email) {
    $db = getDB();
    $stmt = $db->prepare('SELECT COUNT(*) FROM orders WHERE user_id = ?');
    $stmt->execute([$userId]);
    if ((int)$stmt->fetchColumn() > 0) return false; // Already has orders
    $stmt = $db->prepare('SELECT 1 FROM newsletter_subscribers WHERE LOWER(email) = LOWER(?)');
    $stmt->execute([trim($email)]);
    return (bool)$stmt->fetch();
}

function clearCart() {
    $_SESSION['cart'] = [];
}

function generateOrderNumber() {
    return 'AB' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

function createOrderFromCart($userId, $pickupDate, $notes = '', $orderTotal = null) {
    $cart = getCart();
    if (empty($cart)) return null;
    $total = $orderTotal !== null ? (float)$orderTotal : getCartTotal();
    $orderNumber = generateOrderNumber();
    $db = getDB();
    $db->beginTransaction();
    try {
        $stmt = $db->prepare('INSERT INTO orders (user_id, order_number, total, status, pickup_date, order_type, notes) VALUES (?, ?, ?, "pending", ?, "reservation", ?)');
        $stmt->execute([$userId, $orderNumber, $total, $pickupDate ?: null, $notes]);
        $orderId = $db->lastInsertId();
        $stmt = $db->prepare('INSERT INTO order_items (order_id, product_id, product_name, size, color, quantity, price, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($cart as $item) {
            $lineTotal = $item['price'] * $item['qty'];
            $stmt->execute([
                $orderId,
                $item['product_id'],
                $item['name'],
                $item['size'] ?? null,
                $item['color'] ?? null,
                $item['qty'],
                $item['price'],
                $lineTotal
            ]);
        }
        $db->commit();
        clearCart();
        return ['id' => $orderId, 'order_number' => $orderNumber];
    } catch (Exception $e) {
        $db->rollBack();
        return null;
    }
}

function getOrderById($id) {
    $db = getDB();
    $stmt = $db->prepare('SELECT o.*, u.full_name, u.email, u.phone FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getOrderByNumber($orderNumber) {
    $db = getDB();
    $stmt = $db->prepare('SELECT o.*, u.full_name, u.email, u.phone FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.order_number = ?');
    $stmt->execute([$orderNumber]);
    return $stmt->fetch();
}

function getOrderItems($orderId) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM order_items WHERE order_id = ?');
    $stmt->execute([$orderId]);
    return $stmt->fetchAll();
}

function getAdminOrders($searchOrderNumber = null, $limit = 200) {
    $db = getDB();
    $sql = 'SELECT o.*, u.full_name, u.email FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE 1=1';
    $params = [];
    if ($searchOrderNumber) {
        $sql .= ' AND o.order_number LIKE ?';
        $params[] = '%' . trim($searchOrderNumber) . '%';
    }
    $sql .= ' ORDER BY o.created_at DESC LIMIT ' . (int)$limit;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function updateOrder($id, $data) {
    $db = getDB();
    $stmt = $db->prepare('UPDATE orders SET status=?, pickup_date=?, notes=?, shipping_address=?, shipping_city=?, shipping_country=?, shipping_postcode=? WHERE id=?');
    return $stmt->execute([
        $data['status'] ?? 'pending',
        $data['pickup_date'] ?: null,
        $data['notes'] ?? null,
        $data['shipping_address'] ?? null,
        $data['shipping_city'] ?? null,
        $data['shipping_country'] ?? null,
        $data['shipping_postcode'] ?? null,
        $id
    ]);
}

function deleteOrder($id) {
    $db = getDB();
    $stmt = $db->prepare('DELETE FROM orders WHERE id = ?');
    return $stmt->execute([$id]);
}

function getAdminProducts() {
    $db = getDB();
    $stmt = $db->query('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC');
    return $stmt->fetchAll();
}

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    return strtolower($text) ?: 'product-' . uniqid();
}

function createProduct($data) {
    $db = getDB();
    $slug = (!empty(trim($data['slug'] ?? ''))) ? trim($data['slug']) : slugify($data['name']);
    $stmt = $db->prepare('SELECT id FROM products WHERE slug = ?');
    $stmt->execute([$slug]);
    if ($stmt->fetch()) $slug .= '-' . substr(uniqid(), -4);
    $stmt = $db->prepare('INSERT INTO products (category_id, name, slug, description, short_description, price, sale_price, image, stock, sizes, colors, status, label) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
    return $stmt->execute([
        $data['category_id'] ?: null,
        $data['name'],
        $slug,
        $data['description'] ?? null,
        $data['short_description'] ?? null,
        $data['price'],
        $data['sale_price'] ?: null,
        $data['image'] ?? null,
        (int)($data['stock'] ?? 0),
        $data['sizes'] ?? 'S,M,L,XL',
        $data['colors'] ?? 'Black,White,Navy,Grey,Blue,Light Blue,Green,Dark Green,Red,Brown',
        $data['status'] ?? 'active',
        $data['label'] ?? 'none'
    ]) ? $db->lastInsertId() : false;
}

function updateProduct($id, $data) {
    $db = getDB();
    $stmt = $db->prepare('UPDATE products SET category_id=?, name=?, slug=?, description=?, short_description=?, price=?, sale_price=?, image=?, stock=?, sizes=?, colors=?, status=?, label=? WHERE id=?');
    $slug = (!empty(trim($data['slug'] ?? ''))) ? trim($data['slug']) : slugify($data['name']);
    return $stmt->execute([
        $data['category_id'] ?: null,
        $data['name'],
        $slug,
        $data['description'] ?? null,
        $data['short_description'] ?? null,
        $data['price'],
        $data['sale_price'] ?: null,
        $data['image'] ?? null,
        (int)($data['stock'] ?? 0),
        $data['sizes'] ?? 'S,M,L,XL',
        $data['colors'] ?? 'Black,White,Navy,Grey,Blue,Light Blue,Green,Dark Green,Red,Brown',
        $data['status'] ?? 'active',
        $data['label'] ?? 'none',
        $id
    ]);
}

function deleteProduct($id) {
    $db = getDB();
    $stmt = $db->prepare('DELETE FROM products WHERE id = ?');
    return $stmt->execute([$id]);
}

// Admin user management
function getAdminUsers($search = null, $roleFilter = null, $statusFilter = null, $limit = 200) {
    $db = getDB();
    $sql = 'SELECT id, email, full_name, phone, role, is_active, email_verified_at, created_at FROM users WHERE 1=1';
    $params = [];
    if ($search) {
        $sql .= ' AND (email LIKE ? OR full_name LIKE ? OR phone LIKE ?)';
        $term = '%' . trim($search) . '%';
        $params = array_merge($params, [$term, $term, $term]);
    }
    if ($roleFilter === 'client') {
        $sql .= ' AND role = "client"';
    } elseif ($roleFilter === 'admin') {
        $sql .= ' AND role = "admin"';
    }
    if ($statusFilter === 'active') {
        $sql .= ' AND is_active = 1';
    } elseif ($statusFilter === 'banned') {
        $sql .= ' AND is_active = 0';
    }
    $sql .= ' ORDER BY created_at DESC LIMIT ' . (int)$limit;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getUserById($id) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getOrdersByUserId($userId) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Client profile - update own name, phone (no email/password)
function updateClientProfile($userId, $data) {
    $db = getDB();
    $stmt = $db->prepare('UPDATE users SET full_name=?, phone=? WHERE id=?');
    return $stmt->execute([
        trim($data['full_name'] ?? ''),
        trim($data['phone'] ?? '') ?: null,
        $userId
    ]);
}

function generateVerificationCode() {
    return str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

// Request email change: send 6-digit code to NEW email
function requestEmailChangeCode($userId, $newEmail) {
    $newEmail = trim(strtolower($newEmail));
    if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) return ['ok' => false, 'msg' => 'Invalid email.'];
    $db = getDB();
    $stmt = $db->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
    $stmt->execute([$newEmail, $userId]);
    if ($stmt->fetch()) return ['ok' => false, 'msg' => 'That email is already in use.'];
    $code = generateVerificationCode();
    $expires = date('Y-m-d H:i:s', time() + 900); // 15 min
    $stmt = $db->prepare('UPDATE users SET verification_code=?, verification_code_expires=?, pending_email=? WHERE id=?');
    $stmt->execute([$code, $expires, $newEmail, $userId]);
    require_once INCLUDES_PATH . '/mail.php';
    require_once INCLUDES_PATH . '/email-templates.php';
    $body = templateVerificationCode($code, 'email change');
    if (!sendMail($newEmail, 'Your verification code - ' . SITE_NAME, $body)) {
        return ['ok' => false, 'msg' => 'Could not send email. Try again.'];
    }
    return ['ok' => true, 'msg' => 'Verification code sent to ' . e($newEmail)];
}

function confirmEmailChange($userId, $code) {
    $code = preg_replace('/\D/', '', $code);
    if (strlen($code) !== 6) return ['ok' => false, 'msg' => 'Invalid code.'];
    $db = getDB();
    $stmt = $db->prepare('SELECT pending_email, verification_code, verification_code_expires FROM users WHERE id=?');
    $stmt->execute([$userId]);
    $u = $stmt->fetch();
    if (!$u || !$u['pending_email']) return ['ok' => false, 'msg' => 'No pending email change.'];
    if ($u['verification_code'] !== $code) return ['ok' => false, 'msg' => 'Invalid code.'];
    if (strtotime($u['verification_code_expires']) < time()) return ['ok' => false, 'msg' => 'Code expired. Request a new one.'];
    $stmt = $db->prepare('UPDATE users SET email=?, verification_code=NULL, verification_code_expires=NULL, pending_email=NULL WHERE id=?');
    $stmt->execute([$u['pending_email'], $userId]);
    $_SESSION['email'] = $u['pending_email'];
    return ['ok' => true, 'msg' => 'Email updated successfully.'];
}

// Request password change: send 6-digit code to CURRENT email
function requestPasswordChangeCode($userId) {
    $db = getDB();
    $stmt = $db->prepare('SELECT email, full_name FROM users WHERE id=?');
    $stmt->execute([$userId]);
    $u = $stmt->fetch();
    if (!$u) return ['ok' => false, 'msg' => 'User not found.'];
    $code = generateVerificationCode();
    $expires = date('Y-m-d H:i:s', time() + 900);
    $stmt = $db->prepare('UPDATE users SET verification_code=?, verification_code_expires=?, pending_email=NULL WHERE id=?');
    $stmt->execute([$code, $expires, $userId]);
    require_once INCLUDES_PATH . '/mail.php';
    require_once INCLUDES_PATH . '/email-templates.php';
    $body = templateVerificationCode($code, 'password change');
    if (!sendMail($u['email'], 'Your verification code - ' . SITE_NAME, $body)) {
        return ['ok' => false, 'msg' => 'Could not send email. Try again.'];
    }
    return ['ok' => true, 'msg' => 'Verification code sent to your email.'];
}

function confirmPasswordChange($userId, $code, $newPassword) {
    $code = preg_replace('/\D/', '', $code);
    if (strlen($code) !== 6) return ['ok' => false, 'msg' => 'Invalid code.'];
    if (strlen($newPassword) < 6) return ['ok' => false, 'msg' => 'Password must be at least 6 characters.'];
    $db = getDB();
    $stmt = $db->prepare('SELECT verification_code, verification_code_expires FROM users WHERE id=?');
    $stmt->execute([$userId]);
    $u = $stmt->fetch();
    if (!$u) return ['ok' => false, 'msg' => 'User not found.'];
    if ($u['verification_code'] !== $code) return ['ok' => false, 'msg' => 'Invalid code.'];
    if (strtotime($u['verification_code_expires']) < time()) return ['ok' => false, 'msg' => 'Code expired. Request a new one.'];
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $db->prepare('UPDATE users SET password_hash=?, verification_code=NULL, verification_code_expires=NULL WHERE id=?');
    $stmt->execute([$hash, $userId]);
    return ['ok' => true, 'msg' => 'Password updated successfully.'];
}

function updateUser($id, $data) {
    $db = getDB();
    $stmt = $db->prepare('UPDATE users SET full_name=?, email=?, phone=?, role=?, is_active=? WHERE id=?');
    return $stmt->execute([
        $data['full_name'] ?? '',
        $data['email'] ?? '',
        $data['phone'] ?? null,
        $data['role'] ?? 'client',
        isset($data['is_active']) ? (int)(bool)$data['is_active'] : 1,
        $id
    ]);
}

function deleteUser($id) {
    if (isset($_SESSION['user_id']) && (int)$id === (int)$_SESSION['user_id']) {
        return false; // Cannot delete yourself
    }
    $db = getDB();
    $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
    return $stmt->execute([$id]);
}
