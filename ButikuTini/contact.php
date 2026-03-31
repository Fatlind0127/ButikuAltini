<?php
require_once 'init.php';
require_once dirname(__DIR__) . '/includes/mail.php';

$form = [
  'name' => '',
  'email' => '',
  'message' => ''
];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $form['name'] = trim($_POST['name'] ?? '');
  $form['email'] = trim($_POST['email'] ?? '');
  $form['message'] = trim($_POST['message'] ?? '');

  if ($form['name'] === '' || $form['email'] === '' || $form['message'] === '') {
    $error = 'Please fill in all fields.';
  } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
    $error = 'Please enter a valid email address.';
  } elseif (strlen($form['message']) < 10) {
    $error = 'Message must be at least 10 characters.';
  } else {
    if (sendContactMail($form['name'], $form['email'], $form['message'])) {
      $success = 'Message sent successfully. We will contact you soon.';
      $form = ['name' => '', 'email' => '', 'message' => ''];
    } else {
      $error = 'Could not send your message right now. Please try again later.';
    }
  }
}

$pageTitle = 'Contact - ' . SITE_NAME;
require_once 'includes/header.php';
?>

<div class="container padding-large py-5 my-5">
  <div class="row justify-content-center">
    <div class="col-lg-7 col-md-9" data-aos="fade-up">
      <div class="text-center mb-4">
        <h2 class="mb-2">Contact Us</h2>
        <p class="text-muted mb-0">Send us a message and we will get back to you as soon as possible.</p>
      </div>

      <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-dark text-white py-3">
          <strong>Get In Touch</strong>
        </div>
        <div class="card-body p-4 p-md-5">
          <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
          <?php endif; ?>
          <?php if ($success): ?>
            <div class="alert alert-success"><?= e($success) ?></div>
          <?php endif; ?>

          <form method="post" action="">
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" class="form-control form-control-lg" id="name" name="name" value="<?= e($form['name']) ?>" required>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control form-control-lg" id="email" name="email" value="<?= e($form['email']) ?>" required>
            </div>
            <div class="mb-4">
              <label for="message" class="form-label">Message</label>
              <textarea class="form-control" id="message" name="message" rows="6" required><?= e($form['message']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-dark w-100 btn-animate py-3">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
