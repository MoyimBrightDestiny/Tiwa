<?php
try {
    require_once __DIR__ . '/config.php';
    
    $cart = $_SESSION['cart'] ?? [];
    $total = 0;
    
    if (!empty($cart)) {
        foreach ($cart as $item) {
            // Validate cart item structure
            if (!isset($item['price'], $item['quantity'])) {
                continue; // Skip malformed cart items
            }
            
            $price = (float)$item['price'];
            $discountPercent = isset($item['discount_percent']) ? (int)$item['discount_percent'] : 0;
            if ($discountPercent > 0) {
                $price = $price * (1 - $discountPercent / 100);
            }
            $qty = max(1, (int)$item['quantity']);
            $total += $price * $qty;
        }
    }
    
    include __DIR__ . '/partials/header.php';
    
} catch (Exception $e) {
    // If there's an error, show basic error page
    echo "<!DOCTYPE html><html><head><title>Cart Error</title></head><body>";
    echo "<h2>Cart Error</h2>";
    echo "<p>There was an error loading your cart: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><a href='index.php'>Return to Homepage</a> | <a href='products.php'>Browse Products</a></p>";
    echo "</body></html>";
    exit;
}
?>
<section class="section">
  <div class="section-header">
    <div>
      <h2>Your cart</h2>
      <p>Review your selected spare parts before checkout.</p>
    </div>
  </div>
  <?php if (!$cart): ?>
    <p style="color:#9ba2b2;">Your cart is empty. <a href="products.php" style="color:#00d1ff;">Browse products</a>.</p>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Qty</th>
          <th>Unit price</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cart as $item): ?>
          <?php
            if (!isset($item['price'], $item['quantity'])) {
                continue;
            }
            $price = (float)$item['price'];
            $discountPercent = isset($item['discount_percent']) ? (int)$item['discount_percent'] : 0;
            if ($discountPercent > 0) {
                $price = $price * (1 - $discountPercent / 100);
            }
            $qty = max(1, (int)$item['quantity']);
            $subtotal = $price * $qty;
          ?>
          <tr>
            <td><?php echo e($item['name'] ?? 'Item'); ?></td>
            <td><?php echo $qty; ?></td>
            <td>€<?php echo number_format($price, 2); ?></td>
            <td>€<?php echo number_format($subtotal, 2); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div style="margin-top:1rem; display:flex; justify-content:space-between; align-items:center;">
      <div style="font-size:1rem;">Total: <strong>€<?php echo number_format($total, 2); ?></strong></div>
      <a href="checkout.php" class="btn-primary">Proceed to checkout</a>
    </div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>