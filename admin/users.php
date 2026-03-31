<?php
require_once 'init.php';
requireAdmin();

$search = trim($_GET['q'] ?? '');
$roleFilter = $_GET['role'] ?? null;
$statusFilter = $_GET['status'] ?? null;
$users = getAdminUsers($search ?: null, $roleFilter ?: null, $statusFilter ?: null, 200);

$assets = '../dashtreme-master/assets';
$pageTitle = 'Users';
require_once 'includes/header.php';
?>

<h2>Users / Clients</h2>
<form method="get" class="form-inline mb-3 flex-wrap">
  <input type="text" name="q" class="form-control mr-2 mb-1" placeholder="Search name, email, phone..." value="<?= e($search) ?>" style="max-width:220px">
  <select name="role" class="form-control mr-2 mb-1" style="max-width:120px">
    <option value="">All roles</option>
    <option value="client" <?= $roleFilter === 'client' ? 'selected' : '' ?>>Clients</option>
    <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admins</option>
  </select>
  <select name="status" class="form-control mr-2 mb-1" style="max-width:120px">
    <option value="">All status</option>
    <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Active</option>
    <option value="banned" <?= $statusFilter === 'banned' ? 'selected' : '' ?>>Banned</option>
  </select>
  <button type="submit" class="btn btn-primary mb-1">Search</button>
  <?php if ($search || $roleFilter || $statusFilter): ?>
  <a href="users.php" class="btn btn-outline-secondary ml-1 mb-1">Clear</a>
  <?php endif; ?>
</form>

<?php if (isset($_GET['updated'])): ?><div class="alert alert-success">User updated.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">User deleted.</div><?php endif; ?>

<?php if (empty($users)): ?>
  <p class="text-muted">No users found.<?= ($search || $roleFilter || $statusFilter) ? ' Try different filters.' : '' ?></p>
<?php else: ?>
<table class="table table-bordered table-hover">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Role</th>
      <th>Email Status</th>
      <th>Status</th>
      <th>Joined</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($users as $u): ?>
    <tr>
      <td><?= (int)$u['id'] ?></td>
      <td><?= e($u['full_name']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td><?= e($u['phone'] ?? '-') ?></td>
      <td><span class="badge badge-<?= $u['role'] === 'admin' ? 'danger' : 'info' ?>"><?= e($u['role']) ?></span></td>
      <td><?php if ($u['role'] === 'admin'): ?><span class="badge badge-secondary">—</span><?php elseif (!empty($u['email_verified_at'])): ?><span class="badge badge-success">✓ Verified</span><?php else: ?><span class="badge badge-warning">Pending</span><?php endif; ?></td>
      <td><span class="badge badge-<?= $u['is_active'] ? 'success' : 'danger' ?>"><?= $u['is_active'] ? 'Active' : 'Banned' ?></span></td>
      <td><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
      <td>
        <a href="user-edit.php?id=<?= (int)$u['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
