<?php
require_once 'init.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$user = $id ? getUserById($id) : null;
if (!$user) {
    header('Location: users.php');
    exit;
}

$userOrders = getOrdersByUserId($id);
$error = '';
$assets = '../dashtreme-master/assets';
$pageTitle = 'Edit User: ' . e($user['full_name']);
$isSelf = isset($_SESSION['user_id']) && (int)$id === (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['_action'] ?? 'save';
    if ($action === 'delete') {
        if ($isSelf) {
            $error = 'You cannot delete your own account.';
        } elseif (deleteUser($id)) {
            header('Location: users.php?deleted=1');
            exit;
        } else {
            $error = 'Could not delete user.';
        }
    } else {
        $data = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? '') ?: null,
            'role' => $_POST['role'] ?? 'client',
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];
        if (empty($data['full_name'])) {
            $error = 'Name is required.';
        } elseif (empty($data['email'])) {
            $error = 'Email is required.';
        } else {
            try {
                if (updateUser($id, $data)) {
                    header('Location: user-edit.php?id=' . $id . '&updated=1');
                    exit;
                }
            } catch (Exception $e) {}
            $error = $error ?: 'Could not update user. Check that email is unique.';
        }
    }
}

require_once 'includes/header.php';
?>

<h2>Edit User: <?= e($user['full_name']) ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (isset($_GET['updated'])): ?><div class="alert alert-success">User updated.</div><?php endif; ?>

<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">Account Details</div>
      <div class="card-body">
        <form method="post">
          <input type="hidden" name="_action" value="save">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= e($user['phone'] ?? '') ?>" placeholder="Optional">
          </div>
          <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-control" <?= $isSelf ? 'disabled' : '' ?>>
              <option value="client" <?= $user['role'] === 'client' ? 'selected' : '' ?>>Client</option>
              <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
            <?php if ($isSelf): ?><input type="hidden" name="role" value="admin"><?php endif; ?>
          </div>
          <div class="mb-3">
            <div class="custom-control custom-checkbox">
              <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" <?= $user['is_active'] ? 'checked' : '' ?> <?= $isSelf ? 'disabled' : '' ?>>
              <label class="custom-control-label" for="is_active">Account active (uncheck to ban)</label>
            </div>
            <?php if ($isSelf): ?><input type="hidden" name="is_active" value="1"><small class="text-muted">You cannot ban your own account.</small><?php endif; ?>
          </div>
          <button type="submit" class="btn btn-primary">Update User</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card mb-4">
      <div class="card-header">Account Info</div>
      <div class="card-body">
        <table class="table table-sm mb-0">
          <tr><th width="140">Joined</th><td><?= date('F j, Y \a\t g:i A', strtotime($user['created_at'])) ?></td></tr>
          <tr><th>Email status</th><td><?php if ($user['role'] === 'admin'): ?><span class="badge badge-secondary">N/A (admin)</span><?php elseif (!empty($user['email_verified_at'])): ?><span class="badge badge-success">✓ Verified</span> <small class="text-muted"><?= date('M j, Y', strtotime($user['email_verified_at'])) ?></small><?php else: ?><span class="badge badge-warning">⏳ Pending verification</span><?php endif; ?></td></tr>
          <tr><th>Status</th><td><span class="badge badge-<?= $user['is_active'] ? 'success' : 'danger' ?>"><?= $user['is_active'] ? 'Active' : 'Banned' ?></span></td></tr>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header">Delete Account</div>
      <div class="card-body">
        <?php if ($isSelf): ?>
        <p class="text-muted mb-0">You cannot delete your own account.</p>
        <?php else: ?>
        <p class="text-muted small">Permanently delete this user. Orders will remain but will show as "Guest".</p>
        <form method="post" onsubmit="return confirm('Permanently delete this user?');">
          <input type="hidden" name="_action" value="delete">
          <button type="submit" class="btn btn-outline-danger btn-sm">Delete User</button>
        </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="mt-4">
  <h4>Orders & Reservations</h4>
  <?php if (empty($userOrders)): ?>
  <p class="text-muted">No orders yet.</p>
  <?php else: ?>
  <table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>Order #</th>
        <th>Total</th>
        <th>Status</th>
        <th>Pickup / Reservation Date</th>
        <th>Created</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($userOrders as $o): ?>
      <tr>
        <td><strong>#<?= e($o['order_number']) ?></strong></td>
        <td><?= formatPrice($o['total']) ?></td>
        <td><span class="badge badge-info"><?= e($o['status']) ?></span></td>
        <td><?= $o['pickup_date'] ? date('M j, Y', strtotime($o['pickup_date'])) : '-' ?></td>
        <td><?= date('M j, Y H:i', strtotime($o['created_at'])) ?></td>
        <td>
          <a href="order-edit.php?id=<?= (int)$o['id'] ?>" class="btn btn-sm btn-primary">Edit Order / Change Date</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="text-muted small">Use "Edit Order" to change pickup date, status, notes, and other order details.</p>
  <?php endif; ?>
</div>

<a href="users.php" class="btn btn-secondary mt-3">← Back to Users</a>

<?php require_once 'includes/footer.php'; ?>
