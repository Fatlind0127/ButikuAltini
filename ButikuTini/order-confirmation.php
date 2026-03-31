<?php
require_once 'init.php';
$orderNumber = $_SESSION['order_confirmation'] ?? null;
if (!$orderNumber) {
    header('Location: index.php');
    exit;
}
unset($_SESSION['order_confirmation']);
$order = getOrderByNumber($orderNumber);
$items = $order ? getOrderItems($order['id']) : [];
$whatsappUrl = defined('WHATSAPP_NUMBER') 
    ? 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . urlencode('Hi! I placed a reservation. My order number is: ' . $orderNumber) 
    : '#';
$pageTitle = 'Reservation Confirmed - ' . SITE_NAME;
require_once 'includes/header.php';
?>

<section class="padding-medium pt-5 mt-5 pb-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card p-4 p-md-5 text-center border-success">
          <div class="mb-4">
            <iconify-icon icon="mdi:check-circle" class="text-success" style="font-size:4rem;"></iconify-icon>
          </div>
          <h2 class="mb-2">Reservation Confirmed!</h2>
          <p class="text-muted">We've sent a confirmation email. Your items are reserved.</p>
          
          <div class="bg-light rounded-3 p-4 my-4">
            <p class="text-muted mb-1 small">Your order number</p>
            <p class="display-5 fw-bold mb-2" id="order-number"><?= e($orderNumber) ?></p>
            <button type="button" class="btn btn-outline-dark btn-sm" onclick="copyOrderNumber()">
              <iconify-icon icon="mdi:content-copy"></iconify-icon> Copy
            </button>
          </div>

          <div class="alert alert-info text-start">
            <strong>Next step:</strong> Take a screenshot of the order number above (or copy it), and send it to us on WhatsApp to confirm your reservation.
          </div>

          <a href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener" class="btn btn-success btn-lg w-100 mb-2">
            <iconify-icon icon="mdi:whatsapp"></iconify-icon> Send Order Number on WhatsApp
          </a>
          
          <p class="small text-muted mt-3">Pickup date: <?= $order && $order['pickup_date'] ? date('l, F j, Y', strtotime($order['pickup_date'])) : '-' ?></p>
          <p class="small text-muted">Pay in cash when you collect your items at our shop.</p>

          <hr class="my-4">
          <h6 class="text-start">Order summary</h6>
          <ul class="list-unstyled text-start">
            <?php foreach ($items as $i): ?>
            <li class="py-2 border-bottom"><?= e($i['product_name']) ?> (<?= e($i['size'] ?? '-') ?>/<?= e($i['color'] ?? '-') ?>) × <?= $i['quantity'] ?> — <?= formatPrice($i['total']) ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="text-start fw-bold">Total: <?= formatPrice($order['total'] ?? 0) ?></p>

          <a href="shop.php" class="btn btn-outline-dark mt-3">Continue Shopping</a>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
function copyOrderNumber() {
  const el = document.getElementById('order-number');
  navigator.clipboard.writeText(el.textContent).then(function() {
    const btn = event.target.closest('button');
    const orig = btn.innerHTML;
    btn.innerHTML = '<iconify-icon icon="mdi:check"></iconify-icon> Copied!';
    setTimeout(() => btn.innerHTML = orig, 2000);
  });
}
</script>

<?php require_once 'includes/footer.php'; ?>
