<?php
require_once __DIR__ . '/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    echo 'Product not found';
    exit;
}

include __DIR__ . '/partials/header.php';
?>
<section class="section">
  <div style="display:grid; grid-template-columns: minmax(0,1fr) minmax(0,1.1fr); gap:2rem; align-items:flex-start;">
    <div>
      <?php if ($product['image_url']): ?><img src="<?php echo e($product['image_url']); ?>" alt="<?php echo e($product['name']); ?>" style="border-radius:16px; max-height:360px; object-fit:cover;"><?php endif; ?>
    </div>
    <div>
      <p style="font-size:0.8rem; color:#9ba2b2; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.3rem;"> <?php echo e($product['category_name'] ?? 'Spare part'); ?> </p>
      <h1 style="font-size:1.6rem; margin-bottom:0.4rem;"><?php echo e($product['name']); ?></h1>
      <p style="font-size:0.85rem; color:#9ba2b2; margin-bottom:0.8rem;">SKU: <?php echo e($product['sku']); ?></p>
      <?php $hasDiscount = (int)$product['discount_percent'] > 0; $finalPrice = $hasDiscount ? $product['price'] * (1 - $product['discount_percent']/100) : $product['price']; ?>
      <div style="margin-bottom:0.8rem;">
        <span class="price" style="font-size:1.3rem;">$<?php echo number_format($finalPrice, 2); ?></span>
        <?php if ($hasDiscount): ?><span class="old-price" style="font-size:0.9rem;">$<?php echo number_format($product['price'], 2); ?></span><?php endif; ?>
      </div>
      <div style="color:#9ba2b2; font-size:0.95rem; margin-bottom:1rem;">
        <?php echo nl2br(e($product['description'])); ?>
      </div>
      <div style="margin-bottom:0.8rem; font-size:0.85rem; color:#9ba2b2;">In stock: <?php echo (int)$product['stock']; ?> units</div>
      <form method="post" action="cart_add.php" style="display:flex; gap:0.7rem; align-items:center;">
        <?= csrf_field() ?>
        <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
        <div class="form-group" style="max-width:90px; margin:0;">
          <label for="qty" style="font-size:0.8rem;">Qty</label>
          <input type="number" id="qty" name="quantity" value="1" min="1" max="<?php echo max(1,(int)$product['stock']); ?>">
        </div>
        <button class="btn-primary" type="submit" style="margin-top:1.1rem;">Add to cart</button>
      </form>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
