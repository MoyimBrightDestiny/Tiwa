<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config.php';

echo "<h2>Cart Debug Tool</h2>";

echo "<h3>Session Information</h3>";
echo "Session ID: " . session_id() . "<br>";
echo "Cart contents: ";
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    echo "<pre>" . print_r($_SESSION['cart'], true) . "</pre>";
} else {
    echo "Empty<br>";
}

echo "<h3>Test Add Product to Cart</h3>";

// Test adding a product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_add'])) {
    echo "<h4>Adding test product to cart...</h4>";
    
    try {
        // Get first product from database
        $stmt = $pdo->prepare('SELECT id, name, price, discount_percent, stock FROM products LIMIT 1');
        $stmt->execute();
        $product = $stmt->fetch();
        
        if ($product) {
            echo "✅ Product found: " . $product['name'] . "<br>";
            
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
            $productId = $product['id'];
            $qty = 1;
            $current = $_SESSION['cart'][$productId]['quantity'] ?? 0;
            $newQty = $current + $qty;
            
            $_SESSION['cart'][$productId] = [
                'product_id' => $productId,
                'name' => $product['name'],
                'price' => $product['price'],
                'discount_percent' => $product['discount_percent'],
                'quantity' => $newQty,
            ];
            
            echo "✅ Product added to cart successfully!<br>";
            echo "Cart now contains: " . count($_SESSION['cart']) . " item(s)<br>";
            
        } else {
            echo "❌ No products found in database<br>";
        }
        
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "<br>";
    }
    
    echo "<hr>";
}

echo '<form method="post">';
echo '<button type="submit" name="test_add" style="background:#28a745;color:white;padding:10px 20px;border:none;border-radius:5px;">Add Test Product to Cart</button>';
echo '</form>';

echo "<h3>Test Cart Display</h3>";

try {
    $cart = $_SESSION['cart'] ?? [];
    $total = 0;
    
    echo "Cart items: " . count($cart) . "<br><br>";
    
    if ($cart) {
        echo "<table border='1' style='border-collapse:collapse;width:100%;'>";
        echo "<tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>";
        
        foreach ($cart as $item) {
            $price = $item['price'];
            if ((int)$item['discount_percent'] > 0) {
                $price = $price * (1 - $item['discount_percent']/100);
            }
            $subtotal = $price * $item['quantity'];
            $total += $subtotal;
            
            echo "<tr>";
            echo "<td>" . htmlspecialchars($item['name']) . "</td>";
            echo "<td>" . (int)$item['quantity'] . "</td>";
            echo "<td>$" . number_format($price, 2) . "</td>";
            echo "<td>$" . number_format($subtotal, 2) . "</td>";
            echo "</tr>";
        }
        
        echo "<tr><td colspan='3'><strong>Total</strong></td><td><strong>$" . number_format($total, 2) . "</strong></td></tr>";
        echo "</table>";
        
        echo "<br><a href='cart.php' style='background:#007bff;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>View Cart Page</a>";
        
    } else {
        echo "Cart is empty.";
    }
    
} catch (Exception $e) {
    echo "❌ Cart display error: " . $e->getMessage() . "<br>";
}

echo "<h3>Clear Cart</h3>";
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    echo "✅ Cart cleared!<br>";
    echo '<meta http-equiv="refresh" content="2">';
}

echo '<form method="post">';
echo '<button type="submit" name="clear_cart" style="background:#dc3545;color:white;padding:10px 20px;border:none;border-radius:5px;">Clear Cart</button>';
echo '</form>';

echo "<h3>Check Cart.php File</h3>";
$cartFile = __DIR__ . '/cart.php';
if (file_exists($cartFile)) {
    echo "✅ Cart file exists<br>";
    
    // Check for PHP syntax errors
    $output = [];
    $return_var = 0;
    exec("php -l " . escapeshellarg($cartFile) . " 2>&1", $output, $return_var);
    
    if ($return_var === 0) {
        echo "✅ Cart.php syntax: OK<br>";
    } else {
        echo "❌ Cart.php syntax errors:<br>";
        echo "<pre>" . implode("\n", $output) . "</pre>";
    }
} else {
    echo "❌ Cart.php file not found!<br>";
}

?>

<hr>
<h3>Quick Actions</h3>
<a href="index.php">← Back to Homepage</a> | 
<a href="products.php">View Products</a> | 
<a href="cart.php">View Cart</a> |
<a href="debug.php">System Debug</a>