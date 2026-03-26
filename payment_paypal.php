<?php
require_once __DIR__ . '/config.php';
require_login();

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// Load order and ensure it belongs to the logged-in user
$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    echo 'Order not found.';
    exit;
}

// If already paid, send to confirmation
if (($order['payment_status'] ?? 'pending') === 'paid') {
    safe_redirect('/order-confirmation.php?order_id=' . $orderId);
}

// Simulated PayPal flow: in production, replace this with real PayPal integration.
// This file is structured so you can drop in actual API calls later.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TODO: Call PayPal API to capture payment and verify success.
    // For now, we simulate a successful payment.

    $payRef = 'PAYPAL-' . uniqid();
    $update = $pdo->prepare('UPDATE orders SET payment_status = ?, payment_method = ?, payment_reference = ?, status = ? WHERE id = ? AND user_id = ?');
    $update->execute([
        'paid',
        'paypal',
        $payRef,
        'processing',
        $orderId,
        $_SESSION['user_id'],
    ]);

    safe_redirect('/order-confirmation.php?order_id=' . $orderId);
}

include __DIR__ . '/partials/header.php';
?>
<section class="section">
  <div class="section-header">
    <div>
      <h2>Pay with PayPal</h2>
      <p>Complete your payment securely in EUR.</p>
    </div>
  </div>
  <p style="color:#9ba2b2; font-size:0.95rem; max-width:640px;">
    Order #<?php echo (int)$order['id']; ?> —
    Total: <strong>€<?php echo number_format(($order['grand_total'] ?? $order['total_amount']), 2); ?></strong>
  </p>
  <p style="color:#9ba2b2; font-size:0.9rem; max-width:640px; margin-top:0.5rem;">
    This environment uses a simulated PayPal flow. In a real deployment, you would
    redirect the customer to PayPal, then handle the return/webhook to confirm
    the payment before marking the order as paid.
  </p>
  <form method="post" style="margin-top:1.5rem;">
    <?= csrf_field() ?>
    <button type="submit" class="btn-primary">Simulate PayPal Payment</button>
  </form>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
