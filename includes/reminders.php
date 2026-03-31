<?php
/**
 * Email Reminder Logic - AltinButiku
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/email-templates.php';

function getOrdersFor10DayReminder() {
    $db = getDB();
    $cutoff = date('Y-m-d H:i:s', strtotime('-10 days'));
    $stmt = $db->prepare('
        SELECT o.*, u.full_name, u.email FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        WHERE o.status = "pending" AND o.order_type = "reservation" AND o.user_id IS NOT NULL
        AND (o.last_reminder_10d_at IS NULL OR o.last_reminder_10d_at <= ?)
        AND o.created_at <= ?
    ');
    $stmt->execute([$cutoff, $cutoff]);
    return $stmt->fetchAll();
}

function getOrdersFor14DayReminder() {
    $db = getDB();
    $cutoff = date('Y-m-d H:i:s', strtotime('-14 days'));
    $stmt = $db->prepare('
        SELECT o.*, u.full_name, u.email FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        WHERE o.status = "pending" AND o.order_type = "reservation" AND o.user_id IS NOT NULL
        AND (o.last_reminder_14d_at IS NULL OR o.last_reminder_14d_at <= ?)
        AND o.created_at <= ?
    ');
    $stmt->execute([$cutoff, $cutoff]);
    return $stmt->fetchAll();
}

function getWeeklyEmailRecipients() {
    $db = getDB();
    $emails = [];
    $stmt = $db->query('SELECT DISTINCT u.email, u.full_name FROM users u INNER JOIN orders o ON o.user_id = u.id WHERE u.role = "client" AND u.email_verified_at IS NOT NULL');
    while ($r = $stmt->fetch()) $emails[] = $r;
    $stmt = $db->query('SELECT email FROM newsletter_subscribers');
    $seen = array_column($emails, 'email');
    while ($r = $stmt->fetch()) {
        if (!in_array($r['email'], $seen)) $emails[] = ['email' => $r['email'], 'full_name' => 'Valued Customer'];
    }
    return $emails;
}

function itemsToHtml($items) {
    $html = '<ul style="list-style:none;padding:0;margin:16px 0">';
    foreach ($items as $i) {
        $html .= '<li style="padding:8px 0;border-bottom:1px solid #eee">' . e($i['product_name']) . ' (' . e($i['size'] ?? '-') . '/' . e($i['color'] ?? '-') . ') × ' . (int)$i['quantity'] . ' — ' . formatPrice($i['total']) . '</li>';
    }
    $html .= '</ul>';
    return $html;
}

function runReminder10Days($dryRun = false) {
    $orders = getOrdersFor10DayReminder();
    $sent = 0;
    $list = [];
    foreach ($orders as $o) {
        if (empty($o['email'])) continue;
        $items = getOrderItems($o['id']);
        $pickupDate = $o['pickup_date'] ? date('l, F j, Y', strtotime($o['pickup_date'])) : 'To be confirmed';
        $body = templateReminder10Days($o['full_name'] ?? 'Customer', $o['order_number'], $pickupDate, itemsToHtml($items), formatPrice($o['total']));
        if (!$dryRun) {
            if (sendMail($o['email'], 'Reminder: Your reserved order #' . $o['order_number'] . ' - ' . SITE_NAME, $body)) {
                $sent++;
                $db = getDB();
                $db->prepare('UPDATE orders SET last_reminder_10d_at = NOW() WHERE id = ?')->execute([$o['id']]);
                $list[] = $o['order_number'] . ' — ' . $o['email'];
            }
        } else {
            $sent++;
            $list[] = $o['order_number'] . ' — ' . $o['email'] . ' (dry run)';
        }
    }
    if ($sent > 0 && !$dryRun && defined('SHOP_EMAIL')) {
        $adminBody = templateAdminReminderNotify($sent, '<ul><li>' . implode('</li><li>', array_map('e', $list)) . '</li></ul>');
        sendMail(SHOP_EMAIL, '[Admin] 10-day reminders sent to ' . $sent . ' customers - ' . SITE_NAME, $adminBody);
    }
    return ['count' => $sent, 'orders' => $list];
}

function runReminder14Days($dryRun = false) {
    $orders = getOrdersFor14DayReminder();
    $sent = 0;
    foreach ($orders as $o) {
        if (empty($o['email'])) continue;
        $items = getOrderItems($o['id']);
        $body = templateReminder14Days($o['full_name'] ?? 'Customer', $o['order_number'], itemsToHtml($items), formatPrice($o['total']));
        if (!$dryRun) {
            if (sendMail($o['email'], 'We\'re waiting for you! Order #' . $o['order_number'] . ' - ' . SITE_NAME, $body)) {
                $sent++;
                $db = getDB();
                $db->prepare('UPDATE orders SET last_reminder_14d_at = NOW() WHERE id = ?')->execute([$o['id']]);
            }
        } else {
            $sent++;
        }
    }
    return ['count' => $sent];
}

function runWeeklyNewProducts($dryRun = false) {
    $products = getProducts(6, null, 'active');
    $recipients = getWeeklyEmailRecipients();
    if (empty($products) || empty($recipients)) return ['count' => 0];
    $productsHtml = '';
    foreach ($products as $p) {
        $img = !empty($p['image']) ? (STORE_URL . '/images/' . $p['image']) : (STORE_URL . '/images/item1.jpg');
        $url = STORE_URL . '/product.php?id=' . $p['id'];
        $price = getProductPrice($p);
        $productsHtml .= '<div class="product-card"><a href="' . $url . '"><img src="' . $img . '" alt=""></a><div class="info"><strong>' . e($p['name']) . '</strong><br>' . formatPrice($price) . '</div></div>';
    }
    $sent = 0;
    foreach ($recipients as $r) {
        $body = templateWeeklyNewProducts($r['full_name'] ?? 'there', $productsHtml);
        if (!$dryRun) {
            if (sendMail($r['email'], '✨ New arrivals this week - ' . SITE_NAME, $body)) $sent++;
        } else {
            $sent++;
        }
    }
    if ($sent > 0 && !$dryRun) {
        try {
            $db = getDB();
            $stmt = $db->prepare('UPDATE email_schedule SET last_run_at = NOW() WHERE schedule_type = ?');
            $stmt->execute(['weekly_new_products']);
        } catch (Exception $e) { /* table might not exist yet */ }
    }
    return ['count' => $sent];
}
