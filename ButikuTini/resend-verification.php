<?php
require_once 'init.php';
require_once dirname(__DIR__) . '/includes/mail.php';
require_once dirname(__DIR__) . '/includes/email-templates.php';

// If logged in but not verified - use session user
if (isLoggedIn() && !isEmailVerified()) {
    $user = getCurrentUser();
    if (isset($_GET['send'])) {
        $token = bin2hex(random_bytes(32));
        $db = getDB();
        $stmt = $db->prepare('UPDATE users SET email_verification_token = ? WHERE id = ?');
        $stmt->execute([$token, $user['id']]);
        $link = STORE_URL . '/verify-email.php?token=' . $token;
        $body = '<p>Hi ' . e($user['full_name']) . ',</p><p>Click the link below to verify your email:</p><p><a href="' . $link . '">' . $link . '</a></p>';
        sendMail($user['email'], 'Verify your email - ' . SITE_NAME, $body);
        header('Location: verify-required.php?sent=success');
        exit;
    }
    header('Location: verify-required.php');
    exit;
}

// Not logged in - resend by email (from login page link)
$email = trim($_GET['email'] ?? '');
$sent = false;
if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $db = getDB();
    $stmt = $db->prepare('SELECT id, full_name FROM users WHERE email = ? AND role = "client" AND email_verified_at IS NULL');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user) {
        $token = bin2hex(random_bytes(32));
        $stmt = $db->prepare('UPDATE users SET email_verification_token = ? WHERE id = ?');
        $stmt->execute([$token, $user['id']]);
        $link = STORE_URL . '/verify-email.php?token=' . $token;
        $body = templateEmailVerification($user['full_name'], $link);
        sendMail($email, 'Verify your email - ' . SITE_NAME, $body);
    }
    $sent = true;
}

$pageTitle = 'Resend Verification - ' . SITE_NAME;
require_once 'includes/header.php';
?>

<div class="container padding-large py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-6">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-body p-5 text-center">
                    <?php if ($sent): ?>
                        <div class="mb-4">
                            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width:80px;height:80px">
                                <iconify-icon icon="mdi:email-send" class="text-success" style="font-size:42px"></iconify-icon>
                            </div>
                        </div>
                        <h2 class="mb-2">Email Sent!</h2>
                        <p class="text-muted mb-4">If an account exists with that email, we've sent a new verification link. Check your inbox and spam folder.</p>
                    <?php else: ?>
                        <div class="mb-4">
                            <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width:80px;height:80px">
                                <iconify-icon icon="mdi:email-arrow-right" class="text-dark" style="font-size:42px"></iconify-icon>
                            </div>
                        </div>
                        <h2 class="mb-2">Resend Verification</h2>
                        <p class="text-muted mb-4">Enter your email to receive a new verification link.</p>
                        <form method="get" class="text-start">
                            <label for="email" class="form-label small text-muted">Email address</label>
                            <input type="email" id="email" name="email" class="form-control form-control-lg mb-3" placeholder="you@example.com" required value="<?= e($_GET['email'] ?? '') ?>">
                            <button type="submit" class="btn btn-dark btn-animate w-100 py-3">Send Verification Link</button>
                        </form>
                    <?php endif; ?>
                    <a href="login.php" class="btn btn-outline-dark mt-4">Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
