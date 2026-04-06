<?php // admin/includes/sidebar.php ?>
<aside class="admin-sidebar shadow-lg">
  <div class="sidebar-brand">
    <a href="index.php" class="text-decoration-none d-block">
      <span class="logo-text"><i class="fas fa-pills me-2 text-primary"></i>Pharma<span>Plus</span></span>
      <small class="d-block mt-1">Admin Command Center</small>
    </a>
  </div>
  
  <nav class="sidebar-nav">
    <div class="nav-section">Main Menu</div>
    
    <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
      <i class="fas fa-chart-line"></i> Dashboard
    </a>
    
    <div class="nav-section mt-2">Catalog</div>
    <a href="products.php" class="<?= basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : '' ?>">
      <i class="fas fa-boxes"></i> Inventory
    </a>
    <a href="categories.php" class="<?= basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : '' ?>">
      <i class="fas fa-th-list"></i> Categories
    </a>
    <a href="brands.php" class="<?= basename($_SERVER['PHP_SELF']) == 'brands.php' ? 'active' : '' ?>">
      <i class="fas fa-tags"></i> Brands
    </a>
    <a href="gallery.php" class="<?= basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : '' ?>">
      <i class="fas fa-images"></i> Media Gallery
    </a>
    
    <div class="nav-section mt-2">Sales</div>
    <a href="orders.php" class="<?= basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : '' ?>">
      <i class="fas fa-shopping-cart"></i> Orders
      <?php 
         $p_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn(); 
         if($p_orders > 0): 
      ?>
      <span class="badge-count bg-danger"><?= $p_orders ?></span>
      <?php endif; ?>
    </a>
    <a href="prescriptions.php" class="<?= basename($_SERVER['PHP_SELF']) == 'prescriptions.php' ? 'active' : '' ?>">
      <i class="fas fa-file-prescription"></i> Prescriptions
      <?php 
         $p_rx = $pdo->query("SELECT COUNT(*) FROM prescriptions WHERE status = 'Pending'")->fetchColumn(); 
         if($p_rx > 0): 
      ?>
      <span class="badge-count bg-warning text-dark"><?= $p_rx ?></span>
      <?php endif; ?>
    </a>

    <div class="nav-section mt-2">Content</div>
    <a href="blogs.php" class="<?= basename($_SERVER['PHP_SELF']) == 'blogs.php' ? 'active' : '' ?>">
      <i class="fas fa-newspaper"></i> Blog Articles
      <?php 
         $t_blogs = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn(); 
         if($t_blogs > 0): 
      ?>
      <span class="badge-count" style="background:var(--primary);"><?= $t_blogs ?></span>
      <?php endif; ?>
    </a>
    
    <div class="nav-section mt-2">People</div>
    <a href="customers.php" class="<?= basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : '' ?>">
      <i class="fas fa-users"></i> Customers
    </a>
    <a href="admins.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admins.php' ? 'active' : '' ?>">
      <i class="fas fa-user-shield"></i> Admins
    </a>
    
    <hr class="border-secondary mx-3 mt-4 mb-2 opacity-25">
    <a href="../index.php" class="text-info mt-2">
      <i class="fas fa-external-link-alt"></i> View Live Site
    </a>
    <a href="../logout.php" class="text-danger">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </nav>
</aside>
<div id="sidebarOverlay" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.4); z-index:1040;"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const sidebar = document.querySelector('.admin-sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (mobileBtn && sidebar) {
        mobileBtn.addEventListener('click', function() {
            sidebar.classList.add('show');
            overlay.style.display = 'block';
        });

        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            overlay.style.display = 'none';
        });
    }
});
</script>
