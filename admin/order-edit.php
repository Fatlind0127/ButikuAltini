<?php
require_once 'init.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$order = $id ? getOrderById($id) : null;
if (!$order) {
    header('Location: orders.php');
    exit;
}

$items = getOrderItems($order['id']);
$error = '';
$assets = '../dashtreme-master/assets';
$pageTitle = 'Order #' . $order['order_number'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['_action'] ?? 'save';
    if ($action === 'delete') {
        deleteOrder($id);
        header('Location: orders.php?deleted=1');
        exit;
    }
    $data = [
        'status' => $_POST['status'] ?? 'pending',
        'pickup_date' => !empty($_POST['pickup_date']) ? $_POST['pickup_date'] : null,
        'notes' => trim($_POST['notes'] ?? ''),
        'shipping_address' => trim($_POST['shipping_address'] ?? ''),
        'shipping_city' => trim($_POST['shipping_city'] ?? ''),
        'shipping_country' => trim($_POST['shipping_country'] ?? ''),
        'shipping_postcode' => trim($_POST['shipping_postcode'] ?? '')
    ];
    if (updateOrder($id, $data)) {
        header('Location: order-edit.php?id=' . $id . '&updated=1');
        exit;
    }
    $error = 'Could not update order.';
}
$_POST = array_merge($order, $_POST);

require_once 'includes/header.php';
?>

<h2>Order #<?= e($order['order_number']) ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (isset($_GET['updated'])): ?><div class="alert alert-success">Order updated.</div><?php endif; ?>

<div class="row">
  <div class="col-lg-8">
    <div class="card mb-4">
      <div class="card-header">Order Details</div>
      <div class="card-body">
        <table class="table table-sm">
          <tr><th width="180">Order Number</th><td><strong>#<?= e($order['order_number']) ?></strong></td></tr>
          <tr><th>Status</th><td><span class="badge badge-info"><?= e($order['status']) ?></span></td></tr>
          <tr><th>Total</th><td><?= formatPrice($order['total']) ?></td></tr>
          <tr><th>Pickup Date</th><td><?= $order['pickup_date'] ? date('l, F j, Y', strtotime($order['pickup_date'])) : '-' ?></td></tr>
          <tr><th>Created</th><td><?= date('M j, Y H:i', strtotime($order['created_at'])) ?></td></tr>
        </table>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header">Customer</div>
      <div class="card-body">
        <table class="table table-sm">
          <tr><th width="180">Name</th><td><?= e($order['full_name'] ?? 'Guest') ?></td></tr>
          <tr><th>Email</th><td><?= e($order['email'] ?? '-') ?></td></tr>
          <tr><th>Phone</th><td><?= e($order['phone'] ?? '-') ?></td></tr>
        </table>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header">Items</div>
      <div class="card-body p-0">
        <table class="table table-sm mb-0">
          <thead><tr><th>Product</th><th>Size</th><th>Color</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
          <tbody>
            <?php foreach ($items as $i): ?>
            <tr>
              <td><a href="<?= STORE_URL ?>/product.php?id=<?= (int)$i['product_id'] ?>" target="_blank"><?= e($i['product_name']) ?></a></td>
              <td><?= e($i['size'] ?? '-') ?></td>
              <td><?= e($i['color'] ?? '-') ?></td>
              <td><?= (int)$i['quantity'] ?></td>
              <td><?= formatPrice($i['price']) ?></td>
              <td><?= formatPrice($i['total']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header bg-warning">Special Request / Notes</div>
      <div class="card-body">
        <?php if (!empty($order['notes'])): ?>
        <p class="mb-0"><?= nl2br(e($order['notes'])) ?></p>
        <?php else: ?>
        <p class="text-muted mb-0">No special requests.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">Edit Order</div>
      <div class="card-body">
        <form method="post">
          <input type="hidden" name="_action" value="save">
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
              <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
              <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
              <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
              <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
              <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Pickup / Reservation Date</label>
            <input type="date" name="pickup_date" class="form-control" value="<?= e($order['pickup_date'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Notes / Special Request</label>
            <textarea name="notes" class="form-control" rows="4"><?= e($order['notes'] ?? '') ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Shipping Address</label>
            <textarea name="shipping_address" class="form-control" rows="2"><?= e($order['shipping_address'] ?? '') ?></textarea>
          </div>
          <div class="row">
            <div class="col-6 mb-3">
              <label class="form-label">City</label>
              <input type="text" name="shipping_city" class="form-control" value="<?= e($order['shipping_city'] ?? '') ?>">
            </div>
            <div class="col-6 mb-3">
              <label class="form-label">Postcode</label>
              <input type="text" name="shipping_postcode" class="form-control" value="<?= e($order['shipping_postcode'] ?? '') ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Country</label>
            <input type="text" name="shipping_country" class="form-control" value="<?= e($order['shipping_country'] ?? '') ?>">
          </div>
          <button type="submit" class="btn btn-primary">Update Order</button>
        </form>
        <hr>
        <form method="post" onsubmit="return confirm('Delete this order permanently?');">
          <input type="hidden" name="_action" value="delete">
          <button type="submit" class="btn btn-outline-danger btn-sm">Delete Order</button>
        </form>
      </div>
    </div>
  </div>
</div>
<a href="orders.php" class="btn btn-secondary mt-2">← Back to Orders</a>

<?php require_once 'includes/footer.php'; ?>
