<?php
require_once __DIR__ . '/../config.php';
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FixIt Depot - Premium Car Spare Parts</title>
  <!-- <link rel="stylesheet" href="assets.css"> -->
</head>
<body>
<div class="main-layout">
<header class="header">
  <nav class="navbar">
    <div class="logo">FixIt <span>Depot</span></div>
    <div class="nav-links">
      <a href="index.php" <?= $current === 'index.php' ? 'style="color:#00d1ff"' : '' ?>>Home</a>
      <a href="about.php" <?= $current === 'about.php' ? 'style="color:#00d1ff"' : '' ?>>About</a>
      <a href="products.php" <?= $current === 'products.php' ? 'style="color:#00d1ff"' : '' ?>>Products</a>
      <a href="blog.php" <?= $current === 'blog.php' ? 'style="color:#00d1ff"' : '' ?>>Blog</a>
      <a href="services.php" <?= $current === 'services.php' ? 'style=\"color:#00d1ff\"' : '' ?>>Services</a>
      <a href="contact.php" <?= $current === 'contact.php' ? 'style=\"color:#00d1ff\"' : '' ?>>Contact</a>
      <a href="cart.php" <?= $current === 'cart.php' ? 'style=\"color:#00d1ff\"' : '' ?>>Cart</a>
      <?php if (is_logged_in()): ?>
        <a href="orders.php">My Orders</a>
        <?php if (is_admin()): ?><a href="admin/index.php">Admin</a><?php endif; ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php" class="btn-primary">Sign up</a>
      <?php endif; ?>
    </div>
  </nav>
</header>
<main class="main-content page-enter">
