<?php
// Product card partial - $product must be set
$price = getProductPrice($product);
$imgSrc = !empty($product['image']) ? 'images/' . e($product['image']) : 'images/item1.jpg';
$label = $product['label'] ?? 'none';
$cardDelay = isset($cardIndex) ? ($cardIndex % 4) * 75 : 0;
$inStock = (getProductAvailableStock($product) === null) || getProductAvailableStock($product) > 0;
?>
<div class="col-6 col-md-6 col-lg-3 my-4" data-aos="fade-up" data-aos-delay="<?= (int)$cardDelay ?>">
  <?php if ($label !== 'none'): ?>
  <div class="z-1 position-absolute rounded-3 m-3 px-3 border border-dark-subtle"><?= ucfirst($label) ?></div>
  <?php endif; ?>
  <div class="product-item">
    <div class="image-holder" style="width: 100%; height: 100%;">
      <img src="<?= $imgSrc ?>" alt="<?= e($product['name']) ?>" class="product-image img-fluid">
    </div>
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">
        <?php if ($inStock): ?>
        <a href="product.php?id=<?= (int)$product['id'] ?>" class="btn-wrap cart-link d-flex align-items-center text-capitalize fs-6">select & reserve <i class="icon icon-arrow-io pe-1"></i></a>
        <?php else: ?>
        <span class="btn-wrap cart-link d-flex align-items-center text-capitalize fs-6 text-muted">out of stock</span>
        <?php endif; ?>
        <a href="product.php?id=<?= (int)$product['id'] ?>" class="view-btn"><i class="icon icon-screen-full"></i></a>
        <a href="#" class="wishlist-btn"><i class="icon icon-heart"></i></a>
      </div>
    </div>
    <div class="product-detail d-flex justify-content-between align-items-center mt-4 product-detail-mobile">
      <h4 class="product-title mb-0"><a href="product.php?id=<?= (int)$product['id'] ?>"><?= e($product['name']) ?></a></h4>
      <p class="m-0 fs-5 fw-normal">
        <?php if ($product['sale_price'] && $product['sale_price'] < $product['price']): ?>
          <span class="text-decoration-line-through text-muted"><?= formatPrice($product['price']) ?></span> <?= formatPrice($product['sale_price']) ?>
        <?php else: ?>
          <?= formatPrice($price) ?>
        <?php endif; ?>
      </p>
    </div>
  </div>
</div>
