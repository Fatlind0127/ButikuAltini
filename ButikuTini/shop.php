<?php
require_once 'init.php';
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = trim($_GET['q'] ?? '');
$products = getProducts(50, $categoryId);
if ($search) {
    $db = getDB();
    $stmt = $db->prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = "active" AND (p.name LIKE ? OR p.description LIKE ?) ORDER BY p.created_at DESC');
    $term = '%' . $search . '%';
    $stmt->execute([$term, $term]);
    $products = $stmt->fetchAll();
}
$categories = getCategories();
$pageTitle = 'Shop - ' . SITE_NAME;
require_once 'includes/header.php';
?>

<section class="padding-medium pt-5 mt-5">
  <div class="container">
    <h2 class="display-5 fw-light text-uppercase text-center mb-5" data-aos="fade-up"><?= $search ? 'Search Results' : 'Shop' ?></h2>
    <div class="row justify-content-center">
      <?php if (empty($products)): ?>
        <div class="col-12 text-center py-5">
          <p class="text-muted">No products found.</p>
        </div>
      <?php else: ?>
        <?php foreach ($products as $i => $product): ?>
          <?php $cardIndex = $i; require 'includes/product-card.php'; ?>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
