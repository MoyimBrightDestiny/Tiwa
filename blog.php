<?php
require_once __DIR__ . '/config.php';
$stmt = $pdo->query('SELECT * FROM posts ORDER BY created_at DESC');
$posts = $stmt->fetchAll();
include __DIR__ . '/partials/header.php';
?>
<section class="section">
  <div class="section-header">
    <div>
      <h2>News & tips</h2>
      <p>Guides, maintenance tips, and FixIt Depot announcements.</p>
    </div>
  </div>
  <?php if ($posts): ?>
    <div class="grid-products" style="grid-template-columns: repeat(auto-fit, minmax(260px,1fr));">
      <?php foreach ($posts as $post): ?>
        <article class="card-product">
          <?php if ($post['image_url']): ?><img src="<?php echo e($post['image_url']); ?>" alt="<?php echo e($post['title']); ?>"><?php endif; ?>
          <h3 style="font-size:1rem; margin-bottom:0.3rem;"><?php echo e($post['title']); ?></h3>
          <div style="font-size:0.8rem; color:#9ba2b2; margin-bottom:0.5rem;">
            <?php echo date('M j, Y', strtotime($post['created_at'])); ?>
          </div>
          <p style="color:#9ba2b2; font-size:0.9rem;">
            <?php echo e($post['excerpt']); ?>
          </p>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p style="color:#9ba2b2;">No articles yet. Add some posts from the admin dashboard.</p>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
