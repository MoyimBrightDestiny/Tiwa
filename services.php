<?php
require_once __DIR__ . '/config.php';
include __DIR__ . '/partials/header.php';
?>
<section class="section">
  <div class="section-header">
    <div>
      <h2>Services</h2>
      <p>More than parts – support for every step of the repair.</p>
    </div>
  </div>
  <div class="grid-products" style="grid-template-columns: repeat(auto-fit, minmax(260px,1fr));">
    <div class="card-product">
      <h3>Parts sourcing</h3>
      <p style="color:#9ba2b2; font-size:0.9rem;">Can\'t find your part? Our team can help you source rare or specialty components.</p>
    </div>
    <div class="card-product">
      <h3>Fitment guidance</h3>
      <p style="color:#9ba2b2; font-size:0.9rem;">We help verify compatibility with your specific make, model, and engine code.</p>
    </div>
    <div class="card-product">
      <h3>Workshop support</h3>
      <p style="color:#9ba2b2; font-size:0.9rem;">Dedicated support for garages and fleets placing bulk or recurring orders.</p>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>