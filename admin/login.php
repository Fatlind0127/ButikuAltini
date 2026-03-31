<?php
require_once 'init.php';

if (isLoggedIn() && isAdmin()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password.';
    } else {
        $db = getDB();
        $stmt = $db->prepare('SELECT id, email, password_hash, full_name, role, is_active FROM users WHERE email = ? AND role = "admin"');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && $user['is_active'] && password_verify($password, $user['password_hash'])) {
            loginUser($user['id'], $user['email'], $user['role']);
            header('Location: index.php');
            exit;
        }
        $error = 'Invalid credentials or you do not have admin access.';
    }
}

$assets = '../dashtreme-master/assets';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin Login - <?= SITE_NAME ?></title>
  <link href="<?= $assets ?>/css/pace.min.css" rel="stylesheet"/>
  <script src="<?= $assets ?>/js/pace.min.js"></script>
  <link rel="icon" href="<?= $assets ?>/images/favicon.ico" type="image/x-icon">
  <link href="<?= $assets ?>/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/animate.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/icons.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/app-style.css" rel="stylesheet"/>
</head>
<body class="bg-theme bg-theme1">

<div id="wrapper">
  <div class="card card-authentication1 mx-auto my-5">
    <div class="card-body">
      <div class="card-content p-2">
        <div class="text-center">
          <img src="<?= $assets ?>/images/logo-icon.png" alt="logo icon">
        </div>
        <div class="card-title text-uppercase text-center py-3">Admin Sign In</div>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="">
          <div class="form-group">
            <label for="email" class="sr-only">Email</label>
            <div class="position-relative has-icon-right">
              <input type="email" id="email" name="email" class="form-control input-shadow" placeholder="Enter Email" value="<?= e($_POST['email'] ?? '') ?>" required>
              <div class="form-control-position"><i class="icon-envelope-open"></i></div>
            </div>
          </div>
          <div class="form-group">
            <label for="password" class="sr-only">Password</label>
            <div class="position-relative has-icon-right">
              <input type="password" id="password" name="password" class="form-control input-shadow" placeholder="Enter Password" required>
              <div class="form-control-position"><i class="icon-lock"></i></div>
            </div>
          </div>
          <button type="submit" class="btn btn-light btn-block">Sign In</button>
        </form>
      </div>
      <div class="card-footer text-center py-3">
        <p class="mb-0"><a href="<?= STORE_URL ?>/index.php">← Back to Store</a></p>
      </div>
    </div>
  </div>
</div>

<script src="<?= $assets ?>/js/jquery.min.js"></script>
<script src="<?= $assets ?>/js/popper.min.js"></script>
<script src="<?= $assets ?>/js/bootstrap.min.js"></script>
</body>
</html>
