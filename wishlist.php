<?php
require_once 'includes/config.php';
requireLogin('wishlist.php');

$page_title = 'My Wishlist — PharmaPlus';
include 'includes/head.php';
include 'includes/navbar.php';

$user = getUser();

// Fetch wishlist items
$stmt = $pdo->prepare("
    SELECT w.id as wishlist_id, p.*, c.name as category_name, b.name as brand_name
    FROM wishlist w
    JOIN products p ON w.product_id = p.id
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN brands b ON p.brand_id = b.id
    WHERE w.user_id = ?
    ORDER BY w.created_at DESC
");
$stmt->execute([$user['id']]);
$wishlist_items = $stmt->fetchAll();
?>

<div class="pharma-breadcrumb mb-4">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">My Wishlist</li>
      </ol>
    </nav>
  </div>
</div>

<div class="container mb-5 pb-5">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h3 class="section-title m-0">My <span>Wishlist</span></h3>
    <div class="text-muted fw-700 fs-sm">
      <i class="fas fa-heart text-danger me-1"></i> <?= count($wishlist_items) ?> Items
    </div>
  </div>

  <?php if (empty($wishlist_items)): ?>
    <div class="text-center py-5 bg-white rounded-custom shadow-sm border">
      <div class="mb-4">
        <i class="far fa-heart text-muted" style="font-size: 5rem; opacity: 0.2;"></i>
      </div>
      <h4 class="fw-800 text-dark">Your wishlist is empty</h4>
      <p class="text-muted mb-4">Seems like you haven't added anything to your wishlist yet.</p>
      <a href="search.php" class="btn btn-primary px-4 py-2 fw-700" style="background:var(--primary-dark); border:none; border-radius:8px;">Continue Shopping</a>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($wishlist_items as $p): ?>
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6" id="wish-item-<?= $p['wishlist_id'] ?>">
          <div class="product-card h-100 d-flex flex-column shadow-sm">
            <!-- Remove from Wishlist -->
            <button class="wishlist-btn active" data-product-id="<?= $p['id'] ?>" title="Remove from Wishlist">
              <i class="fas fa-heart text-danger"></i>
            </button>
            <div class="img-wrap">
              <a href="product-details.php?id=<?= $p['id'] ?>">
                <img src="<?= $p['image'] ?: 'assets/img/product.png' ?>" alt="<?= htmlspecialchars($p['name']) ?>">
              </a>
            </div>
            <div class="card-body d-flex flex-column flex-grow-1">
              <div class="d-flex justify-content-between align-items-start mb-1">
                <span class="brand-name"><?= htmlspecialchars($p['brand_name'] ?? 'Generic') ?></span>
              </div>
              <a href="product-details.php?id=<?= $p['id'] ?>"><h5 class="prod-name"><?= htmlspecialchars($p['name']) ?></h5></a>
              
              <div class="mt-auto">
                <div class="d-flex align-items-end mb-2">
                  <span class="prod-price">₹<?= number_format($p['price'], 2) ?></span>
                  <?php $mrp = $p['price'] * 1.25; ?>
                  <span class="prod-mrp">₹<?= number_format($mrp, 2) ?></span>
                </div>
                <button class="btn-add-to-cart w-100" data-product-id="<?= $p['id'] ?>"><i class="fas fa-cart-plus me-1"></i> Add to Cart</button>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<style>
/* Product Card Tweaks for Wishlist active state */
.wishlist-btn.active {
    background: rgba(231, 76, 60, 0.1) !important;
}
</style>

<?php include 'includes/footer.php'; ?>
</body>
</html>
