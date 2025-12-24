<?php
require_once __DIR__ . '/config.php';

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Security token mismatch. Please try again.';
    }
    // Check rate limiting for registration
    elseif (!check_rate_limit('register', 3, 600)) {
        $error = 'Too many registration attempts. Please wait 10 minutes before trying again.';
    }
    else {
        $name = sanitize_string($_POST['name'] ?? '', 100);
        $email = sanitize_string($_POST['email'] ?? '', 150);
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';

        // Validation
        if (empty($name)) {
            $error = 'Please enter your name.';
        } elseif (!validate_email($email)) {
            $error = 'Invalid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($password !== $password2) {
            $error = 'Passwords do not match.';
        } else {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'An account with this email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, "customer")');
                $stmt->execute([$name, $email, $hash]);
                $success = 'Account created. You can now log in.';
                
                // Clear rate limit on successful registration
                if (isset($_SESSION['rate_limits'])) {
                    unset($_SESSION['rate_limits']['register_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown')]);
                }
            }
        }
    }
}
include __DIR__ . '/partials/header.php';
?>
<div class="form-card">
  <h2 style="margin-bottom:1rem;">Create account</h2>
  <?php if ($error): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success"><?php echo e($success); ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="name">Full name</label>
      <input type="text" id="name" name="name" required>
    </div>
    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
    </div>
    <div class="form-group">
      <label for="password2">Confirm password</label>
      <input type="password" id="password2" name="password2" required>
    </div>
    <button class="btn-primary" type="submit" style="width:100%; margin-top:0.5rem;">Register</button>
    <p style="margin-top:0.8rem; font-size:0.85rem; color:#9ba2b2;">Already have an account? <a href="login.php" style="color:#00d1ff;">Login</a></p>
  </form>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
