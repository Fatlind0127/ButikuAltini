<?php
require_once 'init.php';
requireAdmin();

$searchOrderNumber = trim($_GET['q'] ?? '');
$orders = getAdminOrders($searchOrderNumber ?: null, 200);
$assets = '../dashtreme-master/assets';
$pageTitle = 'Orders';
require_once 'includes/header.php';
?>

<h2>Orders</h2>
<form method="get" class="form-inline mb-3">
  <input type="text" name="q" class="form-control mr-2" placeholder="Search by order number..." value="<?= e($searchOrderNumber) ?>" style="max-width:250px">
  <button type="submit" class="btn btn-primary">Search</button>
  <?php if ($searchOrderNumber): ?>
  <a href="orders.php" class="btn btn-outline-secondary ml-2">Clear</a>
  <?php endif; ?>
</form>

<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Order deleted.</div><?php endif; ?>
<?php if (isset($_GET['updated'])): ?><div class="alert alert-success">Order updated.</div><?php endif; ?>

<?php if (empty($orders)): ?>
  <p class="text-muted">No orders found.<?= $searchOrderNumber ? ' Try a different search.' : '' ?></p>
<?php else: ?>
<table class="table table-bordered table-hover">
  <thead>
    <tr>
      <th>Order #</th>
      <th>Customer</th>
      <th>Amount</th>
      <th>Status</th>
      <th>Pickup Date</th>
      <th>Created</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($orders as $o): ?>
    <tr>
      <td><strong>#<?= e($o['order_number']) ?></strong></td>
      <td><?= e($o['full_name'] ?? 'Guest') ?><br><small class="text-muted"><?= e($o['email'] ?? '') ?></small></td>
      <td><?= formatPrice($o['total']) ?></td>
      <td><span class="badge badge-<?= $o['status'] === 'cancelled' ? 'danger' : ($o['status'] === 'delivered' ? 'success' : 'info') ?>"><?= e($o['status']) ?></span></td>
      <td><?= !empty($o['pickup_date']) ? date('M j, Y', strtotime($o['pickup_date'])) : '-' ?></td>
      <td><?= date('M j, Y H:i', strtotime($o['created_at'])) ?></td>
      <td>
        <a href="order-edit.php?id=<?= (int)$o['id'] ?>" class="btn btn-sm btn-primary">View / Edit</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
