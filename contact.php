<?php
require_once __DIR__ . '/config.php';

$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Security token mismatch. Please try again.';
    }
    // Check rate limiting for contact form
    elseif (!check_rate_limit('contact', 3, 300)) {
        $error = 'Too many contact submissions. Please wait 5 minutes before trying again.';
    }
    else {
        $name = sanitize_string($_POST['name'] ?? '', 100);
        $email = sanitize_string($_POST['email'] ?? '', 150);
        $subject = sanitize_string($_POST['subject'] ?? '', 200);
        $message = sanitize_string($_POST['message'] ?? '', 2000);

        // Validation
        if (empty($name)) {
            $error = 'Please enter your name.';
        } elseif (!validate_email($email)) {
            $error = 'Please enter a valid email address.';
        } elseif (empty($message)) {
            $error = 'Please enter your message.';
        } elseif (strlen($message) < 10) {
            $error = 'Message must be at least 10 characters long.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, $subject, $message]);
            $success = 'Thanks for reaching out. We\'ll get back to you shortly.';
            
            // Clear rate limit on successful submission
            if (isset($_SESSION['rate_limits'])) {
                unset($_SESSION['rate_limits']['contact_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown')]);
            }
        }
    }
}
include __DIR__ . '/partials/header.php';
?>
<section class="section">
  <div class="section-header">
    <div>
      <h2>Contact us</h2>
      <p>Need help finding the right part? Send us a message.</p>
    </div>
  </div>
  <div style="display:grid; grid-template-columns: minmax(0,1.1fr) minmax(0,0.9fr); gap:2rem; align-items:flex-start;">
    <div>
      <?php if ($error): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>
      <?php if ($success): ?><div class="alert alert-success"><?php echo e($success); ?></div><?php endif; ?>
      <form method="post">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="name">Name*</label>
          <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
          <label for="email">Email*</label>
          <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
          <label for="subject">Subject</label>
          <input type="text" id="subject" name="subject">
        </div>
        <div class="form-group">
          <label for="message">Message*</label>
          <textarea id="message" name="message" required></textarea>
        </div>
        <button class="btn-primary" type="submit">Send message</button>
      </form>
    </div>
    <div style="font-size:0.9rem; color:#9ba2b2;">
      <p style="margin-bottom:0.8rem;">You can also reach us at:</p>
      <p>Email: support@fixitdepot.local</p>
      <p>Phone: +1 (555) 123-4567</p>
      <p style="margin-top:0.8rem;">Hours: Monday–Saturday, 8:00–18:00</p>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>