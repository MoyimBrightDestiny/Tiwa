<?php
require_once __DIR__ . '/config.php';

// Fetch categories
$catStmt = $pdo->query('SELECT * FROM categories ORDER BY name');
$categories = $catStmt->fetchAll();

$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search     = isset($_GET['q']) ? trim($_GET['q']) : '';

$conditions = [];
$params     = [];

if ($categoryId) {
    $conditions[] = 'p.category_id = ?';
    $params[]     = $categoryId;
}

if ($search !== '') {
    $conditions[] = '(p.name LIKE ? OR p.sku LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
}

$sql = 'SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id';
if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY p.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

include __DIR__ . '/partials/header.php';
?>
<section class="section">
  <div class="section-header">
    <div>
      <h2>All products</h2>
      <p>Browse our complete catalog of high-quality car spare parts.</p>
    </div>
  </div>
  <form method="get" style="margin-bottom:1rem; display:flex; gap:0.6rem; align-items:flex-end; flex-wrap:wrap;">
    <div class="form-group" style="flex:2; min-width:220px;">
      <label for="q">Search products</label>
      <input type="text" id="q" name="q" placeholder="Search by name or SKU" value="<?php echo e($search); ?>">
    </div>
    <div class="form-group" style="flex:1; max-width:260px;">
      <label for="category">Filter by category</label>
      <select name="category" id="category" onchange="this.form.submit()">
        <option value="">All categories</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?php echo (int)$c['id']; ?>" <?php if ($categoryId === (int)$c['id']) echo 'selected'; ?>><?php echo e($c['name']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn-outline" style="height:2.4rem; margin-top:1.2rem;">Apply</button>
  </form>
  <div class="grid-products">
    <?php if ($products): ?>
      <?php foreach ($products as $p): ?>
        <?php
          $hasDiscount = (int)$p['discount_percent'] > 0;
          $finalPrice = $hasDiscount ? $p['price'] * (1 - $p['discount_percent']/100) : $p['price'];
        ?>
        <article class="card-product">
          <?php if ($p['image_url']): ?><img src="<?php echo e($p['image_url']); ?>" alt="<?php echo e($p['name']); ?>"><?php endif; ?>
          <div style="font-size:0.8rem; color:#9ba2b2;">
            <?php echo e($p['category_name'] ?? 'Spare part'); ?>
            <?php if ($hasDiscount): ?><span class="discount-badge">-<?php echo (int)$p['discount_percent']; ?>%</span><?php endif; ?>
          </div>
          <h3 style="font-size:1rem;"><?php echo e($p['name']); ?></h3>
          <div style="font-size:0.8rem; color:#9ba2b2;">SKU: <?php echo e($p['sku']); ?></div>
          <div>
            <span class="price">€<?php echo number_format($finalPrice, 2); ?></span>
            <?php if ($hasDiscount): ?><span class="old-price">€<?php echo number_format($p['price'], 2); ?></span><?php endif; ?>
          </div>
          <div style="margin-top:0.6rem; display:flex; justify-content:space-between; align-items:center;">
            <a href="product-details.php?id=<?php echo (int)$p['id']; ?>" style="font-size:0.8rem; color:#9ba2b2;">View details</a>
            <form method="post" action="cart_add.php" style="margin:0;">
              <?= csrf_field() ?>
              <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
              <button class="btn-primary" style="font-size:0.8rem; padding:0.45rem 0.9rem;">Add to cart</button>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="color:#9ba2b2;">No products found in this category yet.</p>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
