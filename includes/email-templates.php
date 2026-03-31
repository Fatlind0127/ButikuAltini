<?php
/**
 * HTML Email Templates - AltinButiku
 */

function emailBaseTemplate($content, $preheader = '') {
    return '<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<style>body{margin:0;font-family:\'Segoe UI\',Tahoma,Geneva,Verdana,sans-serif;background:#f5f5f5;padding:20px}
.wrapper{max-width:560px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08)}
.header{background:linear-gradient(135deg,#1a1a1a 0%,#333 100%);color:#fff;padding:28px 24px;text-align:center}
.header h1{margin:0;font-size:24px;font-weight:600;letter-spacing:1px}
.body{padding:32px 24px;color:#333;line-height:1.7;font-size:15px}
.body a{color:#1a1a1a;font-weight:600;text-decoration:none}
.body a:hover{text-decoration:underline}
.footer{padding:20px 24px;background:#f9f9f9;color:#888;font-size:12px;text-align:center;border-top:1px solid #eee}
.btn{display:inline-block;padding:14px 28px;background:#1a1a1a;color:#fff!important;text-decoration:none!important;border-radius:8px;font-weight:600;margin:16px 0}
.btn:hover{background:#333}
.product-grid{display:flex;flex-wrap:wrap;gap:16px;margin:20px 0}
.product-card{flex:1 1 140px;border:1px solid #eee;border-radius:8px;overflow:hidden;text-align:center}
.product-card img{width:100%;height:140px;object-fit:cover}
.product-card .info{padding:12px;font-size:13px}
.order-num{font-size:28px;font-weight:700;letter-spacing:2px;color:#1a1a1a;padding:16px;background:#f0f0f0;border-radius:8px;text-align:center;margin:16px 0}
</style></head><body><div class="wrapper">' . $content . '</div></body></html>';
}

function templateReminder10Days($customerName, $orderNumber, $pickupDate, $itemsHtml, $total) {
    $content = '<div class="header"><h1>ALTIN BUTIKU</h1><p style="margin:8px 0 0;opacity:0.9;font-size:14px">Your reservation reminder</p></div>
<div class="body">
<p>Hi ' . e($customerName) . ',</p>
<p>This is a friendly reminder that you have a <strong>reserved order</strong> waiting for you at our shop.</p>
<div class="order-num">#' . e($orderNumber) . '</div>
<p><strong>Pickup date:</strong> ' . e($pickupDate) . '</p>
' . $itemsHtml . '
<p><strong>Total:</strong> ' . e($total) . '</p>
<p>Come visit us to collect your items and pay in cash. We look forward to seeing you!</p>
<p>— The ' . SITE_NAME . ' Team</p>
</div>
<div class="footer">' . SITE_NAME . ' · Quality fashion for you</div>';
    return emailBaseTemplate($content);
}

function templateReminder14Days($customerName, $orderNumber, $itemsHtml, $total) {
    $content = '<div class="header"><h1>ALTIN BUTIKU</h1><p style="margin:8px 0 0;opacity:0.9;font-size:14px">We\'re waiting for you</p></div>
<div class="body">
<p>Hi ' . e($customerName) . ',</p>
<p>Your reserved items are still waiting for you! Don\'t forget to swing by our shop to pick them up.</p>
<div class="order-num">#' . e($orderNumber) . '</div>
' . $itemsHtml . '
<p><strong>Total:</strong> ' . e($total) . '</p>
<p>Pay in cash when you collect. See you soon!</p>
<p>— The ' . SITE_NAME . ' Team</p>
</div>
<div class="footer">' . SITE_NAME . '</div>';
    return emailBaseTemplate($content);
}

function templateWeeklyNewProducts($customerName, $productsHtml) {
    $content = '<div class="header"><h1>ALTIN BUTIKU</h1><p style="margin:8px 0 0;opacity:0.9;font-size:14px">✨ New arrivals this week</p></div>
<div class="body">
<p>Hi ' . e($customerName) . ',</p>
<p>Check out our <strong>latest models</strong> — fresh styles just added to the collection!</p>
<div class="product-grid">' . $productsHtml . '</div>
<p><a href="' . STORE_URL . '/shop.php" class="btn">Shop New Arrivals</a></p>
<p>Stay stylish!</p>
<p>— The ' . SITE_NAME . ' Team</p>
</div>
<div class="footer">' . SITE_NAME . ' · New styles every week</div>';
    return emailBaseTemplate($content);
}

function templateReservationConfirm($customerName, $orderNumber, $pickupDate, $itemsHtml, $total) {
    $content = '<div class="header"><h1>ALTIN BUTIKU</h1><p style="margin:8px 0 0;opacity:0.9;font-size:14px">Reservation confirmed ✓</p></div>
<div class="body">
<p>Hi ' . e($customerName) . ',</p>
<p>Your reservation is confirmed! Here are the details:</p>
<div class="order-num">#' . e($orderNumber) . '</div>
<p><strong>Pickup date:</strong> ' . e($pickupDate) . '</p>
' . $itemsHtml . '
<p><strong>Total:</strong> ' . e($total) . '</p>
<p>Please send us your order number via WhatsApp to confirm, then come pick up your items and pay in cash.</p>
<p>— The ' . SITE_NAME . ' Team</p>
</div>
<div class="footer">' . SITE_NAME . '</div>';
    return emailBaseTemplate($content);
}

/**
 * Email verification link - sent after register or resend
 */
function templateEmailVerification($name, $link) {
    $content = '<div class="header"><h1>ALTIN BUTIKU</h1><p style="margin:8px 0 0;opacity:0.9;font-size:14px">Verify your email</p></div>
<div class="body">
<p>Hi ' . e($name) . ',</p>
<p>Welcome to ' . SITE_NAME . '! Please verify your email address to activate your account and start placing reservations.</p>
<p style="text-align:center;margin:24px 0"><a href="' . e($link) . '" class="btn">Verify My Email</a></p>
<p class="small" style="color:#888">Or copy and paste this link into your browser:</p>
<p class="small" style="word-break:break-all;color:#666">' . e($link) . '</p>
<p style="margin-top:24px">This link will expire when you request a new verification email. If you didn\'t create an account, you can safely ignore this message.</p>
<p>— The ' . SITE_NAME . ' Team</p>
</div>
<div class="footer">' . SITE_NAME . ' · Quality fashion for you</div>';
    return emailBaseTemplate($content);
}

/**
 * Email sent after user successfully verifies their email
 */
function templateEmailVerifiedConfirmation($name) {
    $content = '<div class="header"><h1>ALTIN BUTIKU</h1><p style="margin:8px 0 0;opacity:0.9;font-size:14px">Email verified ✓</p></div>
<div class="body">
<p>Hi ' . e($name) . ',</p>
<p>Your email has been <strong>verified successfully</strong>. Your account is now fully active.</p>
<p>You can now sign in and place reservations for your favorite items. Browse our collection and reserve what you like — we look forward to seeing you at the shop!</p>
<p style="text-align:center;margin:24px 0"><a href="' . STORE_URL . '/login.php" class="btn">Sign In & Shop</a></p>
<p>— The ' . SITE_NAME . ' Team</p>
</div>
<div class="footer">' . SITE_NAME . ' · Quality fashion for you</div>';
    return emailBaseTemplate($content);
}

function templateVerificationCode($code, $purpose = 'verification') {
    $content = '<div class="header"><h1>ALTIN BUTIKU</h1><p style="margin:8px 0 0;opacity:0.9;font-size:14px">Your verification code</p></div>
<div class="body">
<p>You requested a ' . htmlspecialchars($purpose, ENT_QUOTES, 'UTF-8') . '. Use this 6-digit code:</p>
<div class="order-num" style="font-size:32px;letter-spacing:8px">' . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . '</div>
<p>This code expires in 15 minutes. If you did not request this, you can safely ignore this email.</p>
<p>— The ' . SITE_NAME . ' Team</p>
</div>
<div class="footer">' . SITE_NAME . '</div>';
    return emailBaseTemplate($content);
}

function templateContactMessage($senderName, $senderEmail, $messageText) {
    $content = '<div class="header"><h1>ALTIN BUTIKU</h1><p style="margin:8px 0 0;opacity:0.9;font-size:14px">New contact message</p></div>
<div class="body">
<p>You received a new message from the contact form.</p>
<p><strong>Name:</strong> ' . e($senderName) . '</p>
<p><strong>Email:</strong> <a href="mailto:' . e($senderEmail) . '">' . e($senderEmail) . '</a></p>
<p><strong>Message:</strong></p>
<div style="padding:14px;border:1px solid #e5e5e5;border-radius:8px;background:#fafafa;white-space:pre-wrap;">' . nl2br(e($messageText)) . '</div>
<p style="margin-top:20px;color:#666;font-size:13px;">Tip: reply directly to this email and it will go to the customer.</p>
</div>
<div class="footer">' . SITE_NAME . ' · Contact Inbox</div>';
    return emailBaseTemplate($content);
}

function templateAdminReminderNotify($ordersCount, $ordersList) {
    $content = '<div class="header"><h1>ALTIN BUTIKU</h1><p style="margin:8px 0 0;opacity:0.9;font-size:14px">Admin: Reservation reminders sent</p></div>
<div class="body">
<p>Reminder emails have been sent to <strong>' . (int)$ordersCount . '</strong> customer(s) about their pending reservations.</p>
' . $ordersList . '
</div>
<div class="footer">' . SITE_NAME . ' Admin</div>';
    return emailBaseTemplate($content);
}
