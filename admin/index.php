<?php
require_once 'init.php';
requireAdmin();
$user = getCurrentUser();
$stats = getAdminStats();
$recentOrders = getRecentOrders();
$assets = '../dashtreme-master/assets';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin - <?= SITE_NAME ?></title>
  <link href="<?= $assets ?>/css/pace.min.css" rel="stylesheet"/>
  <script src="<?= $assets ?>/js/pace.min.js"></script>
  <link rel="icon" href="<?= $assets ?>/images/favicon.ico" type="image/x-icon">
  <link href="<?= $assets ?>/plugins/simplebar/css/simplebar.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/animate.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/icons.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/sidebar-menu.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/app-style.css" rel="stylesheet"/>
</head>
<body class="bg-theme bg-theme1">

<div id="wrapper">
  <div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
    <div class="brand-logo">
      <a href="index.php">
        <img src="<?= $assets ?>/images/logo-icon.png" class="logo-icon" alt="logo">
        <h5 class="logo-text"><?= SITE_NAME ?> Admin</h5>
      </a>
    </div>
    <ul class="sidebar-menu do-nicescrol">
      <li class="sidebar-header">MAIN</li>
      <li><a href="index.php"><i class="zmdi zmdi-view-dashboard"></i> <span>Dashboard</span></a></li>
      <li><a href="products.php"><i class="zmdi zmdi-shopping-cart"></i> <span>Products</span></a></li>
      <li><a href="categories.php"><i class="zmdi zmdi-apps"></i> <span>Categories</span></a></li>
      <li><a href="orders.php"><i class="zmdi zmdi-assignment"></i> <span>Orders</span></a></li>
      <li><a href="users.php"><i class="zmdi zmdi-accounts"></i> <span>Users</span></a></li>
      <li><a href="emails.php"><i class="zmdi zmdi-email"></i> <span>Email Reminders</span></a></li>
      <li class="sidebar-header">ACCOUNT</li>
      <li><a href="<?= STORE_URL ?>/index.php" target="_blank"><i class="zmdi zmdi-store"></i> <span>View Store</span></a></li>
      <li><a href="logout.php"><i class="zmdi zmdi-power"></i> <span>Logout</span></a></li>
    </ul>
  </div>

  <header class="topbar-nav">
    <nav class="navbar navbar-expand fixed-top">
      <ul class="navbar-nav mr-auto align-items-center">
        <li class="nav-item"><a class="nav-link toggle-menu" href="javascript:void();"><i class="icon-menu menu-icon"></i></a></li>
      </ul>
      <ul class="navbar-nav align-items-center right-nav-link">
        <li class="nav-item">
          <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#">
            <span class="user-profile"><?= e($user['full_name']) ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-right">
            <li class="dropdown-item"><i class="icon-user mr-2"></i> <?= e($user['email']) ?></li>
            <li class="dropdown-divider"></li>
            <li class="dropdown-item"><a href="<?= STORE_URL ?>/index.php">View Store</a></li>
            <li class="dropdown-item"><a href="logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </nav>
  </header>

  <div class="clearfix"></div>
  <div class="content-wrapper">
    <div class="container-fluid">

      <div class="card mt-3">
        <div class="card-content">
          <div class="row row-group m-0">
            <div class="col-12 col-lg-6 col-xl-3 border-light">
              <div class="card-body">
                <h5 class="text-white mb-0"><?= number_format($stats['orders']) ?> <span class="float-right"><i class="fa fa-shopping-cart"></i></span></h5>
                <p class="mb-0 text-white small-font">Total Orders</p>
              </div>
            </div>
            <div class="col-12 col-lg-6 col-xl-3 border-light">
              <div class="card-body">
                <h5 class="text-white mb-0"><?= formatPrice($stats['revenue']) ?> <span class="float-right"><i class="fa fa-usd"></i></span></h5>
                <p class="mb-0 text-white small-font">Total Revenue</p>
              </div>
            </div>
            <div class="col-12 col-lg-6 col-xl-3 border-light">
              <div class="card-body">
                <h5 class="text-white mb-0"><?= number_format($stats['users']) ?> <span class="float-right"><i class="fa fa-users"></i></span></h5>
                <p class="mb-0 text-white small-font">Customers</p>
              </div>
            </div>
            <div class="col-12 col-lg-6 col-xl-3 border-light">
              <div class="card-body">
                <h5 class="text-white mb-0"><?= number_format($stats['products']) ?> <span class="float-right"><i class="fa fa-cube"></i></span></h5>
                <p class="mb-0 text-white small-font">Products</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">Recent Orders</div>
            <div class="table-responsive">
              <?php if (empty($recentOrders)): ?>
                <p class="p-4 text-muted">No orders yet.</p>
              <?php else: ?>
              <table class="table align-items-center table-flush table-borderless">
                <thead>
                  <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($recentOrders as $order): ?>
                  <tr>
                    <td>#<?= e($order['order_number']) ?></td>
                    <td><?= e($order['full_name'] ?? 'Guest') ?></td>
                    <td><?= formatPrice($order['total']) ?></td>
                    <td><span class="badge badge-info"><?= e($order['status']) ?></span></td>
                    <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="overlay toggle-menu"></div>
    </div>
  </div>

  <footer class="footer">
    <div class="container"><div class="text-center"><?= SITE_NAME ?> Admin &copy; <?= date('Y') ?></div></div>
  </footer>
</div>

<script src="<?= $assets ?>/js/jquery.min.js"></script>
<script src="<?= $assets ?>/js/popper.min.js"></script>
<script src="<?= $assets ?>/js/bootstrap.min.js"></script>
<script src="<?= $assets ?>/plugins/simplebar/js/simplebar.js"></script>
<script src="<?= $assets ?>/js/sidebar-menu.js"></script>
<script src="<?= $assets ?>/js/app-script.js"></script>
</body>
</html>
