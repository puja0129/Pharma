<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'Dashboard';
include '../includes/data.php';

// Fetch stats
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$total_prescriptions = $pdo->query("SELECT COUNT(*) FROM prescriptions WHERE status = 'Pending'")->fetchColumn(); 
$low_stock_products = $pdo->query("SELECT * FROM products WHERE stock < 10 ORDER BY stock ASC LIMIT 5")->fetchAll();


// Include the generic HTML head but with admin adjustments
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body style="background:var(--gray-50);">

<div class="admin-layout">
  
  <?php include 'includes/sidebar.php'; ?>
  
  <!-- MAIN CONTENT -->
  <div class="flex-grow-1" style="overflow-x:hidden;">
    
    <?php include 'includes/topbar.php'; ?>
    
    <div class="p-4 p-md-5">
      
      <!-- STAT CARDS -->
      <div class="row gy-4 mb-5">
        <!-- Total Products Card -->
        <div class="col-xl-3 col-sm-6">
          <a href="products.php" class="stat-card shadow-sm text-decoration-none d-flex align-items-center mb-0">
            <div class="stat-icon bg-primary-light text-primary-dark"><i class="fas fa-boxes"></i></div>
            <div class="ms-3">
              <p class="mb-0 text-muted small fw-600">Total Products</p>
              <h3 class="fw-800 mb-0"><?= number_format($total_products) ?></h3>
              <div class="trend trend-up mt-1 small"><i class="fas fa-check-circle"></i> Live in catalog</div>
            </div>
          </a>
        </div>
        
        <!-- Total Orders Card -->
        <div class="col-xl-3 col-sm-6">
          <a href="orders.php" class="stat-card shadow-sm text-decoration-none d-flex align-items-center mb-0">
            <div class="stat-icon bg-warning text-dark" style="background:#fff3cd !important;"><i class="fas fa-shopping-cart"></i></div>
            <div class="ms-3">
              <p class="mb-0 text-muted small fw-600">Total Orders</p>
              <h3 class="fw-800 mb-0"><?= number_format($total_orders) ?></h3>
              <div class="trend trend-up mt-1 small"><i class="fas fa-arrow-up"></i> Lifetime orders</div>
            </div>
          </a>
        </div>
        
        <!-- Total Users Card -->
        <div class="col-xl-3 col-sm-6">
          <a href="customers.php" class="stat-card shadow-sm text-decoration-none d-flex align-items-center mb-0">
            <div class="stat-icon" style="background:#cff4fc; color:#0c5460;"><i class="fas fa-users"></i></div>
            <div class="ms-3">
              <p class="mb-0 text-muted small fw-600">Total Users</p>
              <h3 class="fw-800 mb-0"><?= number_format($total_users) ?></h3>
              <div class="trend trend-down mt-1 small"><i class="fas fa-arrow-down"></i> 1.5% this month</div>
            </div>
          </a>
        </div>
        
        <!-- Pending Rx Card -->
        <div class="col-xl-3 col-sm-6">
          <a href="prescriptions.php" class="stat-card shadow-sm text-decoration-none d-flex align-items-center mb-0">
            <div class="stat-icon" style="background:#f8d7da; color:#721c24;"><i class="fas fa-file-prescription"></i></div>
            <div class="ms-3">
              <p class="mb-0 text-muted small fw-600">Pending Rx</p>
              <h3 class="fw-800 mb-0"><?= number_format($total_prescriptions) ?></h3>
              <div class="trend trend-up mt-1 small"><i class="fas fa-exclamation-circle"></i> Requires attention</div>
            </div>
          </a>
        </div>
      </div>

<?php 
// Fetch recent 5 orders from real DB
$recent_orders = $pdo->query("
    SELECT o.*, u.name as customer_name, u.email as customer_email,
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as items_count 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC LIMIT 5
")->fetchAll();
?>

      <!-- RECENT ORDERS & LOW STOCK -->
      <div class="row">
        <div class="col-lg-8">
            <div class="admin-table-wrap shadow-sm mb-5 animate-fade-up">
                <div class="admin-table-header">
                  <h5 class="mb-0">Recent Orders</h5>
                  <a href="orders.php" class="btn btn-sm btn-outline-custom py-1">View All <i class="fas fa-arrow-right ms-1" style="font-size:.7rem;"></i></a>
                </div>
                <div class="table-responsive">
                  <table class="admin-table">
                    <thead>
                      <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach($recent_orders as $order): ?>
                      <tr>
                        <td class="fw-800 text-dark">ORD-<?= sprintf('%06d', $order['id']) ?></td>
                        <td class="fw-500"><?= htmlspecialchars($order['customer_name'] ?? 'Guest') ?></td>
                        <td class="fw-800 text-primary-dark">₹<?= number_format($order['total_amount'], 2) ?></td>
                        <td><span class="status-badge status-<?= strtolower($order['status']) ?>"><?= htmlspecialchars($order['status']) ?></span></td>
                      </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- NEW CUSTOMERS TABLE -->
            <div class="admin-table-wrap shadow-sm mb-4 bg-white">
                <div class="admin-table-header border-bottom py-3 px-4">
                  <h6 class="mb-0 fw-800 text-dark"><i class="fas fa-user-plus me-2 text-primary"></i>Latest Customers</h6>
                </div>
                <div class="table-responsive">
                  <table class="table table-borderless align-middle mb-0" style="font-size: .8rem;">
                    <tbody>
                      <?php 
                      $latest_users = $pdo->query("SELECT * FROM users WHERE role = 'User' ORDER BY id DESC LIMIT 5")->fetchAll();
                      foreach($latest_users as $lu): ?>
                      <tr class="border-bottom">
                        <td class="py-3 ps-4">
                          <div class="fw-700 text-dark"><?= htmlspecialchars($lu['name']) ?></div>
                          <div class="text-muted small"><?= htmlspecialchars($lu['email']) ?></div>
                        </td>
                        <td class="text-end pe-4">
                          <span class="text-muted" style="font-size: .65rem;"><?= date('d M', strtotime($lu['created_at'] ?? 'now')) ?></span>
                        </td>
                      </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
            </div>

            <!-- LOW STOCK ALERT -->
            <div class="admin-table-wrap shadow-sm mb-5 bg-white p-0">
                <div class="admin-table-header border-bottom py-3 px-4">
                  <h6 class="mb-0 fw-800 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Low Stock Alert</h6>
                </div>
                <div class="p-3">
                  <?php if(empty($low_stock_products)): ?>
                    <div class="text-center py-4 text-muted small">All inventory levels are healthy.</div>
                  <?php else: ?>
                    <?php foreach($low_stock_products as $lp): ?>
                      <div class="d-flex align-items-center justify-content-between p-2 mb-2 rounded bg-light border-start border-danger border-3">
                        <div class="text-truncate me-2">
                           <div class="fw-700 text-dark small text-truncate" style="max-width:150px;"><?= htmlspecialchars($lp['name'] ?? '') ?></div>
                           <div class="text-muted" style="font-size:.65rem;">ID: PRD-<?= $lp['id'] ?></div>
                        </div>
                        <div class="badge bg-danger p-1 px-2" style="font-size:.7rem;">Stock: <?= $lp['stock'] ?></div>
                      </div>
                    <?php endforeach; ?>
                    <div class="text-center mt-3">
                      <a href="products.php" class="btn btn-sm btn-link text-decoration-none fw-700 small">Manage Inventory</a>
                    </div>
                  <?php endif; ?>
                </div>
            </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
