<?php
require_once 'init.php';
$pageTitle = SITE_NAME;
$products = getProducts(8);
$categories = getCategories();
require_once 'includes/header.php';
?>

<section id="hero" style="background-image:url(images/banner-img1.jpg);">
  <div class="container padding-large">
    <div class="row justify-content-center">
      <div class="col-12 col-md-6 col-lg-5 text-center bg-black p-5 hero-mobile">
        <h2 class="display-1 banner-text text-uppercase text-white mt-3">Altini Wears</h2>
        <p class="text-uppercase text-white mb-4">High Quality T-Shirts, Hoodies and Jeans...</p>
        <a href="shop.php" class="btn btn-outline-light btn-wrap btn-animate">Start Shopping <i class="icon icon-arrow-io fs-5 align-text-bottom"></i></a>
      </div>
    </div>
  </div>
</section>

<section id="service" class="padding-medium">
  <div class="container">
    <div class="row g-md-5 pt-4 justify-content-center">
      <div class="col-6 col-md-3 my-3 service-card-mobile" data-aos="fade-up" data-aos-delay="0">
        <div class="card">
          <div><iconify-icon class="service-icon text-primary fs-2" icon="ci:shopping-cart-02"></iconify-icon></div>
          <h4 class="py-2 m-0">Free Delivery</h4>
          <div class="card-text"><p class="blog-paragraph fs-6">Lorem ipsum dolor sit amet, consectetur adipi elit.</p></div>
        </div>
      </div>
      <div class="col-6 col-md-3 my-3 service-card-mobile" data-aos="fade-up" data-aos-delay="100">
        <div class="card">
          <div><iconify-icon class="service-icon text-primary fs-2" icon="tdesign:secured"></iconify-icon></div>
          <h4 class="py-2 m-0">100% secure payment</h4>
          <div class="card-text"><p class="blog-paragraph fs-6">Lorem ipsum dolor sit amet, consectetur adipi elit.</p></div>
        </div>
      </div>
      <div class="col-6 col-md-3 my-3 service-card-mobile" data-aos="fade-up" data-aos-delay="200">
        <div class="card">
          <div><iconify-icon class="service-icon text-primary fs-2" icon="la:award"></iconify-icon></div>
          <h4 class="py-2 m-0">Quality guarantee</h4>
          <div class="card-text"><p class="blog-paragraph fs-6">Lorem ipsum dolor sit amet, consectetur adipi elit.</p></div>
        </div>
      </div>
      <div class="col-6 col-md-3 my-3 service-card-mobile" data-aos="fade-up" data-aos-delay="300">
        <div class="card">
          <div><iconify-icon class="service-icon text-primary fs-2" icon="solar:dollar-outline"></iconify-icon></div>
          <h4 class="py-2 m-0">Daily Offer</h4>
          <div class="card-text"><p class="blog-paragraph fs-6">Lorem ipsum dolor sit amet, consectetur adipi elit.</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="new-arrival" class="product-store">
  <div class="container">
    <h2 class="display-5 fw-light text-uppercase text-center mb-5" data-aos="fade-up">New Arrivals</h2>
    <div class="row">
      <?php foreach ($products as $i => $product): ?>
        <?php $cardIndex = $i; require 'includes/product-card.php'; ?>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5 pt-4" data-aos="fade-up">
      <a href="shop.php" class="btn btn-dark rounded-3 btn-animate">View All Products</a>
    </div>
  </div>
</section>

<section id="category" class="padding-medium">
  <div class="container-fluid">
    <div class="row px-md-5 justify-content-center category-mobile">
      <?php 
      $catImages = ['category1.jpg', 'category3.jpg', 'category2.jpg'];
      foreach ($categories as $i => $cat): 
        $img = $cat['image'] ?? ($catImages[$i % 3] ?? 'category1.jpg');
      ?>
      <div class="col-md-4 position-relative" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
        <div class="z-1 position-absolute bottom-0 start-0 m-3 mg-lg-5 ps-4 text-white">
          <h5 class="text-light text-uppercase"><?= e($cat['name']) ?></h5>
        </div>
        <div class="image-holder zoom-effect">
          <a href="shop.php?category=<?= (int)$cat['id'] ?>">
            <img src="images/<?= e($img) ?>" alt="<?= e($cat['name']) ?>" class="post-image img-fluid">
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="register" style="background-image:url(images/background-img.jpg);" data-aos="fade-up">
  <div class="container padding-medium">
    <div class="row banner-content align-items-center justify-content-center text-center register-mobile">
      <div class="col-12 col-md-4">
        <h2 class="register-text text-white mt-3">Get <span><em>10% OFF</em></span> on your first purchase</h2>
        <p class="mb-4">Sign Up for our newsletter and never miss any offers</p>
      </div>
      <div class="col-12 col-md-4">
        <?php if (isset($_SESSION['newsletter_success'])): ?>
        <div class="alert alert-success"><?= e($_SESSION['newsletter_success']) ?></div>
        <?php unset($_SESSION['newsletter_success']); endif; ?>
        <?php if (isset($_SESSION['newsletter_error'])): ?>
        <div class="alert alert-danger"><?= e($_SESSION['newsletter_error']) ?></div>
        <?php unset($_SESSION['newsletter_error']); endif; ?>
        <form method="post" action="newsletter.php">
          <div class="mb-3">
            <input type="email" class="form-control form-control-lg rounded-3" name="email" placeholder="Enter Your Email Address" required>
          </div>
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-dark btn-lg rounded-3 btn-animate">Register it now</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
