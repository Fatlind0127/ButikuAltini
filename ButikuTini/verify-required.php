<?php
require_once 'init.php';
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}
if (isEmailVerified()) {
    header('Location: index.php');
    exit;
}
$user = getCurrentUser();
$pageTitle = 'Verify Your Email - ' . SITE_NAME;
require_once 'includes/header.php';
?>

<div class="container padding-large py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-6">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-body p-5 text-center">
                    <div class="verify-pending-icon mb-4">
                        <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width:80px;height:80px">
                            <iconify-icon icon="mdi:email-outline" class="text-dark" style="font-size:42px"></iconify-icon>
                        </div>
                    </div>
                    <h2 class="mb-2">Check Your Email</h2>
                    <p class="text-muted mb-3">We've sent a verification link to:</p>
                    <p class="fw-semibold mb-4 text-break"><?= e($user['email']) ?></p>
                    <p class="small text-muted mb-4">Click the link in the email to verify your account. Don't forget to check your spam folder.</p>
                    <hr class="my-4">
                    <p class="small mb-2">Didn't receive the email?</p>
                    <a href="resend-verification.php?send=1" class="btn btn-dark btn-animate mb-3">Resend Verification Link</a>
                    <?php if (isset($_GET['sent'])): ?>
                    <p class="mt-2 small <?= $_GET['sent'] === 'success' ? 'text-success' : 'text-danger' ?>">
                        <?= $_GET['sent'] === 'success' ? '✓ Verification email sent! Check your inbox.' : 'Could not send email. Try again later.' ?>
                    </p>
                    <?php endif; ?>
                    <hr class="my-4">
                    <a href="logout.php" class="btn btn-outline-dark btn-sm">Sign Out</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
