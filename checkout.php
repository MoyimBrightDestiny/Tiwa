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
        $paymentMethod = $_POST['payment_method'] ?? 'paypal';
        $allowedMethods = ['paypal', 'bitcoin'];
        if (!in_array($paymentMethod, $allowedMethods, true)) {
            $paymentMethod = 'paypal';
        }

        if (empty($address) || strlen($address) < 10) {
            $error = 'Please provide a valid shipping address (at least 10 characters).';
        } else {
        $pdo->beginTransaction();
        try {
            // Re-validate cart items against current product data and stock
            $validatedItems = [];
            $itemsTotal = 0.0;

            $productStmt = $pdo->prepare(
                'SELECT id, name, price, discount_percent, stock FROM products WHERE id = ? FOR UPDATE'
            );

            foreach ($cart as $item) {
                if (!isset($item['product_id'], $item['quantity'])) {
                    continue;
                }
                $productId = (int)$item['product_id'];
                $qty       = max(1, (int)$item['quantity']);

                $productStmt->execute([$productId]);
                $product = $productStmt->fetch();
                if (!$product) {
                    throw new Exception('One of the products in your cart is no longer available.');
                }

                $availableStock = (int)$product['stock'];
                if ($availableStock <= 0 || $qty > $availableStock) {
                    throw new Exception('Not enough stock for product: ' . $product['name']);
                }

                $unitPrice = (float)$product['price'];
                $discountPercent = (int)$product['discount_percent'];
                if ($discountPercent > 0) {
                    $unitPrice = $unitPrice * (1 - $discountPercent / 100);
                }

                $lineTotal = $unitPrice * $qty;
                $itemsTotal += $lineTotal;

                $validatedItems[] = [
                    'product_id'       => $productId,
                    'quantity'         => $qty,
                    'unit_price'       => $unitPrice,
                    'discount_percent' => $discountPercent,
                ];

                // Reduce stock now to prevent overselling
                $updateStock = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
                $updateStock->execute([$qty, $productId, $qty]);
                if ($updateStock->rowCount() === 0) {
                    throw new Exception('Stock changed while checking out. Please review your cart.');
                }
            }

            if (empty($validatedItems)) {
                throw new Exception('Your cart appears to be empty or invalid.');
            }

            // Shipping calculation
            $shippingCost = 0.0;
            if ($itemsTotal < FREE_SHIPPING_THRESHOLD) {
                $shippingCost = SHIPPING_FLAT_RATE;
            }
            $grandTotal = $itemsTotal + $shippingCost;

            // Insert order with extended fields
            $stmt = $pdo->prepare(
                'INSERT INTO orders (user_id, total_amount, payment_status, payment_method, shipping_cost, grand_total, shipping_address)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $_SESSION['user_id'],
                $itemsTotal,
                'pending',
                $paymentMethod,
                $shippingCost,
                $grandTotal,
                $address,
            ]);
            $orderId = $pdo->lastInsertId();

            // Insert order items
            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price, discount_percent) VALUES (?, ?, ?, ?, ?)');
            foreach ($validatedItems as $vItem) {
                $itemStmt->execute([
                    $orderId,
                    $vItem['product_id'],
                    $vItem['quantity'],
                    $vItem['unit_price'],
                    $vItem['discount_percent'],
                ]);
            }

            $pdo->commit();
            $_SESSION['cart'] = [];
            
            // Clear rate limit on successful order
            if (isset($_SESSION['rate_limits'])) {
                unset($_SESSION['rate_limits']['checkout_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown')]);
            }

            // Redirect to payment flow based on selected method
            if ($paymentMethod === 'paypal') {
                safe_redirect('/payment_paypal.php?order_id=' . (int)$orderId);
            } elseif ($paymentMethod === 'bitcoin') {
                safe_redirect('/payment_bitcoin.php?order_id=' . (int)$orderId);
            } else {
                $success = 'Order placed successfully!';
            }
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Something went wrong placing your order. ' . ($appEnv !== 'production' && $appDebug ? $e->getMessage() : '');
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
    <div class="form-group">
      <label>Payment method</label>
      <label style="display:block; font-size:0.9rem;">
        <input type="radio" name="payment_method" value="paypal" checked>
        PayPal (EUR)
      </label>
      <label style="display:block; font-size:0.9rem;">
        <input type="radio" name="payment_method" value="bitcoin">
        Bitcoin
      </label>
    </div>
    <button class="btn-primary" type="submit">Place order</button>
  </form>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>