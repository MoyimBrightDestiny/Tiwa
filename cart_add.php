<?php
// Enable error reporting for cart debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require_once __DIR__ . '/config.php';
} catch (Exception $e) {
    // If config fails, redirect to products
    header('Location: products.php?error=config');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php');
    exit;
}

// Check CSRF token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    header('Location: products.php');
    exit;
}

// Check rate limiting
if (!check_rate_limit('cart_add', 10, 60)) {
    header('Location: products.php');
    exit;
}

$productId = validate_positive_int($_POST['product_id'] ?? 0) ? (int)$_POST['product_id'] : 0;
$qty = validate_positive_int($_POST['quantity'] ?? 1) ? (int)$_POST['quantity'] : 1;
$qty = min($qty, 99); // Maximum 99 items

$stmt = $pdo->prepare('SELECT id, name, price, discount_percent, stock FROM products WHERE id = ?');
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$current = $_SESSION['cart'][$productId]['quantity'] ?? 0;
$newQty = min($current + $qty, (int)$product['stock']);

$_SESSION['cart'][$productId] = [
  'product_id' => $productId,
  'name' => $product['name'],
  'price' => $product['price'],
  'discount_percent' => $product['discount_percent'],
  'quantity' => $newQty,
];

header('Location: cart.php');
exit;
