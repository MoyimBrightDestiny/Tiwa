<?php
require_once __DIR__ . '/../config.php';
require_admin();

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update_status' && $id) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Security token mismatch. Please try again.';
    } else {
        $status = $_POST['status'] ?? '';
        if (in_array($status, ['pending', 'processing', 'shipped', 'completed', 'cancelled'])) {
            $stmt = $pdo->prepare('UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?');
            $stmt->execute([$status, $id]);
            admin_log('update_status', 'order', $id, ['status' => $status]);
            $success = 'Order status updated successfully.';
            $action = 'list';
        }
    }
}

if ($action === 'list') {
    $stmt = $pdo->query('SELECT o.*, u.name as customer_name, u.email as customer_email FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC');
    $orders = $stmt->fetchAll();
} elseif ($action === 'view' && $id) {
    $stmt = $pdo->prepare('SELECT o.*, u.name as customer_name, u.email as customer_email FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = ?');
    $stmt->execute([$id]);
    $order = $stmt->fetch();
    
    if ($order) {
        $stmt = $pdo->prepare('SELECT oi.*, p.name as product_name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?');
        $stmt->execute([$id]);
        $orderItems = $stmt->fetchAll();
    } else {
        $action = 'list';
        $error = 'Order not found.';
    }
}

$currentPage = 'orders';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orders - Admin - FixIt Depot</title>
  <link rel="stylesheet" href="../assets.css">
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar">
    <h2>FixIt <span style="color:#ff6b00;">Depot</span></h2>
    <ul class="admin-menu">
      <li><a href="index.php">Dashboard</a></li>
      <li><a href="products.php">Products</a></li>
      <li><a href="categories.php">Categories</a></li>
      <li><a href="orders.php" class="active">Orders</a></li>
      <li><a href="customers.php">Customers</a></li>
      <li><a href="users.php">Users</a></li>
      <li><a href="contact-messages.php">Messages</a></li>
      <li><a href="settings.php">Settings</a></li>
      <li style="margin-top:1rem;"><a href="../index.php">← Back to site</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main page-enter">
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    
    <?php if ($action === 'list'): ?>
      <h1>Orders (<?= count($orders) ?>)</h1>
      
      <table class="table">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td>#<?= (int)$o['id'] ?></td>
              <td>
                <div style="font-weight:600;"><?= e($o['customer_name']) ?></div>
                <div style="font-size:0.8rem; color:#9ba2b2;"><?= e($o['customer_email']) ?></div>
              </td>
              <td><?= date('M j, Y H:i', strtotime($o['created_at'])) ?></td>
              <?php $displayTotal = (isset($o['grand_total']) && $o['grand_total'] > 0) ? $o['grand_total'] : $o['total_amount']; ?>
              <td>€<?= number_format($displayTotal, 2) ?></td>
              <td><?= e($o['payment_status'] ?? 'pending') ?></td>
              <td><span class="badge-status badge-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
              <td>
                <a href="?action=view&id=<?= (int)$o['id'] ?>" style="color:#00d1ff; font-size:0.85rem;">View</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    
    <?php elseif ($action === 'view' && isset($order)): ?>
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
        <h1>Order #<?= (int)$order['id'] ?></h1>
        <a href="?action=list" style="color:#9ba2b2;">← Back to orders</a>
      </div>
      
      <div style="display:grid; grid-template-columns: minmax(0,1fr) minmax(0,0.8fr); gap:2rem;">
        <div>
          <h3 style="margin-bottom:0.8rem;">Order Items</h3>
          <table class="table">
            <thead>
              <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($orderItems as $item): ?>
                <tr>
                  <td><?= e($item['product_name']) ?></td>
                  <td><?= (int)$item['quantity'] ?></td>
                  <td>€<?= number_format($item['unit_price'], 2) ?></td>
                  <td>€<?= number_format($item['unit_price'] * $item['quantity'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <div style="text-align:right; margin-top:0.8rem; font-size:1.1rem; font-weight:600;">
            <?php $displayTotal = ($order['grand_total'] ?? 0) > 0 ? $order['grand_total'] : $order['total_amount']; ?>
            Total: €<?= number_format($displayTotal, 2) ?>
          </div>
        </div>
        
        <div>
          <h3 style="margin-bottom:0.8rem;">Order Details</h3>
          <div style="background:var(--bg-alt); padding:1rem; border-radius:8px;">
            <p><strong>Customer:</strong> <?= e($order['customer_name']) ?></p>
            <p><strong>Email:</strong> <?= e($order['customer_email']) ?></p>
            <p><strong>Date:</strong> <?= date('M j, Y H:i', strtotime($order['created_at'])) ?></p>
            <p><strong>Status:</strong> <span class="badge-status badge-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></p>
            <p><strong>Payment Status:</strong> <?= e($order['payment_status'] ?? 'pending') ?></p>
            <?php if (!empty($order['payment_method'])): ?>
              <p><strong>Payment Method:</strong> <?= e($order['payment_method']) ?></p>
            <?php endif; ?>
            <?php if (!empty($order['payment_reference'])): ?>
              <p><strong>Payment Ref:</strong> <?= e($order['payment_reference']) ?></p>
            <?php endif; ?>
            <?php $shippingCost = $order['shipping_cost'] ?? 0; ?>
            <p><strong>Shipping Cost:</strong> €<?= number_format($shippingCost, 2) ?></p>
            <p><strong>Shipping Address:</strong><br><?= nl2br(e($order['shipping_address'])) ?></p>
          </div>
          
          <h4 style="margin:1.5rem 0 0.8rem;">Update Status</h4>
          <form method="post" action="?action=update_status&id=<?= (int)$order['id'] ?>">
            <?= csrf_field() ?>
            <div class="form-group">
              <select name="status" onchange="this.form.submit()">
                <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
              </select>
            </div>
          </form>
        </div>
      </div>
    <?php endif; ?>
  </main>
</div>
</body>
</html>