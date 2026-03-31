<?php
require_once 'init.php';
$id = (int)($_GET['id'] ?? 0);
$product = $id ? getProductById($id) : null;
if (!$product || $product['status'] !== 'active') {
    header('Location: shop.php');
    exit;
}
$categories = getCategories();
$pageTitle = e($product['name']) . ' - ' . SITE_NAME;
$price = getProductPrice($product);
$imgSrc = !empty($product['image']) ? 'images/' . e($product['image']) : 'images/item1.jpg';
require_once 'includes/header.php';
?>

<section class="padding-medium pt-5 mt-5">
  <div class="container">
    <div class="row justify-content-center text-center product-single-mobile">
      <div class="col-12 col-md-6">
        <img src="<?= $imgSrc ?>" alt="<?= e($product['name']) ?>" class="img-fluid">
      </div>
      <div class="col-12 col-md-6">
        <h1 class="display-6"><?= e($product['name']) ?></h1>
        <p class="fs-4">
          <?php if ($product['sale_price'] && $product['sale_price'] < $product['price']): ?>
            <span class="text-decoration-line-through text-muted"><?= formatPrice($product['price']) ?></span>
            <?= formatPrice($product['sale_price']) ?>
          <?php else: ?>
            <?= formatPrice($price) ?>
          <?php endif; ?>
        </p>
        <?php if ($product['short_description']): ?>
          <p class="text-muted"><?= e($product['short_description']) ?></p>
        <?php endif; ?>
        <?php if ($product['description']): ?>
          <div class="mb-4"><?= nl2br(e($product['description'])) ?></div>
        <?php endif; ?>
        <?php 
        $totalStock = getProductAvailableStock($product);
        $inStock = $totalStock === null || $totalStock > 0;
        $opts = getAvailableSizeColorOptions($product);
        $sizes = $opts['sizes'];
        $colors = $opts['colors'];
        if (isset($_SESSION['cart_message'])) { echo '<p class="text-success mb-2">' . e($_SESSION['cart_message']) . '</p>'; unset($_SESSION['cart_message']); }
        if (isset($_SESSION['cart_error'])) { echo '<p class="text-danger mb-2">' . e($_SESSION['cart_error']) . '</p>'; unset($_SESSION['cart_error']); }
        ?>
        <?php if (!$inStock): ?>
        <button type="button" class="btn btn-secondary" disabled>Out of Stock</button>
        <?php elseif (!isLoggedIn()): ?>
        <p class="text-muted small mb-2">Sign in to reserve this item</p>
        <a href="login.php?redirect=<?= urlencode('product.php?id='.$product['id']) ?>" class="btn btn-dark btn-animate">Sign In to Reserve</a>
        <?php elseif (!isEmailVerified()): ?>
        <p class="text-warning small mb-2">Verify your email to place reservations</p>
        <a href="verify-required.php" class="btn btn-dark btn-animate">Verify Email</a>
        <?php else: ?>
        <form method="post" action="add-to-cart.php" class="text-start">
          <?php if (!empty($opts['available'])): ?>
          <div class="mb-3">
            <label class="form-label">Select size & color (stock shown)</label>
            <select name="variant" class="form-select" style="min-width:280px; max-width:100%" required>
              <option value="">-- Choose --</option>
              <?php foreach ($opts['available'] as $key => $qty): 
                list($s, $c) = explode('|', $key, 2);
              ?>
              <option value="<?= e($s) ?>|<?= e($c) ?>"><?= e($s) ?> - <?= e($c) ?> (<?= $qty ?> left)</option>
              <?php endforeach; ?>
            </select>
            <input type="hidden" name="size" id="variant-size" value="">
            <input type="hidden" name="color" id="variant-color" value="">
            <script>document.querySelector('form').addEventListener('submit', function() {
              var v = document.querySelector('[name=variant]').value;
              if (v) { var p = v.split('|'); document.getElementById('variant-size').value = p[0]||''; document.getElementById('variant-color').value = p[1]||''; }
            });</script>
          </div>
          <?php else: ?>
          <div class="mb-3">
            <label class="form-label">Size</label>
            <?php if (count($sizes) > 1): ?>
            <select name="size" class="form-select" style="min-width:140px; max-width:100%" required>
              <?php foreach ($sizes as $s): ?><option value="<?= e($s) ?>"><?= e($s) ?></option><?php endforeach; ?>
            </select>
            <?php else: ?>
            <input type="hidden" name="size" value="<?= e($sizes[0] ?? '') ?>">
            <span class="d-inline-block"><?= e($sizes[0] ?? 'One size') ?></span>
            <?php endif; ?>
          </div>
          <div class="mb-3">
            <label class="form-label">Color</label>
            <?php if (count($colors) > 1): ?>
            <select name="color" class="form-select" style="min-width:180px; max-width:100%" required>
              <?php foreach ($colors as $c): ?><option value="<?= e($c) ?>"><?= e($c) ?></option><?php endforeach; ?>
            </select>
            <?php else: ?>
            <input type="hidden" name="color" value="<?= e($colors[0] ?? '') ?>">
            <span class="d-inline-block"><?= e($colors[0] ?? '') ?></span>
            <?php endif; ?>
          </div>
          <?php endif; ?>
          <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="btn btn-dark btn-animate">Reserve Item</button>
        </form>
        <?php endif; ?>
        <a href="shop.php" class="btn btn-outline-dark ms-2">Back to Shop</a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
