<?php
require_once __DIR__ . '/../config.php';
require_admin();

// Dashboard metrics
$stmt = $pdo->query('SELECT COUNT(*) as count FROM products');
$productCount = $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) as count FROM orders');
$orderCount = $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) as count FROM users WHERE role = "customer"');
$customerCount = $stmt->fetchColumn();

$stmt = $pdo->query('SELECT SUM(total_amount) as revenue FROM orders WHERE status != "cancelled"');
$totalRevenue = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC LIMIT 5');
$recentOrders = $stmt->fetchAll();

$currentPage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - FixIt Depot</title>
  <link rel="stylesheet" href="../assets.css">
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar">
    <h2>FixIt <span style="color:#ff6b00;">Depot</span></h2>
    <ul class="admin-menu">
      <li><a href="index.php" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">Dashboard</a></li>
      <li><a href="products.php" class="<?= $currentPage === 'products' ? 'active' : '' ?>">Products</a></li>
      <li><a href="categories.php" class="<?= $currentPage === 'categories' ? 'active' : '' ?>">Categories</a></li>
      <li><a href="orders.php" class="<?= $currentPage === 'orders' ? 'active' : '' ?>">Orders</a></li>
      <li><a href="customers.php" class="<?= $currentPage === 'customers' ? 'active' : '' ?>">Customers</a></li>
      <li><a href="users.php" class="<?= $currentPage === 'users' ? 'active' : '' ?>">Users</a></li>
      <li><a href="contact-messages.php" class="<?= $currentPage === 'contact' ? 'active' : '' ?>">Messages</a></li>
      <li><a href="images.php" class="<?= $currentPage === 'images' ? 'active' : '' ?>">Images</a></li>
      <li><a href="settings.php" class="<?= $currentPage === 'settings' ? 'active' : '' ?>">Settings</a></li>
      <li style="margin-top:1rem;"><a href="../index.php">← Back to site</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main page-enter">
    <div style="margin-bottom:1.5rem;">
      <h1 style="font-size:1.4rem; margin-bottom:0.3rem;">Dashboard</h1>
      <p style="color:#9ba2b2; font-size:0.9rem;">Welcome back, <?= e($_SESSION['user_name']); ?>. Here's your store overview.</p>
    </div>

    <div class="grid-products" style="grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); margin-bottom:2rem;">
      <div class="card-product">
        <h3 style="color:#00d1ff;">Products</h3>
        <div style="font-size:1.8rem; font-weight:700; margin:0.5rem 0;"><?= number_format($productCount); ?></div>
        <p style="font-size:0.8rem; color:#9ba2b2;">Total items in catalog</p>
      </div>
      <div class="card-product">
        <h3 style="color:#ff6b00;">Orders</h3>
        <div style="font-size:1.8rem; font-weight:700; margin:0.5rem 0;"><?= number_format($orderCount); ?></div>
        <p style="font-size:0.8rem; color:#9ba2b2;">Total orders placed</p>
      </div>
      <div class="card-product">
        <h3 style="color:#7ee0a3;">Customers</h3>
        <div style="font-size:1.8rem; font-weight:700; margin:0.5rem 0;"><?= number_format($customerCount); ?></div>
        <p style="font-size:0.8rem; color:#9ba2b2;">Registered customers</p>
      </div>
      <div class="card-product">
        <h3 style="color:#ffd54f;">Revenue</h3>
        <div style="font-size:1.8rem; font-weight:700; margin:0.5rem 0;">$<?= number_format($totalRevenue, 0); ?></div>
        <p style="font-size:0.8rem; color:#9ba2b2;">Total sales revenue</p>
      </div>
    </div>

    <div style="margin-bottom:1.5rem;">
      <h2 style="font-size:1.1rem; margin-bottom:0.8rem;">Recent orders</h2>
      <?php if ($recentOrders): ?>
        <table class="table">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Date</th>
              <th>Amount</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentOrders as $order): ?>
              <tr>
                <td>#<?= (int)$order['id'] ?></td>
                <td><?= date('M j, H:i', strtotime($order['created_at'])) ?></td>
                <td>$<?= number_format($order['total_amount'], 2) ?></td>
                <td><span class="badge-status badge-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p style="color:#9ba2b2;">No orders yet.</p>
      <?php endif; ?>
    </div>

    <div style="display:flex; gap:1rem; flex-wrap:wrap;">
      <a href="products.php" class="btn-primary">Manage Products</a>
      <a href="orders.php" class="btn-primary">View All Orders</a>
      <a href="customers.php" class="btn-primary">Customer List</a>
    </div>
  </main>
</div>
</body>
</html>