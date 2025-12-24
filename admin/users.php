<?php
require_once __DIR__ . '/../config.php';
require_admin();

$stmt = $pdo->query('SELECT * FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll();

$currentPage = 'users';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Users - Admin - FixIt Depot</title>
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
      <li><a href="users.php" class="active">Users</a></li>
      <li><a href="contact-messages.php">Messages</a></li>
      <li><a href="settings.php">Settings</a></li>
      <li style="margin-top:1rem;"><a href="../index.php">← Back to site</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main page-enter">
    <h1>All Users (<?= count($users) ?>)</h1>
    
    <table class="table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Joined</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $user): ?>
          <tr>
            <td style="font-weight:600;"><?= e($user['name']) ?></td>
            <td><?= e($user['email']) ?></td>
            <td>
              <span class="badge-status <?= $user['role'] === 'admin' ? 'badge-completed' : 'badge-pending' ?>">
                <?= e($user['role']) ?>
              </span>
            </td>
            <td><?= date('M j, Y H:i', strtotime($user['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</div>
</body>
</html>