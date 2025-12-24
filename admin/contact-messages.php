<?php
require_once __DIR__ . '/../config.php';
require_admin();

$stmt = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC');
$messages = $stmt->fetchAll();

$currentPage = 'contact';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Messages - Admin - FixIt Depot</title>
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
      <li><a href="contact-messages.php" class="active">Messages</a></li>
      <li><a href="settings.php">Settings</a></li>
      <li style="margin-top:1rem;"><a href="../index.php">← Back to site</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main page-enter">
    <h1>Contact Messages (<?= count($messages) ?>)</h1>
    
    <?php if ($messages): ?>
      <div style="display:grid; gap:1rem;">
        <?php foreach ($messages as $msg): ?>
          <div style="background:var(--bg-alt); padding:1.2rem; border-radius:8px; border:1px solid rgba(255,255,255,0.05);">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:0.8rem;">
              <div>
                <h3 style="font-size:1rem; margin-bottom:0.2rem;"><?= e($msg['name']) ?></h3>
                <div style="font-size:0.8rem; color:#9ba2b2;"><?= e($msg['email']) ?></div>
              </div>
              <div style="font-size:0.8rem; color:#9ba2b2;">
                <?= date('M j, Y H:i', strtotime($msg['created_at'])) ?>
              </div>
            </div>
            <?php if ($msg['subject']): ?>
              <div style="font-weight:600; margin-bottom:0.5rem; color:#00d1ff;">
                Subject: <?= e($msg['subject']) ?>
              </div>
            <?php endif; ?>
            <div style="color:#9ba2b2; font-size:0.9rem; line-height:1.5;">
              <?= nl2br(e($msg['message'])) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p style="color:#9ba2b2;">No contact messages yet.</p>
    <?php endif; ?>
  </main>
</div>
</body>
</html>