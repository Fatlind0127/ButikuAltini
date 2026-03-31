<?php
require_once 'init.php';
requireAdmin();

if (isset($_GET['delete']) && ($id = (int)$_GET['delete'])) {
    deleteCategory($id);
    header('Location: categories.php?deleted=1');
    exit;
}

$search = trim($_GET['q'] ?? '');
$categories = getCategories();
if ($search) {
    $categories = array_filter($categories, function($c) use ($search) {
        return stripos($c['name'], $search) !== false || stripos($c['slug'], $search) !== false;
    });
}
$assets = '../dashtreme-master/assets';
$pageTitle = 'Categories';
require_once 'includes/header.php';
?>

<h2>Categories <a href="category-edit.php" class="btn btn-primary btn-sm float-right">+ Add Category</a></h2>
<form method="get" class="form-inline mb-3">
  <input type="text" name="q" class="form-control mr-2" placeholder="Search categories..." value="<?= e($search) ?>" style="max-width:220px">
  <button type="submit" class="btn btn-primary">Search</button>
  <?php if ($search): ?><a href="categories.php" class="btn btn-outline-secondary ml-2">Clear</a><?php endif; ?>
</form>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Category deleted.</div><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Category saved.</div><?php endif; ?>

<table class="table table-bordered table-hover">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Slug</th>
      <th>Products</th>
      <th>Order</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($categories as $c): 
      $productCount = getCategoryProductCount($c['id']);
    ?>
    <tr>
      <td><?= (int)$c['id'] ?></td>
      <td><?= e($c['name']) ?></td>
      <td><code><?= e($c['slug']) ?></code></td>
      <td><?= $productCount ?> product<?= $productCount !== 1 ? 's' : '' ?></td>
      <td><?= (int)($c['display_order'] ?? 0) ?></td>
      <td>
        <a href="<?= STORE_URL ?>/shop.php?category=<?= (int)$c['id'] ?>" target="_blank" class="btn btn-sm btn-outline-info">View</a>
        <a href="category-edit.php?id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
        <a href="categories.php?delete=<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this category? Products will become uncategorized.')">Delete</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php if (empty($categories)): ?>
<p class="text-muted">No categories yet. <a href="category-edit.php">Add your first category</a>.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
