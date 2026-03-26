<?php
require_once __DIR__ . '/config.php';
require_login();

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
include __DIR__ . '/partials/header.php';
?>
<section class="section">
  <div class="section-header">
    <div>
      <h2>My orders</h2>
      <p>Track your recent purchases.</p>
    </div>
  </div>
  <?php if (!$orders): ?>
    <p style="color:#9ba2b2;">You haven\'t placed any orders yet.</p>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Date</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
          <tr>
            <td>#<?php echo (int)$order['id']; ?></td>
            <td><?php echo date('M j, Y H:i', strtotime($order['created_at'])); ?></td>
            <?php $displayTotal = ($order['grand_total'] ?? 0) > 0 ? $order['grand_total'] : $order['total_amount']; ?>
            <td>€<?php echo number_format($displayTotal, 2); ?></td>
            <td><span class="badge-status badge-<?php echo e($order['status']); ?>"><?php echo e($order['status']); ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>