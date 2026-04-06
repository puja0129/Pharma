<?php
require_once 'includes/config.php';
$product_id = $_GET['id'] ?? null;

if (!$product_id) {
    header("Location: index.php");
    exit;
}

// 1. Fetch real product data from DB
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name, b.name as brand_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN brands b ON p.brand_id = b.id 
    WHERE p.id = ? AND p.status = 'Active'
");
$stmt->execute([$product_id]);
$db_row = $stmt->fetch();

if (!$db_row) {
    die("Product not found. <a href='index.php'>Return Home</a>");
}

// 2. Map DB row to UI format ($product)
$product = [
    'id' => $db_row['id'],
    'name' => $db_row['name'],
    'brand' => $db_row['brand_name'] ?? 'Generic',
    'category' => $db_row['category_name'] ?? 'General',
    'price' => (float)$db_row['price'],
    'mrp' => (float)$db_row['price'] * 1.2, // Mock 20% higher
    'discount' => 20,
    'rx' => (bool)$db_row['prescription_required'],
    'rating' => 4.8,
    'reviews' => 124,
    'img' => $db_row['image'] ?: 'assets/img/product.png',
    'desc' => $db_row['description']
];

$page_title = $product['name'] . ' — PharmaPlus';
include 'includes/head.php';
include 'includes/navbar.php';
?>

<!-- BREADCRUMB -->
<div class="pharma-breadcrumb mb-4">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="search.php?cat=<?= urlencode($product['category']) ?>"><?= htmlspecialchars($product['category']) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
      </ol>
    </nav>
  </div>
</div>

<div class="container mb-5">
  <div class="row mb-5">
    
    <!-- PRODUCT IMAGES -->
    <div class="col-md-5 mb-4 mb-md-0">
      <div class="product-detail-img-wrap position-relative">
        <?php if($product['discount'] > 0): ?>
          <span class="position-absolute top-0 start-0 m-3 badge bg-danger fs-6 rounded-pill"><?= $product['discount'] ?>% OFF</span>
        <?php endif; ?>
        <button class="wishlist-btn" style="width:40px;height:40px;font-size:1.1rem;top:1rem;right:1rem;"><i class="far fa-heart"></i></button>
        <img src="<?= $product['img'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid" id="mainImage">
      </div>
      
      <!-- Thumbnails (dummy) -->
      <div class="d-flex gap-2 mt-3 thumb-row justify-content-center">
        <img src="<?= $product['img'] ?>" class="active" onclick="document.getElementById('mainImage').src=this.src">
        <img src="<?= $product['img'] ?>" onclick="document.getElementById('mainImage').src=this.src">
        <img src="<?= $product['img'] ?>" onclick="document.getElementById('mainImage').src=this.src">
      </div>
    </div>
    
    <!-- PRODUCT INFO -->
    <div class="col-md-7 ps-md-4">
      <div class="mb-2">
        <span class="text-uppercase fw-800 text-muted" style="letter-spacing:1px;font-size:.8rem;"><?= htmlspecialchars($product['brand']) ?></span>
      </div>
      <h2 class="fw-800 text-dark mb-2"><?= htmlspecialchars($product['name']) ?></h2>
      
      <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom border-light">
        <div class="d-flex align-items-center gap-1 text-warning">
           <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
           <strong class="text-dark ms-1 d-inline-block pt-1"><?= $product['rating'] ?></strong>
        </div>
        <span class="text-muted fs-sm pt-1">|</span>
        <a href="#reviews" class="text-primary-c fw-600 fs-sm text-decoration-underline pt-1"><?= $product['reviews'] ?> Reviews</a>
      </div>

      <div class="mb-4">
        <div class="d-flex align-items-baseline gap-2 mb-1">
          <h3 class="fw-800 text-primary-c m-0 fs-1">₹<?= $product['price'] ?></h3>
          <?php if($product['mrp'] > $product['price']): ?>
            <span class="text-muted text-decoration-line-through fs-5">₹<?= $product['mrp'] ?></span>
            <span class="text-danger fw-700 ms-2">Save ₹<?= $product['mrp'] - $product['price'] ?></span>
          <?php endif; ?>
        </div>
        <p class="text-success fw-600 mb-0" style="font-size:.85rem;">Inclusive of all taxes</p>
      </div>

      <?php if(isset($product['rx']) && $product['rx']): ?>
        <div class="rx-badge-lg mb-4">
          <i class="fas fa-file-prescription fs-5"></i>
          <div>
            <div class="fw-800 text-dark text-uppercase" style="font-size:.7rem;letter-spacing:1px;">Prescription Required</div>
            <div class="fw-500" style="font-size:.75rem;">A valid doctor's prescription is required to purchase this product.</div>
          </div>
        </div>
      <?php endif; ?>

      <!-- Quantity & Action Buttons -->
      <div class="d-flex flex-wrap align-items-center gap-3 mb-4 pb-4 border-bottom border-light">
        <div class="qty-selector">
          <button onclick="var el=document.getElementById('qty'); el.value=Math.max(1,el.value-1);">-</button>
          <input type="number" id="qty" value="1" min="1" readonly>
          <button onclick="var el=document.getElementById('qty'); el.value=parseInt(el.value)+1;">+</button>
        </div>
        
        <button class="btn-add-to-cart-lg flex-grow-1"><i class="fas fa-shopping-cart me-2"></i> Add to Cart</button>
      </div>
      
      <!-- Delivery Info -->
      <div class="bg-light rounded-custom p-3 border mb-4">
        <div class="d-flex align-items-center gap-3">
          <div class="text-primary-c ps-2"><i class="fas fa-truck-fast fs-2"></i></div>
          <div>
            <h6 class="fw-800 text-dark mb-1">Check Delivery Options</h6>
            <div class="input-group input-group-sm mt-2" style="max-width:250px;">
              <input type="text" class="form-control fw-600 shadow-none border-secondary" placeholder="Enter Pincode" value="400001">
              <button class="btn btn-dark fw-700 px-3" type="button">Check</button>
            </div>
            <p class="text-muted mt-2 fw-600 mb-0" style="font-size:.8rem;"><i class="fas fa-check-circle text-success me-1"></i> Delivery available. Order now to get by Tomorrow.</p>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- DETAILS TABS -->
  <div class="row">
    <div class="col-12">
      <ul class="nav nav-pills border-bottom mb-4 pb-2 gap-2" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active fw-700 rounded-pill px-4" id="home-tab" data-bs-toggle="tab" data-bs-target="#desc" type="button" role="tab">Description</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link fw-700 rounded-pill px-4" id="profile-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab" style="color:var(--text-secondary);">Safety Info</button>
        </li>
      </ul>
      <div class="tab-content text-secondary lh-lg" id="myTabContent" style="font-size:.95rem;">
        <div class="tab-pane fade show active" id="desc" role="tabpanel">
          <p class="fw-600 text-dark"><?= htmlspecialchars($product['desc']) ?></p>
          <h5>Key Benefits</h5>
          <ul>
            <li>Helps in effective management of the condition.</li>
            <li>Manufactured under strict quality control.</li>
            <li>Recommended by top physicians globally.</li>
          </ul>
          <h5>Directions for use</h5>
          <p>Please follow your doctor's advice carefully. Do not self-medicate.</p>
        </div>
        <div class="tab-pane fade" id="info" role="tabpanel">
          <p><strong>Safety Advice:</strong> Keep out of reach of children. Store in a cool, dry place away from direct sunlight.</p>
          <p><strong>Pregnancy:</strong> Consult your doctor before using.</p>
          <p><strong>Driving:</strong> May cause dizziness/drowsiness in some people. Do not drive or operate heavy machinery if affected.</p>
        </div>
      </div>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
