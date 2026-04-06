<?php
$page_title = 'Products — PharmaPlus';
include 'includes/data.php';
include 'includes/head.php';
include 'includes/navbar.php';

$search_query = $_GET['q'] ?? '';
$selected_cat = $_GET['cat'] ?? '';

// Build the SQL query dynamically
$query = "SELECT p.*, c.name as category_name, b.name as brand_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          LEFT JOIN brands b ON p.brand_id = b.id 
          WHERE p.status = 'Active'";
$params = [];

// Handle Sorting logic
$sort_option = $_GET['sort'] ?? 'pop';
$order_by = " ORDER BY p.id DESC"; // Default popularity
switch($sort_option) {
    case 'plth': $order_by = " ORDER BY p.price ASC"; break;
    case 'phtl': $order_by = " ORDER BY p.price DESC"; break;
    case 'new':  $order_by = " ORDER BY p.id DESC"; break;
    case 'disc': $order_by = " ORDER BY p.price ASC"; break; // Mock
}

if ($search_query) {
    $query .= " AND (p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?)";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
}

if ($selected_cat) {
    $query .= " AND c.name = ?";
    $params[] = $selected_cat;
}

// Brand Filter
$selected_brands = $_GET['brands'] ?? [];
if (!empty($selected_brands)) {
    $placeholders = implode(',', array_fill(0, count($selected_brands), '?'));
    $query .= " AND b.name IN ($placeholders)";
    foreach ($selected_brands as $b) $params[] = $b;
}

// Price Filter
$price_min = (float)($_GET['min'] ?? 0);
$price_max = (float)($_GET['max'] ?? 10000);
if ($price_min > 0) {
    $query .= " AND p.price >= ?";
    $params[] = $price_min;
}
if ($price_max < 10000) {
    $query .= " AND p.price <= ?";
    $params[] = $price_max;
}

$query .= $order_by;

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$db_products = $stmt->fetchAll();

// Map DB rows to the legacy $products format for UI compatibility
$filtered_products = [];
foreach($db_products as $row) {
    $filtered_products[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'brand' => $row['brand_name'] ?? 'Generic',
        'category' => $row['category_name'] ?? 'Other',
        'price' => (float)$row['price'],
        'mrp' => (float)$row['price'] * 1.25, // Mock MRP 25% higher
        'discount' => 20,
        'rx' => (bool)$row['prescription_required'],
        'rating' => 4.5,
        'reviews' => rand(50, 500),
        'img' => $row['image'] ?: 'assets/img/product.png',
        'desc' => $row['description']
    ];
}

// Also fetch all categories for the sidebar
$catStmt = $pdo->query("SELECT name FROM categories ORDER BY name ASC");
$all_categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);

// Also fetch top brands for the sidebar
$brandStmt = $pdo->query("SELECT name FROM brands LIMIT 10");
$all_brands = $brandStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!-- BREADCRUMB -->
<div class="pharma-breadcrumb mb-4">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Medicines & Healthcare</li>
      </ol>
    </nav>
  </div>
</div>

<div class="container mb-5">
  <div class="row gy-4">
    <!-- SIDEBAR -->
    <div class="col-lg-3">
      <div class="filter-sidebar shadow-sm rounded-custom bg-white p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
          <h5 class="m-0 fw-800 text-dark">Filters</h5>
          <a href="search.php" class="text-primary fw-700 small text-decoration-none">Clear All</a>
        </div>
        
        <div class="filter-group mb-4">
          <h6 class="fw-800 text-uppercase text-muted mb-3" style="font-size: .75rem; letter-spacing: 1px;">Categories</h6>
          <div class="filter-options d-flex flex-column gap-2 overflow-auto" style="max-height: 180px;">
            <?php foreach($all_categories as $cat): ?>
            <div class="form-check custom-check">
              <input class="form-check-input" type="radio" name="cat_filter" id="cat_<?= urlencode($cat) ?>" 
                <?= ($selected_cat == $cat) ? 'checked' : '' ?> onclick="window.location.href='search.php?cat=<?= urlencode($cat) ?>'">
              <label class="form-check-label w-100" for="cat_<?= urlencode($cat) ?>">
                <?= htmlspecialchars($cat) ?>
              </label>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="filter-group mb-4">
          <h6 class="fw-800 text-uppercase text-muted mb-3" style="font-size: .75rem; letter-spacing: 1px;">Brand</h6>
          <div class="search-within mb-3">
            <div class="input-group input-group-sm">
              <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
              <input type="text" class="form-control border-start-0 ps-0 shadow-none" placeholder="Search brands...">
            </div>
          </div>
          <div class="filter-options d-flex flex-column gap-2 overflow-auto" style="max-height: 200px;">
            <?php foreach($all_brands as $brand): ?>
            <div class="form-check custom-check">
              <input class="form-check-input brand-filter" type="checkbox" value="<?= htmlspecialchars($brand) ?>" id="br_<?= urlencode($brand) ?>"
                <?= in_array($brand, $selected_brands) ? 'checked' : '' ?>>
              <label class="form-check-label w-100" for="br_<?= urlencode($brand) ?>">
                <?= htmlspecialchars($brand) ?>
              </label>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="filter-group mb-4">
          <h6 class="fw-800 text-uppercase text-muted mb-3" style="font-size: .75rem; letter-spacing: 1px;">Price</h6>
          <div class="d-flex flex-column gap-2">
            <?php $ranges = [['min'=>0,'max'=>100], ['min'=>100,'max'=>200], ['min'=>200,'max'=>500], ['min'=>500,'max'=>10000]]; ?>
            <?php foreach($ranges as $r): ?>
            <div class="form-check custom-check">
              <input class="form-check-input price-filter" type="radio" name="price_range" id="price_<?= $r['min'] ?>" 
                data-min="<?= $r['min'] ?>" data-max="<?= $r['max'] ?>" <?= (($price_min == $r['min']) && ($price_max == $r['max'])) ? 'checked' : '' ?>>
              <label class="form-check-label w-100" for="price_<?= $r['min'] ?>">
                <?= $r['max'] >= 10000 ? 'Above ₹'.$r['min'] : '₹'.$r['min'].' - ₹'.$r['max'] ?>
              </label>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="filter-group mb-2">
          <h6 class="fw-800 text-uppercase text-muted mb-3" style="font-size: .75rem; letter-spacing: 1px;">Prescription</h6>
          <div class="form-check form-switch shadow-none">
            <input class="form-check-input" type="checkbox" role="switch" id="rxFilter" <?= isset($_GET['rx']) ? 'checked' : '' ?>>
            <label class="form-check-label fw-700 text-dark" for="rxFilter">Required</label>
          </div>
        </div>

      </div>
    </div>

    <!-- MAIN PRODUCT GRID -->
    <div class="col-lg-9">
      <!-- Title & Sort -->
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
          <h4 class="fw-800 m-0 text-dark">
            <?= $selected_cat ? htmlspecialchars($selected_cat) : 'All Products' ?>
          </h4>
          <span class="text-muted" style="font-size:.85rem;">Showing <?= count($filtered_products) ?> results</span>
        </div>
        
        <div class="sort-bar ms-auto">
          <div class="d-flex align-items-center gap-2">
            <label class="text-muted fw-600 mb-0" style="font-size:.85rem;white-space:nowrap;">Sort By:</label>
            <select class="form-select form-select-sm shadow-none" id="sortSelect">
              <option value="pop" <?= $sort_option == 'pop' ? 'selected' : '' ?>>Popularity</option>
              <option value="plth" <?= $sort_option == 'plth' ? 'selected' : '' ?>>Price: Low to High</option>
              <option value="phtl" <?= $sort_option == 'phtl' ? 'selected' : '' ?>>Price: High to Low</option>
              <option value="new" <?= $sort_option == 'new' ? 'selected' : '' ?>>Newest Arrivals</option>
              <option value="disc" <?= $sort_option == 'disc' ? 'selected' : '' ?>>Discount</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Grid -->
      <div class="row gy-4">
        <?php foreach ($filtered_products as $p): ?>
        <div class="col-xl-4 col-sm-6">
          <div class="product-card h-100 d-flex flex-column shadow-sm">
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
      </div> <!-- End Product Grid -->
    </div> <!-- End col-lg-9 -->
  </div> <!-- End row -->
</div> <!-- End container -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    const brandInputs = document.querySelectorAll('.brand-filter');
    const priceInputs = document.querySelectorAll('.price-filter');
    const rxSwitch = document.getElementById('rxFilter');
    const sortSelect = document.getElementById('sortSelect');

    function updateFilters() {
        const url = new URL(window.location.href);
        const searchQ = url.searchParams.get('q');
        const searchCat = url.searchParams.get('cat');
        
        // Clear all except q and cat
        url.search = '';
        if (searchQ) url.searchParams.set('q', searchQ);
        if (searchCat) url.searchParams.set('cat', searchCat);
        url.searchParams.delete('brands[]');
        brandInputs.forEach(input => {
            if (input.checked) url.searchParams.append('brands[]', input.value);
        });

        // Price
        const activePrice = Array.from(priceInputs).find(i => i.checked);
        if (activePrice) {
            url.searchParams.set('min', activePrice.dataset.min);
            url.searchParams.set('max', activePrice.dataset.max);
        }

        // Rx
        if (rxSwitch.checked) url.searchParams.set('rx', '1');
        else url.searchParams.delete('rx');

        // Sort
        url.searchParams.set('sort', sortSelect.value);

        window.location.href = url.toString();
    }

    brandInputs.forEach(input => input.addEventListener('change', updateFilters));
    priceInputs.forEach(input => input.addEventListener('change', updateFilters));
    rxSwitch.addEventListener('change', updateFilters);
    sortSelect.addEventListener('change', updateFilters);
});
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
