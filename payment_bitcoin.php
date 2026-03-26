<?php
require_once __DIR__ . '/config.php';
require_login();

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    echo 'Order not found.';
    exit;
}

if (($order['payment_status'] ?? 'pending') === 'paid') {
    safe_redirect('/order-confirmation.php?order_id=' . $orderId);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TODO: Integrate with your chosen Bitcoin payment provider (e.g. BTCPay, Coinbase Commerce).
    // For now we simulate a confirmed BTC payment.

    $payRef = 'BTC-' . uniqid();
    $update = $pdo->prepare('UPDATE orders SET payment_status = ?, payment_method = ?, payment_reference = ?, status = ? WHERE id = ? AND user_id = ?');
    $update->execute([
        'paid',
        'bitcoin',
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
      <h2>Pay with Bitcoin</h2>
      <p>Simulated Bitcoin payment flow.</p>
    </div>
  </div>
  <p style="color:#9ba2b2; font-size:0.95rem; max-width:640px;">
    Order #<?php echo (int)$order['id']; ?> —
    Total: <strong>€<?php echo number_format(($order['grand_total'] ?? $order['total_amount']), 2); ?></strong>
  </p>
  <p style="color:#9ba2b2; font-size:0.9rem; max-width:640px; margin-top:0.5rem;">
    In production, this page should either display a Bitcoin invoice from your
    payment provider or redirect to their hosted checkout. Once the payment is
    confirmed via webhook or callback, mark the order as paid.
  </p>
  <form method="post" style="margin-top:1.5rem;">
    <?= csrf_field() ?>
    <button type="submit" class="btn-primary">Simulate Bitcoin Payment</button>
  </form>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
