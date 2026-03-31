<?php
require_once 'init.php';
requireAdmin();
require_once dirname(__DIR__) . '/includes/reminders.php';
require_once dirname(__DIR__) . '/includes/email-templates.php';

// Preview - must output and exit before any HTML
if (isset($_GET['preview'])) {
    $p = $_GET['preview'];
    if ($p === '10d') {
        header('Content-Type: text/html; charset=UTF-8');
        $items = [['product_name' => 'Sample Product', 'size' => 'M', 'color' => 'Black', 'quantity' => 1, 'total' => 40]];
        echo templateReminder10Days('Alex', 'AB20250324-ABC123', 'Saturday, March 30, 2025', itemsToHtml($items), '$40.00');
        exit;
    }
    if ($p === '14d') {
        header('Content-Type: text/html; charset=UTF-8');
        $items = [['product_name' => 'Sample Product', 'size' => 'L', 'color' => 'White', 'quantity' => 2, 'total' => 80]];
        echo templateReminder14Days('Alex', 'AB20250324-ABC123', itemsToHtml($items), '$80.00');
        exit;
    }
    if ($p === 'weekly') {
        header('Content-Type: text/html; charset=UTF-8');
        $products = getProducts(4);
        $html = '';
        foreach ($products as $prod) {
            $img = !empty($prod['image']) ? (STORE_URL . '/images/' . $prod['image']) : (STORE_URL . '/images/item1.jpg');
            $url = STORE_URL . '/product.php?id=' . $prod['id'];
            $price = getProductPrice($prod);
            $html .= '<div class="product-card"><a href="' . $url . '"><img src="' . $img . '" alt=""></a><div class="info"><strong>' . e($prod['name']) . '</strong><br>' . formatPrice($price) . '</div></div>';
        }
        echo templateWeeklyNewProducts('Alex', $html);
        exit;
    }
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $testEmail = trim($_POST['test_email'] ?? SHOP_EMAIL);
    if (empty($testEmail)) $testEmail = defined('SHOP_EMAIL') ? SHOP_EMAIL : '';

    if ($action === 'preview_10d') {
        header('Content-Type: text/html; charset=UTF-8');
        $items = [['product_name' => 'Sample Product', 'size' => 'M', 'color' => 'Black', 'quantity' => 1, 'total' => 40]];
        echo templateReminder10Days('Alex', 'AB20250324-ABC123', 'Saturday, March 30, 2025', itemsToHtml($items), '$40.00');
        exit;
    }
    if ($action === 'preview_14d') {
        header('Content-Type: text/html; charset=UTF-8');
        $items = [['product_name' => 'Sample Product', 'size' => 'L', 'color' => 'White', 'quantity' => 2, 'total' => 80]];
        echo templateReminder14Days('Alex', 'AB20250324-ABC123', itemsToHtml($items), '$80.00');
        exit;
    }
    if ($action === 'preview_weekly') {
        header('Content-Type: text/html; charset=UTF-8');
        $products = getProducts(4);
        $html = '';
        foreach ($products as $p) {
            $img = !empty($p['image']) ? (STORE_URL . '/images/' . $p['image']) : (STORE_URL . '/images/item1.jpg');
            $url = STORE_URL . '/product.php?id=' . $p['id'];
            $price = getProductPrice($p);
            $html .= '<div class="product-card"><a href="' . $url . '"><img src="' . $img . '" alt=""></a><div class="info"><strong>' . e($p['name']) . '</strong><br>' . formatPrice($price) . '</div></div>';
        }
        echo templateWeeklyNewProducts('Alex', $html);
        exit;
    }
    if ($action === 'test_email') {
        require_once dirname(__DIR__) . '/includes/mail.php';
        $items = [['product_name' => 'Sample Product', 'size' => 'M', 'color' => 'Black', 'quantity' => 1, 'total' => 40]];
        $body = templateReminder10Days('Test Customer', 'AB20250324-TEST', 'Saturday, March 30, 2025', itemsToHtml($items), '$40.00');
        if (sendMail($testEmail, '[TEST] Email preview - ' . SITE_NAME, $body)) {
            $message = 'Test email sent to ' . e($testEmail);
        } else {
            $error = 'Could not send test email. Check SMTP settings.';
        }
    }
    if ($action === 'run_10d') {
        $r = runReminder10Days(false);
        $message = '10-day reminders: sent to ' . $r['count'] . ' customer(s).' . ($r['count'] > 0 ? ' Admin notified.' : '');
    }
    if ($action === 'run_14d') {
        $r = runReminder14Days(false);
        $message = '14-day reminders: sent to ' . $r['count'] . ' customer(s).';
    }
    if ($action === 'run_weekly') {
        $r = runWeeklyNewProducts(false);
        $message = 'Weekly new products email: sent to ' . $r['count'] . ' recipient(s).';
    }
}

$orders10 = getOrdersFor10DayReminder();
$orders14 = getOrdersFor14DayReminder();
$recipientsCount = count(getWeeklyEmailRecipients());
$assets = '../dashtreme-master/assets';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Email Reminders - <?= SITE_NAME ?> Admin</title>
  <link href="<?= $assets ?>/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/icons.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/sidebar-menu.css" rel="stylesheet"/>
  <link href="<?= $assets ?>/css/app-style.css" rel="stylesheet"/>
</head>
<body class="bg-theme bg-theme1">
<div id="wrapper">
  <div id="sidebar-wrapper"><div class="brand-logo"><a href="index.php"><h5 class="logo-text"><?= SITE_NAME ?></h5></a></div>
    <ul class="sidebar-menu"><li><a href="index.php">Dashboard</a></li><li><a href="products.php">Products</a></li><li><a href="categories.php">Categories</a></li><li><a href="orders.php">Orders</a></li><li><a href="users.php">Users</a></li><li><a href="emails.php"><i class="zmdi zmdi-email"></i> Email Reminders</a></li><li><a href="<?= STORE_URL ?>/index.php" target="_blank">View Store</a></li><li><a href="logout.php">Logout</a></li></ul>
  </div>
  <div class="content-wrapper">
    <div class="container-fluid p-4">
      <h2>Email Reminders</h2>
      <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

      <div class="row mt-3">
        <div class="col-md-6">
          <div class="card">
            <div class="card-header bg-primary text-white">10-Day Reservation Reminder</div>
            <div class="card-body">
              <p class="text-muted">Sends to customers with pending reservations (every 10 days). You receive an email too.</p>
              <p><strong><?= count($orders10) ?></strong> order(s) eligible</p>
              <div class="d-flex gap-2 flex-wrap">
                <form method="post" class="d-inline">
                  <input type="hidden" name="action" value="run_10d">
                  <button type="submit" class="btn btn-primary">Send Now</button>
                </form>
                <a href="emails.php?preview=10d" target="_blank" class="btn btn-outline-secondary">Preview</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card">
            <div class="card-header bg-info text-white">14-Day Reservation Reminder</div>
            <div class="card-body">
              <p class="text-muted">Reminds customers about their reserved orders (every 14 days).</p>
              <p><strong><?= count($orders14) ?></strong> order(s) eligible</p>
              <div class="d-flex gap-2 flex-wrap">
                <form method="post" class="d-inline">
                  <input type="hidden" name="action" value="run_14d">
                  <button type="submit" class="btn btn-info text-white">Send Now</button>
                </form>
                <a href="emails.php?preview=14d" target="_blank" class="btn btn-outline-secondary">Preview</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row mt-3">
        <div class="col-md-6">
          <div class="card">
            <div class="card-header bg-success text-white">Weekly New Products</div>
            <div class="card-body">
              <p class="text-muted">Sends customers & newsletter subscribers about new models (every week).</p>
              <p><strong><?= $recipientsCount ?></strong> recipient(s)</p>
              <div class="d-flex gap-2 flex-wrap">
                <form method="post" class="d-inline">
                  <input type="hidden" name="action" value="run_weekly">
                  <button type="submit" class="btn btn-success">Send Now</button>
                </form>
                <a href="emails.php?preview=weekly" target="_blank" class="btn btn-outline-secondary">Preview</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">Test Email</div>
            <div class="card-body">
              <p class="text-muted">Send a test email to see how it looks in your inbox.</p>
              <form method="post" class="d-flex gap-2 align-items-end">
                <input type="hidden" name="action" value="test_email">
                <div class="flex-grow-1">
                  <label class="form-label small">Email address</label>
                  <input type="email" name="test_email" class="form-control" value="<?= e(SHOP_EMAIL) ?>" placeholder="your@email.com" required>
                </div>
                <button type="submit" class="btn btn-dark">Send Test</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <div class="card mt-4">
        <div class="card-header">Setup cron (optional)</div>
        <div class="card-body">
          <p>To run reminders automatically, add a cron job or Windows Task Scheduler:</p>
          <pre class="bg-light p-3 rounded"><code>php <?= str_replace('/', DIRECTORY_SEPARATOR, ROOT_PATH . '/cron-reminders.php') ?></code></pre>
          <p class="text-muted small mb-0">Run daily. The script checks 10d/14d/weekly schedules internally.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="<?= $assets ?>/js/jquery.min.js"></script>
<script src="<?= $assets ?>/js/bootstrap.min.js"></script>
</body>
</html>
