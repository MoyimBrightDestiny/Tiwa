<?php
require_once __DIR__ . '/../config.php';
require_admin();

$stmt = $pdo->query('
  SELECT 
    u.*, 
    COUNT(o.id) as order_count, 
    SUM(o.total_amount) as total_spent,
    MAX(o.created_at) as last_order_date
  FROM users u 
  LEFT JOIN orders o ON u.id = o.user_id 
  WHERE u.role = "customer" 
  GROUP BY u.id 
  ORDER BY u.created_at DESC
');
$customers = $stmt->fetchAll();

$currentPage = 'customers';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customers - Admin - FixIt Depot</title>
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
      <li><a href="orders.php">Orders</a></li>
      <li><a href="customers.php" class="active">Customers</a></li>
      <li><a href="users.php">Users</a></li>
      <li><a href="contact-messages.php">Messages</a></li>
      <li><a href="settings.php">Settings</a></li>
      <li style="margin-top:1rem;"><a href="../index.php">← Back to site</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main page-enter">
    <h1>Customers (<?= count($customers) ?>)</h1>
    
    <table class="table">
      <thead>
        <tr>
          <th>Customer</th>
          <th>Joined</th>
          <th>Orders</th>
          <th>Total Spent</th>
          <th>Last Order</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($customers as $customer): ?>
          <tr>
            <td>
              <div style="font-weight:600;"><?= e($customer['name']) ?></div>
              <div style="font-size:0.8rem; color:#9ba2b2;"><?= e($customer['email']) ?></div>
            </td>
            <td><?= date('M j, Y', strtotime($customer['created_at'])) ?></td>
            <td><?= (int)$customer['order_count'] ?></td>
            <td>$<?= number_format($customer['total_spent'] ?: 0, 2) ?></td>
            <td><?= $customer['last_order_date'] ? date('M j, Y', strtotime($customer['last_order_date'])) : 'Never' ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</div>
</body>
</html>