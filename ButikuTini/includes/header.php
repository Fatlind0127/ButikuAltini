<!DOCTYPE html>
<html lang="en">
<head>
  <title><?= isset($pageTitle) ? e($pageTitle) : SITE_NAME ?></title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="telephone=no">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
  <link rel="stylesheet" type="text/css" href="icomoon/icomoon.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="css/vendor.css">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600;700&family=Jost:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
  <defs>
    <symbol id="link" viewBox="0 0 24 24"><path fill="currentColor" d="M12 19a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm5 0a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm0-4a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm-5 0a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm7-12h-1V2a1 1 0 0 0-2 0v1H8V2a1 1 0 0 0-2 0v1H5a3 3 0 0 0-3 3v14a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V6a3 3 0 0 0-3-3Zm1 17a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9h16Zm0-11H4V6a1 1 0 0 1 1-1h1v1a1 1 0 0 0 2 0V5h8v1a1 1 0 0 0 2 0V5h1a1 1 0 0 1 1 1Z"/></symbol>
    <symbol id="arrow-right" viewBox="0 0 24 24"><path fill="currentColor" d="M17.92 11.62a1 1 0 0 0-.21-.33l-5-5a1 1 0 0 0-1.42 1.42l3.3 3.29H7a1 1 0 0 0 0 2h7.59l-3.3 3.29a1 1 0 0 0 0 1.42a1 1 0 0 0 1.42 0l5-5a1 1 0 0 0 .21-.33a1 1 0 0 0 0-.76Z"/></symbol>
    <symbol id="heart" viewBox="0 0 24 24"><path fill="currentColor" d="M20.16 4.61A6.27 6.27 0 0 0 12 4a6.27 6.27 0 0 0-8.16 9.48l7.45 7.45a1 1 0 0 0 1.42 0l7.45-7.45a6.27 6.27 0 0 0 0-8.87Z"/></symbol>
    <symbol id="cart" viewBox="0 0 24 24"><path fill="currentColor" d="M8.5 19a1.5 1.5 0 1 0 1.5 1.5A1.5 1.5 0 0 0 8.5 19ZM19 16H7a1 1 0 0 1 0-2h8.491a3.013 3.013 0 0 0 2.885-2.176l1.585-5.55A1 1 0 0 0 19 5H6.74a3.007 3.007 0 0 0-2.82-2H3a1 1 0 0 0 0 2h.921a1.005 1.005 0 0 1 .962.725l.155.545v.005l1.641 5.742A3 3 0 0 0 7 18h12a1 1 0 0 0 0-2Zm-1.326-9l-1.22 4.274a1.005 1.005 0 0 1-.963.726H8.754l-.255-.892L7.326 7Z"/></symbol>
    <symbol id="search" viewBox="0 0 24 24"><path fill="currentColor" d="M21.71 20.29L18 16.61A9 9 0 1 0 16.61 18l3.68 3.68a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.39ZM11 18a7 7 0 1 1 7-7a7 7 0 0 1-7 7Z"/></symbol>
    <symbol id="user" viewBox="0 0 24 24"><path fill="currentColor" d="M15.71 12.71a6 6 0 1 0-7.42 0a10 10 0 0 0-6.22 8.18a1 1 0 0 0 2 .22a8 8 0 0 1 15.9 0a1 1 0 0 0 1 .89h.11a1 1 0 0 0 .88-1.1a10 10 0 0 0-6.25-8.19ZM12 12a4 4 0 1 1 4-4a4 4 0 0 1-4 4Z"/></symbol>
  </defs>
</svg>

<div class="preloader-wrapper"><div class="preloader"></div></div>

<?php $cartItems = getCart(); $cartCount = getCartCount(); ?>
<div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasCart" aria-labelledby="My Cart">
  <div class="offcanvas-header justify-content-center">
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div class="order-md-last">
      <h4 class="d-flex justify-content-between align-items-center mb-4">
        <span class="text-primary">Your cart</span>
        <?php if ($cartCount > 0): ?>
        <span class="badge bg-primary rounded-circle pt-2"><?= $cartCount ?></span>
        <?php endif; ?>
      </h4>
      <?php if (empty($cartItems)): ?>
      <ul class="list-group mb-4"><li class="list-group-item text-muted text-center py-4"><?= isLoggedIn() ? 'Cart is empty' : 'Sign in to place reservations' ?></li></ul>
      <?php if (isLoggedIn()): ?>
      <a href="shop.php" class="w-100 btn btn-dark btn-animate">Continue shopping</a>
      <?php else: ?>
      <a href="login.php" class="w-100 btn btn-dark btn-animate">Sign In</a>
      <?php endif; ?>
      <?php else: ?>
      <ul class="list-group mb-4">
        <?php foreach ($cartItems as $item): 
          $imgSrc = !empty($item['image']) ? 'images/' . e($item['image']) : 'images/item1.jpg';
          $size = $item['size'] ?? '';
          $color = $item['color'] ?? '';
        ?>
        <li class="list-group-item d-flex align-items-center">
          <img src="<?= $imgSrc ?>" alt="" class="rounded me-3" style="width:50px;height:50px;object-fit:cover;">
          <div class="flex-grow-1">
            <a href="product.php?id=<?= (int)$item['product_id'] ?>" class="text-decoration-none text-dark"><?= e($item['name']) ?></a>
            <small class="d-block text-muted"><?= (int)$item['qty'] ?> × <?= formatPrice($item['price']) ?><?= ($size || $color) ? ' · ' . e($size) . ' / ' . e($color) : '' ?></small>
          </div>
          <a href="remove-from-cart.php?product_id=<?= (int)$item['product_id'] ?>&size=<?= urlencode($size) ?>&color=<?= urlencode($color) ?>" class="btn btn-sm btn-link text-danger" title="Remove">&times;</a>
        </li>
        <?php endforeach; ?>
      </ul>
      <p class="d-flex justify-content-between fw-bold mb-3">
        <span>Total</span>
        <span><?= formatPrice(getCartTotal()) ?></span>
      </p>
      <a href="cart.php" class="w-100 btn btn-dark btn-animate mb-2">View cart</a>
      <a href="checkout.php" class="w-100 btn btn-outline-dark">Checkout</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasSearch" aria-labelledby="Search">
  <div class="offcanvas-header justify-content-center">
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div class="order-md-last">
      <h4 class="text-primary text-uppercase mb-3">Search</h4>
      <form id="search-form" class="search-bar border rounded-2 border-dark-subtle d-flex align-items-center" action="shop.php" method="get">
        <input type="text" class="form-control border-0 bg-transparent" name="q" placeholder="Search Here" />
        <iconify-icon icon="tabler:search" class="fs-4 me-3"></iconify-icon>
      </form>
    </div>
  </div>
</div>

<nav class="main-menu d-flex navbar fixed-top navbar-expand-lg py-4">
  <div class="container">
    <div class="main-logo">
      <a href="index.php"><img src="<?= STORE_URL ?>/images/logo.png" alt="logo" class="navbar-logo img-fluid"></a>
    </div>
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar">
      <div class="offcanvas-header justify-content-center">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body justify-content-between">
        <ul class="navbar-nav menu-list list-unstyled d-flex gap-md-3 ps-lg-5 mb-0">
          <li class="nav-item"><a href="index.php" class="nav-link mx-2 <?= (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'active' : '' ?>">Home</a></li>
          <li class="nav-item"><a href="shop.php" class="nav-link mx-2">Shop</a></li>
          <li class="nav-item"><a href="cart.php" class="nav-link mx-2">Cart<?php if ($cartCount > 0): ?> (<?= $cartCount ?>)<?php endif; ?></a></li>
          <li class="nav-item"><a href="shop.php?category=1" class="nav-link mx-2">T-Shirts</a></li>
          <li class="nav-item"><a href="shop.php?category=3" class="nav-link mx-2">Hoodies</a></li>
          <li class="nav-item"><a href="shop.php" class="nav-link mx-2">Jeans</a></li>
          <li class="nav-item"><a href="contact.php" class="nav-link mx-2">Contact</a></li>
          <?php if (isAdmin()): ?>
          <li class="nav-item"><a href="<?= ADMIN_URL ?>/index.php" class="nav-link mx-2 text-warning">Admin</a></li>
          <?php endif; ?>
        </ul>
        <div class="d-none d-lg-flex align-items-end">
          <ul class="d-flex justify-content-end list-unstyled m-0">
            <?php if (isLoggedIn()): ?>
              <li><a href="account.php" class="mx-3" title="<?= e(getCurrentUser()['full_name']) ?>"><iconify-icon icon="healthicons:person" class="fs-4"></iconify-icon></a></li>
              <li><a href="logout.php" class="mx-3" title="Logout"><iconify-icon icon="mdi:logout" class="fs-4"></iconify-icon></a></li>
            <?php else: ?>
              <li><a href="login.php" class="mx-3"><iconify-icon icon="healthicons:person" class="fs-4"></iconify-icon></a></li>
            <?php endif; ?>
            <li><a href="#" class="mx-3 position-relative" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart" title="Cart">
              <iconify-icon icon="mdi:cart" class="fs-4"></iconify-icon>
              <?php if ($cartCount > 0): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" style="font-size:0.6rem;"><?= $cartCount ?></span><?php endif; ?>
            </a></li>
            <li><a href="#" class="mx-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearch"><iconify-icon icon="tabler:search" class="fs-4"></iconify-icon></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- Mobile bottom nav bar - Apple glass style -->
<nav class="mobile-bottom-nav d-lg-none" aria-label="Bottom navigation">
  <div class="mobile-bottom-nav-inner">
    <?php if (isLoggedIn()): ?>
      <a href="account.php" class="mobile-nav-item" title="Account"><iconify-icon icon="healthicons:person"></iconify-icon></a>
      <a href="logout.php" class="mobile-nav-item" title="Logout"><iconify-icon icon="mdi:logout"></iconify-icon></a>
    <?php else: ?>
      <a href="login.php" class="mobile-nav-item" title="Account"><iconify-icon icon="healthicons:person"></iconify-icon></a>
    <?php endif; ?>
    <a href="#" class="mobile-nav-item position-relative" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart" title="Cart"><iconify-icon icon="mdi:cart"></iconify-icon><?php if ($cartCount > 0): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" style="font-size:0.5rem;"><?= $cartCount ?></span><?php endif; ?></a>
    <a href="#" class="mobile-nav-item" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearch" title="Search"><iconify-icon icon="tabler:search"></iconify-icon></a>
  </div>
</nav>
