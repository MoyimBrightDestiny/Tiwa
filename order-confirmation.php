<?php
require_once __DIR__ . '/config.php';
require_login();

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// Load order and ensure it belongs to user
$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    echo 'Order not found.';
    exit;
}

// Load items
$itemStmt = $pdo->prepare('SELECT oi.*, p.name as product_name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?');
$itemStmt->execute([$orderId]);
$orderItems = $itemStmt->fetchAll();

include __DIR__ . '/partials/header.php';
?>
<section class="section">
  <div class="section-header">
    <div>
      <h2>Order confirmation</h2>
      <p>Thank you for your order. Here are the details.</p>
    </div>
  </div>
  <div style="margin-bottom:1.5rem; font-size:0.9rem; color:#9ba2b2;">
    <p><strong>Order ID:</strong> #<?php echo (int)$order['id']; ?></p>
    <p><strong>Date:</strong> <?php echo date('M j, Y H:i', strtotime($order['created_at'])); ?></p>
    <p><strong>Status:</strong> <?php echo e($order['status']); ?></p>
    <p><strong>Payment status:</strong> <?php echo e($order['payment_status'] ?? 'pending'); ?></p>
  </div>
  <h3 style="margin-bottom:0.8rem;">Items</h3>
  <table class="table">
    <thead>
      <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($orderItems as $item): ?>
        <tr>
          <td><?php echo e($item['product_name']); ?></td>
          <td><?php echo (int)$item['quantity']; ?></td>
          <td>€<?php echo number_format($item['unit_price'], 2); ?></td>
          <td>€<?php echo number_format($item['unit_price'] * $item['quantity'], 2); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div style="text-align:right; margin-top:1rem; font-size:1rem;">
    <?php $shipping = $order['shipping_cost'] ?? 0; ?>
    <p>Shipping: €<?php echo number_format($shipping, 2); ?></p>
    <?php $displayTotal = ($order['grand_total'] ?? 0) > 0 ? $order['grand_total'] : $order['total_amount']; ?>
    <p><strong>Total paid (or due): €<?php echo number_format($displayTotal, 2); ?></strong></p>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
