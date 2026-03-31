<?php
if (!isset($assets)) $assets = '../dashtreme-master/assets';
if (!isset($pageTitle)) $pageTitle = 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title><?= e($pageTitle) ?> - <?= SITE_NAME ?></title>
  <link href="<?= $assets ?>/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/icons.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/sidebar-menu.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/app-style.css" rel="stylesheet"/>
</head>
<body class="bg-theme bg-theme1">
<div id="wrapper">
  <div id="sidebar-wrapper"><div class="brand-logo"><a href="index.php"><h5 class="logo-text"><?= SITE_NAME ?></h5></a></div>
    <ul class="sidebar-menu">
      <li><a href="index.php">Dashboard</a></li>
      <li><a href="products.php">Products</a></li>
      <li><a href="categories.php">Categories</a></li>
      <li><a href="orders.php">Orders</a></li>
      <li><a href="users.php">Users</a></li>
      <li><a href="emails.php">Email Reminders</a></li>
      <li><a href="<?= STORE_URL ?>/index.php" target="_blank">View Store</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </div>
  <div class="content-wrapper">
    <div class="container-fluid p-4">
