<?php
require_once __DIR__ . '/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Security token mismatch. Please try again.';
    }
    // Check rate limiting
    elseif (!check_rate_limit('login', 5, 300)) {
        $error = 'Too many login attempts. Please wait 5 minutes before trying again.';
    }
    else {
        $email = sanitize_string($_POST['email'] ?? '', 150);
        $password = $_POST['password'] ?? '';

        if (!validate_email($email)) {
            $error = 'Please enter a valid email address.';
        } elseif (empty($password)) {
            $error = 'Please enter your password.';
        } else {
            $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                // Regenerate session ID after successful login
                session_regenerate_id(true);
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['login_time'] = time();
                
                // Clear rate limit on successful login
                if (isset($_SESSION['rate_limits'])) {
                    unset($_SESSION['rate_limits']['login_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown')]);
                }
                
                if ($user['role'] === 'admin') {
                    header('Location: admin/index.php');
                    exit;
                } else {
                    header('Location: index.php');
                    exit;
                }
            } else {
                $error = 'Invalid email or password.';
            }
        }
    }
}
include __DIR__ . '/partials/header.php';
?>
<div class="form-card">
  <h2 style="margin-bottom:1rem;">Login</h2>
  <?php if ($error): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
    </div>
    <button class="btn-primary" type="submit" style="width:100%; margin-top:0.5rem;">Sign in</button>
    <p style="margin-top:0.8rem; font-size:0.85rem; color:#9ba2b2;">No account yet? <a href="register.php" style="color:#00d1ff;">Register</a></p>
  </form>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
