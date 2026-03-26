<?php
require_once __DIR__ . '/config.php';

// Get featured products
$stmtProducts = $pdo->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC LIMIT 8");
$products = $stmtProducts->fetchAll();

// Get testimonials
$stmtTestimonials = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 6");
$testimonials = $stmtTestimonials->fetchAll();

// Get categories for display
$stmtCategories = $pdo->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY product_count DESC LIMIT 5");
$categories = $stmtCategories->fetchAll();

// Get recent blog posts
$stmtPosts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC LIMIT 3");
$posts = $stmtPosts->fetchAll();

include __DIR__ . '/partials/header.php';
?>
<section class="hero">
  <div class="hero-text">
    <div class="hero-badges">
      <div class="hero-badge">✓ Fast 24-48h shipping</div>
      <div class="hero-badge">✓ OEM & aftermarket quality</div>
      <div class="hero-badge">✓ Expert fitment guidance</div>
      <div class="hero-badge">✓ Warranty backed</div>
    </div>
    <h1 class="scroll-reveal">Professional-Grade <span class="text-gradient">Car Parts</span><br>for Every Make & Model</h1>
    <p class="scroll-reveal">From engine components to electrical systems, we stock over 50,000+ premium spare parts. Whether you're a professional mechanic or DIY enthusiast, FixIt Depot delivers the reliability your vehicle deserves.</p>
    <div style="display:flex; gap:1rem; align-items:center; flex-wrap:wrap; margin-top:1.5rem;" class="scroll-reveal">
      <a href="products.php" class="btn-primary">Browse 50,000+ Parts</a>
      <a href="#categories" class="btn-secondary">Shop by Category</a>
      <a href="#how-it-works" style="font-size:0.9rem; color:#9ba2b2;">How it works →</a>
    </div>
    <div style="display:flex; gap:2rem; margin-top:2rem; flex-wrap:wrap;" class="scroll-reveal">
      <div style="text-align:center;">
        <div style="font-size:1.8rem; font-weight:800; color:var(--accent);">50,000+</div>
        <div style="font-size:0.8rem; color:var(--muted);">Parts in stock</div>
      </div>
      <div style="text-align:center;">
        <div style="font-size:1.8rem; font-weight:800; color:var(--primary);">24-48h</div>
        <div style="font-size:0.8rem; color:var(--muted);">Delivery time</div>
      </div>
      <div style="text-align:center;">
        <div style="font-size:1.8rem; font-weight:800; color:var(--accent);">15,000+</div>
        <div style="font-size:0.8rem; color:var(--muted);">Happy customers</div>
      </div>
    </div>
  </div>
  <div class="hero-visual">
    <div class="hero-card scroll-reveal">
      <div class="hero-card-inner">
        <img src="https://images.pexels.com/photos/1409999/pexels-photo-1409999.jpeg" alt="Professional automotive workshop" style="border-radius:16px; margin-bottom:1rem; max-height:240px; object-fit:cover;">
        <div class="hero-metric">
          <span>Parts shipped this month</span>
          <strong class="counter">3,240</strong>
        </div>
        <div class="hero-metric">
          <span>Customer satisfaction</span>
          <strong>4.9/5.0 </strong>
        </div>
        <div class="hero-metric">
          <span>Average delivery</span>
          <strong>36 hours</strong>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Trusted by Industry Leaders -->
<section id="partners" class="partners-section">
  <div class="container">
    <div class="text-center scroll-reveal">
      <h2>Trusted by 15,000+ customers worldwide</h2>
      <p>From independent workshops to major automotive chains</p>
    </div>
    <div class="partners-grid scroll-reveal">
      <div class="partner-logo">
        <img src="https://images.pexels.com/photos/190537/pexels-photo-190537.jpeg" alt="BMW Workshop" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
        <span>BMW Specialists</span>
      </div>
      <div class="partner-logo">
        <img src="https://images.pexels.com/photos/3806288/pexels-photo-3806288.jpeg" alt="Mercedes Workshop" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
        <span>Mercedes Centers</span>
      </div>
      <div class="partner-logo">
        <img src="https://images.pexels.com/photos/2244746/pexels-photo-2244746.jpeg" alt="Audi Service" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
        <span>Audi Service</span>
      </div>
      <div class="partner-logo">
        <img src="https://images.pexels.com/photos/1037915/pexels-photo-1037915.jpeg" alt="Ford Dealership" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
        <span>Ford Network</span>
      </div>
      <div class="partner-logo">
        <img src="https://images.pexels.com/photos/1592384/pexels-photo-1592384.jpeg" alt="Toyota Service" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
        <span>Toyota Centers</span>
      </div>
    </div>
  </div>
</section>

<!-- Featured Categories -->
<section id="categories" class="categories-section">
  <div class="container">
    <div class="text-center scroll-reveal">
      <h2>Shop by <span class="text-gradient">Category</span></h2>
      <p>Comprehensive range of automotive parts for every system and component</p>
    </div>
    <div class="categories-grid scroll-reveal">
      <?php
      $featured_categories = [
        ['name' => 'Engine & Performance', 'icon' => '⚙️', 'parts' => '8,500+', 'image' => 'https://images.pexels.com/photos/1796328/pexels-photo-1796328.jpeg'],
        ['name' => 'Brakes & Suspension', 'icon' => '🛞', 'parts' => '6,200+', 'image' => 'https://images.pexels.com/photos/3807386/pexels-photo-3807386.jpeg'],
        ['name' => 'Electrical & Lighting', 'icon' => '⚡', 'parts' => '4,800+', 'image' => 'https://images.pexels.com/photos/1214694/pexels-photo-1214694.jpeg'],
        ['name' => 'Body & Exterior', 'icon' => '🚗', 'parts' => '7,300+', 'image' => 'https://images.pexels.com/photos/3807390/pexels-photo-3807390.jpeg'],
        ['name' => 'Interior & Comfort', 'icon' => '🪑', 'parts' => '3,900+', 'image' => 'https://images.pexels.com/photos/1592384/pexels-photo-1592384.jpeg'],
        ['name' => 'Transmission', 'icon' => '🔧', 'parts' => '2,100+', 'image' => 'https://images.pexels.com/photos/3807383/pexels-photo-3807383.jpeg']
      ];
      
      foreach($featured_categories as $category):
      ?>
      <div class="category-card">
        <div class="category-image">
          <img src="<?= $category['image'] ?>" alt="<?= $category['name'] ?>">
          <div class="category-overlay">
            <span class="category-icon"><?= $category['icon'] ?></span>
          </div>
        </div>
        <div class="category-info">
          <h3><?= $category['name'] ?></h3>
          <p><?= $category['parts'] ?> parts available</p>
          <a href="products.php?q=<?= urlencode($category['name']) ?>" class="btn-outline">Browse →</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- How It Works Process -->
<section id="how-it-works" class="process-section">
  <div class="container">
    <div class="text-center scroll-reveal">
      <h2>Getting the right parts is <span class="text-gradient">simple</span></h2>
      <p>Our streamlined process ensures you get exactly what you need, when you need it</p>
    </div>
    <div class="process-steps scroll-reveal">
      <div class="process-step">
        <div class="step-number">1</div>
        <div class="step-content">
          <h3>Search & Select</h3>
          <p>Use our advanced search by VIN, make/model, or part number. Our compatibility checker ensures perfect fitment.</p>
        </div>
      </div>
      <div class="process-step">
        <div class="step-number">2</div>
        <div class="step-content">
          <h3>Expert Verification</h3>
          <p>Our ASE-certified technicians verify part compatibility and provide installation guidance if needed.</p>
        </div>
      </div>
      <div class="process-step">
        <div class="step-number">3</div>
        <div class="step-content">
          <h3>Fast Shipping</h3>
          <p>Parts ship within 24 hours from our climate-controlled warehouses. Track your order in real-time.</p>
        </div>
      </div>
      <div class="process-step">
        <div class="step-number">4</div>
        <div class="step-content">
          <h3>Install & Drive</h3>
          <p>Follow our detailed installation guides or find a certified installer near you. Get back on the road!</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
  <div class="container">
    <div class="stats-grid scroll-reveal">
      <div class="stat-item">
        <div class="stat-number counter">50,000</div>
        <div class="stat-label">Parts in Stock</div>
        <div class="stat-description">Comprehensive inventory across all major brands</div>
      </div>
      <div class="stat-item">
        <div class="stat-number counter">98.7</div>
        <div class="stat-label">% Order Accuracy</div>
        <div class="stat-description">Right part, first time, every time</div>
      </div>
      <div class="stat-item">
        <div class="stat-number counter">36</div>
        <div class="stat-label">Hour Avg. Delivery</div>
        <div class="stat-description">Same-day shipping on in-stock items</div>
      </div>
      <div class="stat-item">
        <div class="stat-number counter">24</div>
        <div class="stat-label">Month Warranty</div>
        <div class="stat-description">Comprehensive coverage on all parts</div>
      </div>
    </div>
  </div>
</section>

<section class="container">
  <div class="section-header">
    <div>
      <h2>Featured spare parts</h2>
      <p>Engine, brakes, suspension, and more – handpicked bestsellers with sharp pricing and solid warranty.</p>
    </div>
    <a href="products.php" style="font-size:0.85rem; color:#9ba2b2;">View all products →</a>
  </div>
  <div class="grid-products">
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
  </div>
</section>

<!-- Professional Features -->
<section class="features-section">
  <div class="container">
    <div class="text-center scroll-reveal">
      <h2>Why choose <span class="text-gradient">FixIt Depot</span>?</h2>
      <p>Professional-grade parts and service that exceeds expectations</p>
    </div>
    <div class="features-grid scroll-reveal">
      <div class="feature-card">
        <div class="feature-icon">🔍</div>
        <h3>VIN Compatibility Check</h3>
        <p>Enter your VIN for guaranteed part compatibility. Our system cross-references with OEM specifications to ensure perfect fitment every time.</p>
        <ul>
          <li>✓ 100% compatibility guarantee</li>
          <li>✓ OEM specification matching</li>
          <li>✓ Year-specific variants</li>
        </ul>
      </div>
      <div class="feature-card">
        <div class="feature-icon">🚚</div>
        <h3>Express Logistics Network</h3>
        <p>Our nationwide distribution centers and partnerships with major carriers ensure your parts arrive when you need them.</p>
        <ul>
          <li>✓ Same-day shipping on stock items</li>
          <li>✓ Real-time tracking updates</li>
          <li>✓ Climate-controlled storage</li>
        </ul>
      </div>
      <div class="feature-card">
        <div class="feature-icon">🛡️</div>
        <h3>Quality Assurance Program</h3>
        <p>Every part undergoes rigorous testing and comes with comprehensive warranty coverage for complete peace of mind.</p>
        <ul>
          <li>✓ Multi-point quality inspection</li>
          <li>✓ 24-month warranty coverage</li>
          <li>✓ Defect-free guarantee</li>
        </ul>
      </div>
      <div class="feature-card">
        <div class="feature-icon">👨‍🔧</div>
        <h3>Expert Technical Support</h3>
        <p>ASE-certified technicians available for installation guidance, troubleshooting, and technical consultation.</p>
        <ul>
          <li>✓ Free installation guidance</li>
          <li>✓ Phone & chat support</li>
          <li>✓ Detailed repair manuals</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Customer Testimonials -->
<section class="testimonials-section">
  <div class="container">
    <div class="text-center scroll-reveal">
      <h2>What our <span class="text-gradient">customers say</span></h2>
      <p>Join thousands of satisfied customers who trust FixIt Depot</p>
    </div>
    <div class="testimonials-grid scroll-reveal">
      <?php if ($testimonials): ?>
        <?php foreach ($testimonials as $t): ?>
          <div class="testimonial-card">
            <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
            <blockquote>"<?php echo e($t['content']); ?>"</blockquote>
            <div class="testimonial-author">
              <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg" alt="<?php echo e($t['customer_name']); ?>" style="width:50px;height:50px;border-radius:50%;object-fit:cover;">
              <div>
                <strong><?php echo e($t['customer_name']); ?></strong>
                <span>Verified Customer</span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="testimonial-card">
          <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
          <blockquote>"Needed a transmission filter for my 2018 F-150. FixIt Depot had it in stock when three local shops didn't. Arrived next day and fit perfectly. Will definitely use again."</blockquote>
          <div class="testimonial-author">
            <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg" alt="Mike Rodriguez" style="width:50px;height:50px;border-radius:50%;object-fit:cover;">
            <div>
              <strong>Mike Rodriguez</strong>
              <span>Fleet Manager, Austin TX</span>
            </div>
          </div>
        </div>
        <div class="testimonial-card">
          <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
          <blockquote>"As a shop owner, I need reliable suppliers. FixIt Depot consistently delivers quality parts on time. Their wholesale pricing has improved our margins significantly."</blockquote>
          <div class="testimonial-author">
            <img src="https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg" alt="Sarah Chen" style="width:50px;height:50px;border-radius:50%;object-fit:cover;">
            <div>
              <strong>Sarah Chen</strong>
              <span>Owner, Chen's Auto Repair</span>
            </div>
          </div>
        </div>
        <div class="testimonial-card">
          <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
          <blockquote>"The VIN lookup feature saved me hours of research. Found the exact brake pads for my BMW, and their installation guide made the job straightforward."</blockquote>
          <div class="testimonial-author">
            <img src="https://images.pexels.com/photos/1300402/pexels-photo-1300402.jpeg" alt="James Wilson" style="width:50px;height:50px;border-radius:50%;object-fit:cover;">
            <div>
              <strong>James Wilson</strong>
              <span>DIY Enthusiast, Phoenix AZ</span>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
    <div class="text-center scroll-reveal" style="margin-top:3rem;">
      <div class="trust-badges">
        <div class="trust-badge">
          <strong>4.9/5.0</strong>
          <span>Average Rating</span>
        </div>
        <div class="trust-badge">
          <strong>15,000+</strong>
          <span>Happy Customers</span>
        </div>
        <div class="trust-badge">
          <strong>98.7%</strong>
          <span>Would Recommend</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Latest from Blog -->
<section class="blog-preview-section">
  <div class="container">
    <div class="section-header scroll-reveal">
      <div>
        <h2>Latest <span class="text-gradient">Insights</span></h2>
        <p>Expert tips, guides, and industry news</p>
      </div>
      <a href="blog.php" class="btn-outline">View all articles</a>
    </div>
    <div class="blog-grid scroll-reveal">
      <article class="blog-card">
        <div class="blog-image">
          <img src="https://images.pexels.com/photos/6594663/pexels-photo-6594663.jpeg" alt="Mechanic inspecting car parts in workshop">
          <span class="blog-category">Maintenance</span>
        </div>
        <div class="blog-content">
          <h3>Essential Winter Car Maintenance Checklist</h3>
          <p>Prepare your vehicle for harsh winter conditions with our comprehensive maintenance guide. From battery care to tire selection...</p>
          <div class="blog-meta">
            <span>Dec 15, 2024</span>
            <span>5 min read</span>
          </div>
        </div>
      </article>
      <article class="blog-card">
        <div class="blog-image">
          <img src="https://images.pexels.com/photos/5838922/pexels-photo-5838922.jpeg" alt="Close-up of engine components and tools">
          <span class="blog-category">DIY Guide</span>
        </div>
        <div class="blog-content">
          <h3>Diagnosing Common Engine Problems</h3>
          <p>Learn to identify symptoms of common engine issues before they become costly repairs. Our step-by-step diagnostic approach...</p>
          <div class="blog-meta">
            <span>Dec 12, 2024</span>
            <span>8 min read</span>
          </div>
        </div>
      </article>
      <article class="blog-card">
        <div class="blog-image">
          <img src="https://images.pexels.com/photos/100656/pexels-photo-100656.jpeg" alt="Brake discs and pads on workbench">
          <span class="blog-category">Safety</span>
        </div>
        <div class="blog-content">
          <h3>When to Replace Your Brake System</h3>
          <p>Critical safety information every driver should know. Recognize the warning signs and understand replacement intervals...</p>
          <div class="blog-meta">
            <span>Dec 10, 2024</span>
            <span>6 min read</span>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- Call to Action -->
<section class="cta-section">
  <div class="container">
    <div class="cta-content scroll-reveal">
      <h2>Ready to get started?</h2>
      <p>Join thousands of satisfied customers who trust FixIt Depot for their automotive needs</p>
      <div class="cta-buttons">
        <a href="products.php" class="btn-primary btn-large">Browse Parts</a>
        <a href="register.php" class="btn-outline btn-large">Create Account</a>
      </div>
      <div class="cta-features">
        <span>✓ Free shipping over €75</span>
        <span>✓ 24-month warranty</span>
        <span>✓ Expert support</span>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
