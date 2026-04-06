<?php /* includes/navbar.php — Reusable Navbar */ 
$cart_count = 0;
if (isLoggedIn()) {
    $u = getUser();
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$u['id']]);
    $cart_count = (int)$stmt->fetchColumn() ?: 0;
}
?>
<!-- INFO STRIP -->


<!-- MAIN NAVBAR -->
<nav class="pharma-navbar navbar navbar-expand-lg">
  <div class="container">
    <!-- Brand -->
    <a class="navbar-brand me-3" href="index.php">
      <span class="logo-text"><i class="fas fa-pills me-1"></i>Pharma<span>Plus</span></span>
    </a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Collapsible -->
    <div class="collapse navbar-collapse" id="mainNav">
      <!-- Search Bar -->
      <form id="searchForm" action="search.php" method="GET" class="search-wrap d-flex mx-auto my-2 my-lg-0" novalidate>
        <input type="text" id="searchInput" name="q" class="form-control" placeholder="Search medicines, health products…">
        <button type="submit" class="btn-search"><i class="fas fa-search"></i></button>
        <div
          class="position-absolute translate-middle-y start-0 ms-2 text-danger fw-700 bg-white p-1 rounded shadow-sm d-none"
          id="searchError" style="top: 100%; font-size: .75rem; z-index: 1000;">Please enter a keyword</div>
      </form>

      <!-- Right Side Actions -->
      <ul class="navbar-nav ms-3 align-items-center gap-2 flex-row flex-wrap">
        <li class="nav-item">
          <a class="nav-link fw-600 text-muted" href="offers.php" style="font-size:.88rem;font-weight:600;">
            <i class="fas fa-tags me-1 text-warning"></i> Offers
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-600 text-muted" href="blog.php" style="font-size:.88rem;font-weight:600;">
            <i class="fas fa-newspaper me-1"></i> Blog
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-600 text-muted" href="orders.php" style="font-size:.88rem;font-weight:600;">
            <i class="fas fa-box me-1"></i> Orders
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-600 text-muted" href="upload-prescription.php"
            style="font-size:.88rem;font-weight:600;">
            <i class="fas fa-file-prescription me-1"></i> Upload Rx
          </a>
        </li>
        <?php if (isLoggedIn()): ?>
          <li class="nav-item ms-lg-2">
            <a href="cart.php" class="btn btn-cart position-relative">
              <i class="fas fa-shopping-cart me-1"></i> Cart
              <span class="cart-badge"><?= $cart_count ?></span>
            </a>
          </li>
          <?php $u = getUser(); ?>
          <li class="nav-item dropdown ms-lg-2">
            <a class="nav-link dropdown-toggle fw-700 text-dark d-flex align-items-center gap-2" href="#"
              id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <div
                style="width:32px;height:32px;background:var(--primary-light);color:var(--primary-dark);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1rem;">
                <?= strtoupper(substr($u['name'], 0, 1)) ?>
              </div>
              <span class="d-none d-lg-inline"><?= e(explode(' ', $u['name'])[0]) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="userDropdown">
              <?php if(isAdmin()): ?>
                <li><a class="dropdown-item py-2 fw-700 text-primary" href="admin/index.php"><i class="fas fa-chart-line me-2 opacity-100"></i>Admin Dashboard</a></li>
                <li><hr class="dropdown-divider"></li>
              <?php endif; ?>
              <li><a class="dropdown-item py-2" href="orders.php"><i class="fas fa-box me-2 opacity-50"></i>My Orders</a>
              </li>
              <li><a class="dropdown-item py-2" href="wishlist.php"><i class="fas fa-heart me-2 opacity-50"></i>My Wishlist</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item py-2 text-danger" href="logout.php"><i
                    class="fas fa-sign-out-alt me-2 opacity-50"></i>Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item ms-lg-2">
            <a href="login.php" class="btn btn-login">Login</a>
          </li>
          <li class="nav-item">
            <a href="register.php" class="btn btn-signup">Sign Up</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- CATEGORY NAV -->
<div class="bg-white border-bottom py-1 d-none d-lg-block shadow-sm" style="background:var(--gray-50)!important;">
  <div class="container d-flex align-items-center gap-4 overflow-auto">
    <?php
    $categories = [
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
    foreach ($categories as $cat): ?>
      <a href="search.php?cat=<?= urlencode($cat['label']) ?>" class="d-flex align-items-center gap-1 text-nowrap py-2"
        style="font-size:.8rem;font-weight:600;color:var(--text-secondary);transition:color .2s;"
        onmouseover="this.style.color='<?= $cat['color'] ?>'" onmouseout="this.style.color='var(--text-secondary)'">
        <i class="fas <?= $cat['icon'] ?> me-1" style="color:<?= $cat['color'] ?>"></i>
        <?= $cat['label'] ?>
      </a>
    <?php endforeach; ?>
    <a href="categories.php" class="ms-auto text-nowrap py-2"
      style="font-size:.8rem;font-weight:700;color:var(--primary-dark);">
      All Categories <i class="fas fa-chevron-right ms-1" style="font-size:.7rem;"></i>
    </a>
  </div>
</div>