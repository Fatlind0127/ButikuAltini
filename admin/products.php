<?php
require_once 'init.php';
requireAdmin();
$db = getDB();

if (isset($_GET['delete']) && ($id = (int)$_GET['delete'])) {
    deleteProduct($id);
    header('Location: products.php?deleted=1');
    exit;
}

$products = getAdminProducts();
$assets = '../dashtreme-master/assets';
$pageTitle = 'Products';
require_once 'includes/header.php';
?>

<h2>Products <a href="product-edit.php" class="btn btn-primary btn-sm float-right">+ Add Product</a></h2>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Product deleted.</div><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Product saved.</div><?php endif; ?>

<table class="table table-bordered table-hover">
  <thead><tr><th>ID</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($products as $p): 
      $img = $p['image'] ? (STORE_URL . '/images/' . $p['image']) : (STORE_URL . '/images/item1.jpg');
      $dispStock = hasVariantStock($p['id']) ? array_sum(getProductVariants($p['id'])) : (int)$p['stock'];
      $variantNote = hasVariantStock($p['id']) ? ' <small class="text-muted">(per size/color)</small>' : '';
    ?>
    <tr>
      <td><?= (int)$p['id'] ?></td>
      <td><img src="<?= e($img) ?>" alt="" style="width:50px;height:50px;object-fit:cover"></td>
      <td><?= e($p['name']) ?></td>
      <td><?= e($p['category_name'] ?? '-') ?></td>
      <td><?= formatPrice($p['price']) ?><?= $p['sale_price'] ? ' <small class="text-success">' . formatPrice($p['sale_price']) . '</small>' : '' ?></td>
      <td><?= $dispStock ?><?= $variantNote ?></td>
      <td><span class="badge badge-<?= $p['status'] === 'active' ? 'success' : ($p['status'] === 'draft' ? 'secondary' : 'warning') ?>"><?= e($p['status']) ?></span></td>
      <td>
        <a href="<?= STORE_URL ?>/product.php?id=<?= (int)$p['id'] ?>" target="_blank" class="btn btn-sm btn-outline-info">View</a>
        <a href="product-edit.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
        <a href="products.php?delete=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')">Delete</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require_once 'includes/footer.php'; ?>
