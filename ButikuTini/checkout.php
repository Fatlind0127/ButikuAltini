<?php
require_once 'init.php';
require_once dirname(__DIR__) . '/includes/mail.php';
require_once dirname(__DIR__) . '/includes/email-templates.php';
requireVerifiedUser();
$cart = getCart();
if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$error = '';
$orderPlaced = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pickupDate = trim($_POST['pickup_date'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    
    if (empty($pickupDate)) {
        $error = 'Please select when you plan to pick up your order.';
    } else {
        $user = getCurrentUser();
        $subtotal = getCartTotal();
        $orderTotal = $subtotal;
        if (hasNewsletterFirstPurchaseDiscount($user['id'], $user['email'])) {
            $orderTotal = round($subtotal * 0.90, 2); // 10% off
        }
        $result = createOrderFromCart($user['id'], $pickupDate, $notes, $orderTotal);
        if ($result) {
            $order = getOrderByNumber($result['order_number']);
            $items = getOrderItems($order['id']);
            $pickupFormatted = date('l, F j, Y', strtotime($pickupDate));
            $itemsHtml = '<ul style="list-style:none;padding:0;margin:16px 0">';
            foreach ($items as $i) {
                $itemsHtml .= '<li style="padding:8px 0;border-bottom:1px solid #eee">' . e($i['product_name']) . ' (' . e($i['size'] ?? '-') . '/' . e($i['color'] ?? '-') . ') × ' . (int)$i['quantity'] . ' — ' . formatPrice($i['total']) . '</li>';
            }
            $itemsHtml .= '</ul>';
            $bodyHtml = templateReservationConfirm($user['full_name'], $result['order_number'], $pickupFormatted, $itemsHtml, formatPrice($order['total']));
            sendMail($user['email'], 'Reservation Confirmed #' . $result['order_number'] . ' - ' . SITE_NAME, $bodyHtml);
            $_SESSION['order_confirmation'] = $result['order_number'];
            header('Location: order-confirmation.php');
            exit;
        }
        $error = 'Could not create order. Please try again.';
    }
}

$user = getCurrentUser();
$subtotal = getCartTotal();
$newsletterDiscount = hasNewsletterFirstPurchaseDiscount($user['id'], $user['email']);
$orderTotal = $newsletterDiscount ? round($subtotal * 0.90, 2) : $subtotal;

$pageTitle = 'Confirm Reservation - ' . SITE_NAME;
require_once 'includes/header.php';
?>

<section class="padding-medium pt-5 mt-5 pb-5">
  <div class="container">
    <h2 class="display-6 mb-4">Confirm Your Reservation</h2>
    <?php if ($newsletterDiscount): ?>
    <div class="alert alert-success mb-4">🎉 You get <strong>10% off</strong> your first purchase as a newsletter subscriber!</div>
    <?php endif; ?>
    <p class="text-muted">Select when you plan to come to our shop. Pay in cash when you pick up your items.</p>
    
    <?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="row">
      <div class="col-12 col-lg-6">
        <div class="card p-4 mb-4">
          <form method="post">
            <div class="mb-3">
              <label for="pickup_date" class="form-label">When will you come to pick up? <span class="text-danger">*</span></label>
              <input type="date" class="form-control" id="pickup_date" name="pickup_date" 
                     value="<?= e($_POST['pickup_date'] ?? '') ?>" min="<?= date('Y-m-d') ?>" required>
              <small class="text-muted">Select your preferred pickup date</small>
            </div>
            <div class="mb-3">
              <label for="notes" class="form-label">Notes (optional)</label>
              <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Any special requests..."><?= e($_POST['notes'] ?? '') ?></textarea>
            </div>
            <hr>
            <p class="small text-muted mb-3">After placing your reservation, you'll receive a confirmation email. Please send us your order number via WhatsApp to confirm.</p>
            <button type="submit" class="btn btn-dark btn-animate w-100">Place Reservation</button>
          </form>
        </div>
      </div>
      <div class="col-12 col-lg-6">
        <div class="card p-4">
          <h5 class="mb-3">Order Summary</h5>
          <ul class="list-unstyled mb-0">
            <?php foreach ($cart as $item): ?>
            <li class="d-flex justify-content-between py-2 border-bottom">
              <span><?= e($item['name']) ?> (<?= e($item['size'] ?? '-') ?>/<?= e($item['color'] ?? '-') ?>) × <?= (int)$item['qty'] ?></span>
              <span><?= formatPrice($item['price'] * $item['qty']) ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
          <hr>
          <?php if ($newsletterDiscount): ?>
          <p class="d-flex justify-content-between py-2">
            <span>Subtotal</span>
            <span><?= formatPrice($subtotal) ?></span>
          </p>
          <p class="d-flex justify-content-between py-2 text-success">
            <span>Newsletter 10% off</span>
            <span>-<?= formatPrice(round($subtotal - $orderTotal, 2)) ?></span>
          </p>
          <?php endif; ?>
          <p class="d-flex justify-content-between mb-0 fw-bold fs-5">
            <span>Total</span>
            <span><?= formatPrice($orderTotal) ?></span>
          </p>
          <p class="small text-muted mt-2 mb-0">Pay in cash when you pick up</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
