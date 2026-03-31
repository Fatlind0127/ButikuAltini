<?php
require_once 'init.php';
requireVerifiedUser();
$cart = getCart();
$pageTitle = 'Reservation Cart - ' . SITE_NAME;
require_once 'includes/header.php';
?>

<section class="padding-medium pt-5 mt-5 pb-5">
  <div class="container">
    <h2 class="display-6 mb-4">Reservation Cart</h2>
    <?php if (empty($cart)): ?>
      <div class="alert alert-light border text-center py-5">
        <p class="mb-3">Your cart is empty.</p>
        <a href="shop.php" class="btn btn-dark btn-animate">Continue Shopping</a>
      </div>
    <?php else: ?>
      <div class="row">
        <div class="col-12 col-lg-8">
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Product</th>
                  <th>Size / Color</th>
                  <th>Price</th>
                  <th>Quantity</th>
                  <th>Total</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($cart as $key => $item): 
                  $imgSrc = !empty($item['image']) ? 'images/' . e($item['image']) : 'images/item1.jpg';
                  $lineTotal = $item['price'] * $item['qty'];
                  $size = $item['size'] ?? '';
                  $color = $item['color'] ?? '';
                ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="<?= $imgSrc ?>" alt="<?= e($item['name']) ?>" class="img-thumbnail me-3" style="width:60px;height:60px;object-fit:cover;">
                      <a href="product.php?id=<?= (int)$item['product_id'] ?>"><?= e($item['name']) ?></a>
                    </div>
                  </td>
                  <td><small><?= e($size) ?> / <?= e($color) ?></small></td>
                  <td><?= formatPrice($item['price']) ?></td>
                  <td>
                    <form method="post" action="update-cart.php" class="d-inline">
                      <input type="hidden" name="product_id" value="<?= (int)$item['product_id'] ?>">
                      <input type="hidden" name="size" value="<?= e($size) ?>">
                      <input type="hidden" name="color" value="<?= e($color) ?>">
                      <input type="number" name="quantity" value="<?= (int)$item['qty'] ?>" min="1" class="form-control form-control-sm d-inline-block" style="width:70px;">
                      <button type="submit" class="btn btn-sm btn-outline-dark ms-1">Update</button>
                    </form>
                  </td>
                  <td><?= formatPrice($lineTotal) ?></td>
                  <td>
                    <a href="remove-from-cart.php?product_id=<?= (int)$item['product_id'] ?>&size=<?= urlencode($size) ?>&color=<?= urlencode($color) ?>" class="btn btn-sm btn-outline-danger" title="Remove">&times;</a>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="col-12 col-lg-4">
          <div class="card p-4">
            <h5 class="mb-3">Cart Summary</h5>
            <p class="d-flex justify-content-between mb-2">
              <span>Subtotal</span>
              <strong><?= formatPrice(getCartTotal()) ?></strong>
            </p>
            <hr>
            <a href="shop.php" class="btn btn-outline-dark w-100 mb-2">Continue Shopping</a>
            <a href="checkout.php" class="btn btn-dark btn-animate w-100">Confirm Reservation</a>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
