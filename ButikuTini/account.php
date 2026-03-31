<?php
require_once 'init.php';
requireLogin();
require_once dirname(__DIR__) . '/includes/mail.php';

$user = getCurrentUser();
$userId = (int)$_SESSION['user_id'];
$orders = getOrdersByUserId($userId);
$success = '';
$error = '';
$activeTab = $_GET['tab'] ?? 'profile';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['_action'] ?? '';
    
    if ($action === 'profile') {
        $name = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if (empty($name)) {
            $error = 'Name is required.';
        } elseif (updateClientProfile($userId, ['full_name' => $name, 'phone' => $phone])) {
            $success = 'Profile updated.';
            $user = getCurrentUser();
        } else {
            $error = 'Could not update profile.';
        }
    }
    
    if ($action === 'email_request') {
        $newEmail = trim($_POST['new_email'] ?? '');
        $res = requestEmailChangeCode($userId, $newEmail);
        if ($res['ok']) {
            $success = $res['msg'];
            $activeTab = 'email';
        } else {
            $error = $res['msg'];
        }
    }
    
    if ($action === 'email_confirm') {
        $code = trim($_POST['code'] ?? '');
        $res = confirmEmailChange($userId, $code);
        if ($res['ok']) {
            $success = $res['msg'];
            $user = getCurrentUser();
        } else {
            $error = $res['msg'];
        }
    }
    
    if ($action === 'password_request') {
        $res = requestPasswordChangeCode($userId);
        if ($res['ok']) {
            $success = $res['msg'];
            $activeTab = 'password';
        } else {
            $error = $res['msg'];
        }
    }
    
    if ($action === 'password_confirm') {
        $code = trim($_POST['code'] ?? '');
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';
        if ($newPass !== $confirmPass) {
            $error = 'Passwords do not match.';
        } else {
            $res = confirmPasswordChange($userId, $code, $newPass);
            if ($res['ok']) {
                $success = $res['msg'];
            } else {
                $error = $res['msg'];
            }
        }
    }
}

$pageTitle = 'My Account - ' . SITE_NAME;
require_once 'includes/header.php';
?>

<div class="container padding-large py-5 my-5">
  <div class="row">
    <div class="col-lg-3 mb-4">
      <div class="list-group">
        <a href="?tab=profile" class="list-group-item list-group-item-action <?= $activeTab === 'profile' ? 'active' : '' ?>">Profile</a>
        <a href="?tab=email" class="list-group-item list-group-item-action <?= $activeTab === 'email' ? 'active' : '' ?>">Change Email</a>
        <a href="?tab=password" class="list-group-item list-group-item-action <?= $activeTab === 'password' ? 'active' : '' ?>">Change Password</a>
        <a href="?tab=orders" class="list-group-item list-group-item-action <?= $activeTab === 'orders' ? 'active' : '' ?>">My Reservations</a>
        <?php if (isAdmin()): ?>
        <a href="<?= ADMIN_URL ?>/index.php" class="list-group-item list-group-item-action">Admin Dashboard</a>
        <?php endif; ?>
        <a href="logout.php" class="list-group-item list-group-item-action text-danger">Logout</a>
      </div>
    </div>
    <div class="col-lg-9">
      <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

      <?php if ($activeTab === 'profile'): ?>
      <div class="card">
        <div class="card-header"><h5 class="mb-0">Profile</h5></div>
        <div class="card-body">
          <form method="post">
            <input type="hidden" name="_action" value="profile">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled>
              <small class="text-muted">To change email, use the Change Email tab.</small>
            </div>
            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control" value="<?= e($user['phone'] ?? '') ?>" placeholder="Optional">
            </div>
            <button type="submit" class="btn btn-dark">Update Profile</button>
          </form>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($activeTab === 'email'): ?>
      <div class="card">
        <div class="card-header"><h5 class="mb-0">Change Email</h5></div>
        <div class="card-body">
          <p class="text-muted">We'll send a 6-digit verification code to your new email. Current: <strong><?= e($user['email']) ?></strong></p>
          <form method="post" class="mb-4">
            <input type="hidden" name="_action" value="email_request">
            <div class="mb-3">
              <label class="form-label">New Email</label>
              <input type="email" name="new_email" class="form-control" required placeholder="new@email.com">
            </div>
            <button type="submit" class="btn btn-dark">Send Verification Code</button>
          </form>
          <hr>
          <p class="mb-2">Enter the 6-digit code sent to your new email:</p>
          <form method="post">
            <input type="hidden" name="_action" value="email_confirm">
            <div class="mb-3">
              <label class="form-label">Verification Code</label>
              <input type="text" name="code" class="form-control" maxlength="6" pattern="[0-9]{6}" placeholder="123456" style="max-width:120px">
            </div>
            <button type="submit" class="btn btn-dark">Confirm & Update Email</button>
          </form>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($activeTab === 'password'): ?>
      <div class="card">
        <div class="card-header"><h5 class="mb-0">Change Password</h5></div>
        <div class="card-body">
          <p class="text-muted">We'll send a 6-digit verification code to <strong><?= e($user['email']) ?></strong>. Enter it below with your new password.</p>
          <form method="post" class="mb-4">
            <input type="hidden" name="_action" value="password_request">
            <button type="submit" class="btn btn-dark">Send Verification Code</button>
          </form>
          <hr>
          <form method="post">
            <input type="hidden" name="_action" value="password_confirm">
            <div class="mb-3">
              <label class="form-label">6-Digit Code</label>
              <input type="text" name="code" class="form-control" maxlength="6" pattern="[0-9]{6}" placeholder="123456" style="max-width:120px" required>
            </div>
            <div class="mb-3">
              <label class="form-label">New Password</label>
              <input type="password" name="new_password" class="form-control" minlength="6" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Confirm Password</label>
              <input type="password" name="confirm_password" class="form-control" minlength="6" required>
            </div>
            <button type="submit" class="btn btn-dark">Update Password</button>
          </form>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($activeTab === 'orders'): ?>
      <div class="card">
        <div class="card-header"><h5 class="mb-0">My Reservations</h5></div>
        <div class="card-body">
          <?php if (empty($orders)): ?>
          <p class="text-muted mb-0">You have no reservations yet. <a href="shop.php">Browse the shop</a> to place one.</p>
          <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Order #</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th>Pickup Date</th>
                  <th>Date</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($orders as $o): 
                  $items = getOrderItems($o['id']);
                ?>
                <tr>
                  <td><strong>#<?= e($o['order_number']) ?></strong></td>
                  <td><?= formatPrice($o['total']) ?></td>
                  <td>
                    <span class="badge bg-<?= $o['status'] === 'cancelled' ? 'danger' : ($o['status'] === 'delivered' ? 'success' : 'primary') ?>">
                      <?= e(ucfirst($o['status'])) ?>
                    </span>
                  </td>
                  <td><?= $o['pickup_date'] ? date('M j, Y', strtotime($o['pickup_date'])) : '-' ?></td>
                  <td><?= date('M j, Y', strtotime($o['created_at'])) ?></td>
                  <td>
                    <button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="collapse" data-bs-target="#order-<?= $o['id'] ?>" aria-expanded="true">Details</button>
                  </td>
                </tr>
                <tr class="collapse show" id="order-<?= $o['id'] ?>">
                  <td colspan="6" class="bg-light py-3">
                    <strong>Reserved items:</strong>
                    <?php if (empty($items)): ?>
                    <p class="mb-0 mt-1 text-muted small">No items recorded for this order.</p>
                    <?php else: ?>
                    <ul class="mb-0 mt-1">
                      <?php foreach ($items as $i): ?>
                      <li><?= e($i['product_name']) ?> <?php if (!empty($i['size']) || !empty($i['color'])): ?>(<?= e($i['size'] ?? '-') ?>/<?= e($i['color'] ?? '-') ?>)<?php endif; ?> × <?= (int)$i['quantity'] ?> — <?= formatPrice($i['total']) ?></li>
                      <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                    <?php if (!empty($o['notes'])): ?>
                    <p class="mb-0 mt-2"><strong>Your notes:</strong> <?= nl2br(e($o['notes'])) ?></p>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <p class="text-muted small mb-0">Send your order number via WhatsApp to confirm your reservation. Contact the shop to change pickup date or cancel.</p>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
