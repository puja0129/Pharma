<?php
$page_title = 'PharmaPlus — Reliable Online Pharmacy';
include 'includes/data.php';
include 'includes/head.php';
include 'includes/navbar.php';
?>

<!-- HERO BANNER -->
<section class="container mt-4 mb-5">
  <div class="hero-banner shadow-sm animate-fade-up">
    <div class="row align-items-center">
      <div class="col-lg-7 position-relative z-1">
        <span class="hero-badge shadow-sm"><i class="fas fa-bolt text-warning"></i> Super Fast Delivery</span>
        <h1 class="hero-title">Your Health, <br>Our <span>Priority.</span></h1>
        <p class="hero-subtitle">Get 100% genuine medicines and healthcare products delivered securely to your doorstep within 24 hours.</p>
        <div class="d-flex gap-3 mt-4 flex-wrap">
          <a href="#featured" class="btn btn-primary-custom">Order Medicines</a>
          <a href="upload-prescription.php" class="btn btn-outline-custom">Upload Prescription</a>
        </div>
        <div class="mt-4 pt-3 d-flex gap-4 align-items-center flex-wrap">
          <div><h4 class="fw-800 m-0 text-dark">50k+</h4><small class="text-muted fw-600">Happy Users</small></div>
          <div style="width:2px; height:35px; background:var(--gray-300);"></div>
          <div><h4 class="fw-800 m-0 text-dark">15k+</h4><small class="text-muted fw-600">Products</small></div>
          <div style="width:2px; height:35px; background:var(--gray-300);"></div>
          <div class="d-flex align-items-center gap-1 text-warning">
             <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
             <span class="text-dark fw-700 ms-1">4.8/5</span>
          </div>
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-block position-relative z-1 text-end">
        <img src="assets/img/hero.png" alt="Pharmacy" class="img-fluid rounded-custom shadow-lg" style="border:4px solid white;">
      </div>
    </div>
</section>

<!-- CATEGORY ICONS SECTION -->
<section class="container mb-5">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h3 class="section-title">Shop by <span>Category</span></h3>
    <a href="categories.php" class="view-all-link">All Categories <i class="fas fa-arrow-right"></i></a>
  </div>
  <div class="row g-3 row-cols-2 row-cols-md-4 row-cols-lg-5 row-cols-xl-10 flex-nowrap overflow-auto pb-3" style="scrollbar-width: thin; -webkit-overflow-scrolling: touch;">
    <?php
    $home_categories = [
      ['icon' => 'fa-heartbeat', 'label' => 'Diabetes Care', 'color' => '#e74c3c'],
      ['icon' => 'fa-leaf', 'label' => 'Skin Care', 'color' => '#27ae60'],
      ['icon' => 'fa-baby', 'label' => 'Baby Care', 'color' => '#3498db'],
      ['icon' => 'fa-dumbbell', 'label' => 'Fitness & Supplements', 'color' => '#e67e22'],
      ['icon' => 'fa-brain', 'label' => 'Mental Wellness', 'color' => '#9b59b6'],
      ['icon' => 'fa-eye', 'label' => 'Eye Care', 'color' => '#1abc9c'],
      ['icon' => 'fa-tooth', 'label' => 'Dental Care', 'color' => '#2980b9'],
      ['icon' => 'fa-female', 'label' => 'Women\'s Health', 'color' => '#e91e63'],
      ['icon' => 'fa-male', 'label' => 'Men\'s Health', 'color' => '#34495e'],
      ['icon' => 'fa-thermometer-half', 'label' => 'Covid Essentials', 'color' => '#c0392b'],
    ];
    foreach ($home_categories as $cat): ?>
      <div class="col">
        <a href="search.php?cat=<?= urlencode($cat['label']) ?>" class="cat-circle-card text-decoration-none d-flex flex-column align-items-center gap-2">
          <div class="cat-circle shadow-sm" style="background:<?= $cat['color'] ?>10; color:<?= $cat['color'] ?>; width: 75px; height: 75px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; transition: all 0.3s ease; border: 1px solid transparent;">
            <i class="fas <?= $cat['icon'] ?>"></i>
          </div>
          <span class="cat-label text-center fw-700" style="font-size: 0.72rem; color: var(--text-primary); line-height: 1.2;"><?= $cat['label'] ?></span>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<style>
.cat-circle-card { transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); min-width: 90px; }
.cat-circle-card:hover { transform: translateY(-8px); }
.cat-circle-card:hover .cat-circle { background: white !important; box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; border-color: currentColor; }
.cat-circle-card:hover .cat-label { color: var(--primary-dark); }
</style>

<!-- TRUST BADGES -->
<section class="container mb-5">
  <div class="row gy-3">
    <div class="col-md-3 col-sm-6">
      <div class="trust-badge">
        <i class="fas fa-shield-alt icon text-success"></i>
        <div><h6>100% Genuine</h6><p>Guaranteed genuine products</p></div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="trust-badge">
        <i class="fas fa-truck-fast icon text-primary"></i>
        <div><h6>Fast Delivery</h6><p>Doorstep delivery in 24 hrs</p></div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="trust-badge">
        <i class="fas fa-user-md icon text-info"></i>
        <div><h6>Expert Guidance</h6><p>Free doctor consultation</p></div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="trust-badge">
        <i class="fas fa-tags icon text-warning"></i>
        <div><h6>Best Discounts</h6><p>Up to 20% off on meds</p></div>
      </div>
    </div>
  </div>
</section>

<!-- OFFERS SECTION -->
<section class="container mb-5">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h3 class="section-title">Trending <span>Offers</span></h3>
      <p class="section-subtitle">Grab the best deals on healthcare essentials</p>
    </div>
  </div>
  <div class="row gy-4">
    <div class="col-md-6">
      <div class="offer-card" style="background: linear-gradient(135deg, #1abc9c 0%, #16a085 100%);">
        <span class="badge-wrap">FLAT 25% OFF</span>
        <h3 class="offer-title">Winter Care Essentials</h3>
        <p class="offer-sub">Lotions, Creams & Lip balms</p>
        <button class="btn-offer mt-2 text-success">Shop Now</button>
      </div>
    </div>
    <div class="col-md-6">
      <div class="offer-card" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);">
        <span class="badge-wrap">BUY 1 GET 1</span>
        <h3 class="offer-title">Vitamins & Supplements</h3>
        <p class="offer-sub">Boost your immunity today</p>
        <button class="btn-offer mt-2 text-primary">Explore</button>
      </div>
    </div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="container mb-5" id="featured">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h3 class="section-title">Featured <span>Products</span></h3>
      <p class="section-subtitle">Top selling medicines and healthcare products</p>
    </div>
    <a href="search.php" class="view-all-link">View All <i class="fas fa-arrow-right"></i></a>
  </div>
  
  <div class="row gy-4">
    <?php foreach (array_slice($products, 0, 8) as $p): ?>
    <div class="col-lg-3 col-md-4 col-sm-6">
      <div class="product-card h-100 d-flex flex-column">
        <button class="wishlist-btn" data-product-id="<?= $p['id'] ?>"><i class="far fa-heart"></i></button>
        <div class="img-wrap">
          <a href="product-details.php?id=<?= $p['id'] ?>">
            <img src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['name']) ?>">
          </a>
        </div>
        <div class="card-body d-flex flex-column flex-grow-1">
          <div class="d-flex justify-content-between align-items-start mb-1">
            <span class="brand-name"><?= htmlspecialchars($p['brand']) ?></span>
            <?php if(isset($p['rx']) && $p['rx']): ?>
               <span class="rx-badge" title="Prescription Required"><i class="fas fa-file-prescription"></i> Rx</span>
            <?php endif; ?>
          </div>
          <a href="product-details.php?id=<?= $p['id'] ?>"><h5 class="prod-name"><?= htmlspecialchars($p['name']) ?></h5></a>
          
          <div class="d-flex align-items-center gap-1 mb-3 mt-1">
            <div class="text-warning" style="font-size:.75rem;">
               <i class="fas fa-star"></i><strong class="text-dark ms-1"><?= $p['rating'] ?></strong>
            </div>
            <span class="text-muted" style="font-size:.7rem;">(<?= $p['reviews'] ?>)</span>
          </div>

          <div class="mt-auto">
            <div class="d-flex align-items-end mb-2">
              <span class="prod-price">₹<?= $p['price'] ?></span>
              <span class="prod-mrp">₹<?= $p['mrp'] ?></span>
              <span class="prod-discount"><?= $p['discount'] ?>% off</span>
            </div>
            <button class="btn-add-to-cart" data-product-id="<?= $p['id'] ?>"><i class="fas fa-cart-plus me-1"></i> Add to Cart</button>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- TOP BRANDS -->
<section class="container mb-5 pb-4">
  <div class="text-center mb-4">
    <h3 class="section-title">Shop by <span>Top Brands</span></h3>
  </div>
  <div class="row gy-3 row-cols-2 row-cols-md-4 row-cols-lg-5">
    <?php foreach (array_slice($brands, 0, 10) as $brand): ?>
    <div class="col">
      <a href="search.php?brand=<?= urlencode($brand) ?>" class="brand-logo-card text-center text-decoration-none">
         <span><?= htmlspecialchars($brand) ?></span>
      </a>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
