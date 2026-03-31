<?php
require_once 'init.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: ' . ADMIN_URL . '/index.php');
    } else {
        $r = $_GET['redirect'] ?? $_SESSION['redirect_after_login'] ?? null;
        header('Location: ' . ($r && strpos($r, 'http') !== 0 ? (STORE_URL . '/' . ltrim($r, '/')) : ($r ?: 'index.php')));
    }
    exit;
}
if (isset($_GET['redirect'])) $_SESSION['redirect_after_login'] = $_GET['redirect'];

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password.';
    } else {
        $db = getDB();
        $stmt = $db->prepare('SELECT id, email, password_hash, full_name, role, is_active, email_verified_at FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && $user['is_active'] && password_verify($password, $user['password_hash'])) {
            if ($user['role'] === 'client' && empty($user['email_verified_at'])) {
                $error = 'Please verify your email first. Check your inbox. <a href="resend-verification.php?email=' . urlencode($email) . '">Resend verification link</a>';
            } else {
            loginUser($user['id'], $user['email'], $user['role']);
            $redirect = $_SESSION['redirect_after_login'] ?? null;
            unset($_SESSION['redirect_after_login']);
            if ($redirect && strpos($redirect, '/admin/') !== false && $user['role'] === 'admin') {
                header('Location: ' . $redirect);
            } elseif ($user['role'] === 'admin') {
                header('Location: ' . ADMIN_URL . '/index.php');
            } else {
                $go = $redirect ?? ($_GET['redirect'] ?? null);
                header('Location: ' . ($go ? (strpos($go, 'http') === 0 ? $go : (STORE_URL . '/' . ltrim($go, '/'))) : 'index.php'));
            }
            exit;
            }
        }
        if (empty($error)) $error = 'Invalid email or password.';
    }
}

$pageTitle = 'Login - ' . SITE_NAME;
require_once 'includes/header.php';
?>

<div class="container padding-large py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4">
                <h2 class="text-center mb-4">Sign In</h2>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <form method="post" action="">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= e($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 btn-animate">Sign In</button>
                </form>
                <p class="text-center mt-3 mb-0">Don't have an account? <a href="register.php">Sign Up</a></p>
                <?php if (isLoggedIn() && isAdmin()): ?>
                <p class="text-center mt-2"><a href="<?= ADMIN_URL ?>/index.php">Go to Admin</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
