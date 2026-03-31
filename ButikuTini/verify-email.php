<?php
require_once 'init.php';
require_once dirname(__DIR__) . '/includes/mail.php';
require_once dirname(__DIR__) . '/includes/email-templates.php';

$token = trim($_GET['token'] ?? '');
$success = false;
$error = '';

if ($token) {
    $db = getDB();
    $stmt = $db->prepare('SELECT id, email, full_name FROM users WHERE email_verification_token = ?');
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if ($user) {
        $stmt = $db->prepare('UPDATE users SET email_verified_at = NOW(), email_verification_token = NULL WHERE id = ?');
        $stmt->execute([$user['id']]);
        $success = true;
        // Send confirmation email
        $body = templateEmailVerifiedConfirmation($user['full_name']);
        sendMail($user['email'], 'Email verified – you can now place orders - ' . SITE_NAME, $body);
    } else {
        $error = 'Invalid or expired verification link.';
    }
} else {
    $error = 'No verification token provided.';
}

$pageTitle = 'Verify Email - ' . SITE_NAME;
require_once 'includes/header.php';
?>

<div class="container padding-large py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-6">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-body p-5 text-center">
                    <?php if ($success): ?>
                        <div class="verify-success-icon mb-4">
                            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width:80px;height:80px">
                                <iconify-icon icon="mdi:email-check" class="text-success" style="font-size:42px"></iconify-icon>
                            </div>
                        </div>
                        <h2 class="mb-2">Email Verified!</h2>
                        <p class="text-muted mb-4">Your account is now active. You can sign in and start placing reservations.</p>
                        <a href="login.php" class="btn btn-dark btn-animate px-4">Sign In</a>
                    <?php else: ?>
                        <div class="verify-error-icon mb-4">
                            <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width:80px;height:80px">
                                <iconify-icon icon="mdi:email-alert" class="text-danger" style="font-size:42px"></iconify-icon>
                            </div>
                        </div>
                        <h2 class="mb-2">Verification Failed</h2>
                        <p class="text-muted mb-4"><?= e($error) ?></p>
                        <div class="d-flex gap-2 justify-content-center flex-wrap">
                            <a href="resend-verification.php" class="btn btn-dark btn-animate">Resend Link</a>
                            <a href="register.php" class="btn btn-outline-dark">Register</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
