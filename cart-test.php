<?php
require_once __DIR__ . '/config.php';
if ($appEnv === 'production') {
    http_response_code(404);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart Test - FixIt Depot</title>
    <link rel="stylesheet" href="assets.css">
</head>
<body>
<div class="main-layout">
    <header class="header">
        <nav class="navbar">
            <div class="logo">FixIt <span>Depot</span></div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="cart-debug.php">Cart Debug</a>
                <a href="cart.php">View Cart</a>
            </div>
        </nav>
    </header>
    
    <main class="main-content">
        <section class="section">
            <h2>Cart Test Page</h2>
            <p>This page tests the cart functionality without requiring login or CSRF tokens.</p>
            
            <h3>Test Add to Cart</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin: 2rem 0;">
                
                <!-- Test Product 1 -->
                <div class="card-product">
                    <h4>Test Product: Spark Plugs</h4>
                    <p>Price: $49.99</p>
                    <form method="post" action="cart_add.php">
                        <input type="hidden" name="csrf_token" value="<?php require_once 'config.php'; echo generate_csrf_token(); ?>">
                        <input type="hidden" name="product_id" value="1">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn-primary">Add Spark Plugs to Cart</button>
                    </form>
                </div>
                
                <!-- Test Product 2 -->
                <div class="card-product">
                    <h4>Test Product: Brake Pads</h4>
                    <p>Price: $89.50</p>
                    <form method="post" action="cart_add.php">
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        <input type="hidden" name="product_id" value="2">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn-primary">Add Brake Pads to Cart</button>
                    </form>
                </div>
                
                <!-- Manual Cart Test -->
                <div class="card-product">
                    <h4>Manual Cart Test</h4>
                    <p>Add item directly to session</p>
                    <form method="post">
                        <input type="hidden" name="manual_add" value="1">
                        <button type="submit" class="btn-primary">Add Test Item</button>
                    </form>
                </div>
                
            </div>
            
            <h3>Current Cart Status</h3>
            <?php 
            session_start();
            
            // Handle manual add
            if (isset($_POST['manual_add'])) {
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }
                
                $_SESSION['cart']['test'] = [
                    'product_id' => 999,
                    'name' => 'Test Manual Product',
                    'price' => 25.99,
                    'discount_percent' => 0,
                    'quantity' => 1
                ];
                
                echo "<p style='color: green;'>✅ Test item added manually!</p>";
            }
            
            $cart = $_SESSION['cart'] ?? [];
            if (empty($cart)) {
                echo "<p>Cart is empty</p>";
            } else {
                echo "<p>Cart contains " . count($cart) . " item(s):</p>";
                echo "<ul>";
                foreach ($cart as $item) {
                    echo "<li>" . htmlspecialchars($item['name']) . " - $" . number_format($item['price'], 2) . " x " . $item['quantity'] . "</li>";
                }
                echo "</ul>";
            }
            ?>
            
            <div style="margin-top: 2rem;">
                <a href="cart.php" class="btn-primary">View Full Cart</a>
                <a href="cart-debug.php" class="btn-secondary" style="margin-left: 1rem;">Debug Cart</a>
                <form method="post" style="display: inline; margin-left: 1rem;">
                    <input type="hidden" name="clear_cart" value="1">
                    <button type="submit" class="btn-outline">Clear Cart</button>
                </form>
            </div>
            
            <?php
            // Handle clear cart
            if (isset($_POST['clear_cart'])) {
                $_SESSION['cart'] = [];
                echo "<script>window.location.reload();</script>";
            }
            ?>
            
        </section>
    </main>
    
    <footer class="footer">
        <div>© 2024 FixIt Depot. Cart Test Page.</div>
    </footer>
</div>

<script src="assets.js"></script>
</body>
</html>