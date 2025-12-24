<?php
require_once __DIR__ . '/config.php';
require_login();

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    safe_redirect('/cart.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Security token mismatch. Please try again.';
    }
    // Check rate limiting for checkout
    elseif (!check_rate_limit('checkout', 3, 300)) {
        $error = 'Too many checkout attempts. Please wait 5 minutes before trying again.';
    }
    else {
        $address = sanitize_string($_POST['address'] ?? '', 500);
        if (empty($address) || strlen($address) < 10) {
            $error = 'Please provide a valid shipping address (at least 10 characters).';
        } else {
        $pdo->beginTransaction();
        try {
            $total = 0;
            foreach ($cart as $item) {
                $price = $item['price'];
                if ((int)$item['discount_percent'] > 0) {
                    $price = $price * (1 - $item['discount_percent']/100);
                }
                $total += $price * $item['quantity'];
            }

            $stmt = $pdo->prepare('INSERT INTO orders (user_id, total_amount, shipping_address) VALUES (?, ?, ?)');
            $stmt->execute([$_SESSION['user_id'], $total, $address]);
            $orderId = $pdo->lastInsertId();

            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price, discount_percent) VALUES (?, ?, ?, ?, ?)');
            foreach ($cart as $item) {
                $price = $item['price'];
                if ((int)$item['discount_percent'] > 0) {
                    $price = $price * (1 - $item['discount_percent']/100);
                }
                $itemStmt->execute([$orderId, $item['product_id'], $item['quantity'], $price, $item['discount_percent']]);
            }

            $pdo->commit();
            $_SESSION['cart'] = [];
            $success = 'Order placed successfully!';
            
            // Clear rate limit on successful order
            if (isset($_SESSION['rate_limits'])) {
                unset($_SESSION['rate_limits']['checkout_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown')]);
            }
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Something went wrong placing your order.';
        }
        }
    }
}

include __DIR__ . '/partials/header.php';
?>
<section class="section">
  <div class="section-header">
    <div>
      <h2>Checkout</h2>
      <p>Confirm your details and shipping address.</p>
    </div>
  </div>
  <?php if ($error): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success"><?php echo e($success); ?></div><?php endif; ?>
  <?php if (!$success): ?>
  <form method="post" style="max-width:520px;">
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="address">Shipping address</label>
      <textarea id="address" name="address" required></textarea>
    </div>
    <button class="btn-primary" type="submit">Place order</button>
  </form>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>