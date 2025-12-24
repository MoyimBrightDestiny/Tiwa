<?php
require_once __DIR__ . '/../config.php';
require_admin();

// Get some basic stats for display
$stmt = $pdo->query('SELECT COUNT(*) FROM products');
$productCount = $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) FROM categories');
$categoryCount = $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) FROM orders');
$orderCount = $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) FROM users WHERE role = "customer"');
$customerCount = $stmt->fetchColumn();

$currentPage = 'settings';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Settings - Admin - FixIt Depot</title>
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
      <li><a href="customers.php">Customers</a></li>
      <li><a href="users.php">Users</a></li>
      <li><a href="contact-messages.php">Messages</a></li>
      <li><a href="settings.php" class="active">Settings</a></li>
      <li style="margin-top:1rem;"><a href="../index.php">← Back to site</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main page-enter">
    <h1>Settings & Analytics</h1>
    
    <div style="margin-bottom:2rem;">
      <h2 style="font-size:1.1rem; margin-bottom:1rem;">Store Overview</h2>
      <div class="grid-products" style="grid-template-columns: repeat(auto-fit, minmax(180px,1fr));">
        <div style="background:var(--bg-alt); padding:1rem; border-radius:8px;">
          <div style="color:#00d1ff; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.05em;">Products</div>
          <div style="font-size:1.5rem; font-weight:700; margin:0.3rem 0;"><?= $productCount ?></div>
        </div>
        <div style="background:var(--bg-alt); padding:1rem; border-radius:8px;">
          <div style="color:#ff6b00; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.05em;">Categories</div>
          <div style="font-size:1.5rem; font-weight:700; margin:0.3rem 0;"><?= $categoryCount ?></div>
        </div>
        <div style="background:var(--bg-alt); padding:1rem; border-radius:8px;">
          <div style="color:#7ee0a3; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.05em;">Orders</div>
          <div style="font-size:1.5rem; font-weight:700; margin:0.3rem 0;"><?= $orderCount ?></div>
        </div>
        <div style="background:var(--bg-alt); padding:1rem; border-radius:8px;">
          <div style="color:#ffd54f; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.05em;">Customers</div>
          <div style="font-size:1.5rem; font-weight:700; margin:0.3rem 0;"><?= $customerCount ?></div>
        </div>
      </div>
    </div>

    <div style="margin-bottom:2rem;">
      <h2 style="font-size:1.1rem; margin-bottom:1rem;">Quick Actions</h2>
      <div style="display:flex; gap:1rem; flex-wrap:wrap;">
        <a href="products.php?action=create" class="btn-primary">Add New Product</a>
        <a href="categories.php?action=create" class="btn-primary">Add Category</a>
        <a href="orders.php" class="btn-primary">Manage Orders</a>
      </div>
    </div>

    <div>
      <h2 style="font-size:1.1rem; margin-bottom:1rem;">System Info</h2>
      <div style="background:var(--bg-alt); padding:1.2rem; border-radius:8px; font-family:monospace; font-size:0.85rem;">
        <p>PHP Version: <?= PHP_VERSION ?></p>
        <p>Database: MySQL via PDO</p>
        <p>Admin User: <?= e($_SESSION['user_name']) ?></p>
        <p>Login Time: <?= date('M j, Y H:i') ?></p>
      </div>
    </div>
  </main>
</div>
</body>
</html>