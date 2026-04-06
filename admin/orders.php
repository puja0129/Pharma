<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'Manage Orders';
include '../includes/data.php';

// --- CORE PHP CRUD LOGIC ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_order_status'])) {
        $id = (int)($_POST['order_id'] ?? 0);
        $status = trim($_POST['status'] ?? '');
        if ($id && in_array($status, ['Pending', 'Approved', 'Delivered', 'Cancelled'])) {
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
        }
        header("Location: orders.php");
        exit;
    }
}

// --- PAGINATION LOGIC ---
$items_per_page = 10;
$current_page = (int)($_GET['page'] ?? 1);
if ($current_page < 1) $current_page = 1;
$offset = ($current_page - 1) * $items_per_page;

// Count total orders for pagination
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_pages = ceil($total_orders / $items_per_page);

// Fetch paginated orders from database
$stmt = $pdo->prepare("
    SELECT o.*, u.name as customer_name, u.phone, 
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as items_count 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
    LIMIT ? OFFSET ?
");
$stmt->bindValue(1, $items_per_page, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$db_orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body style="background:var(--gray-50);">

<div class="admin-layout">
  <?php include 'includes/sidebar.php'; ?>
  
  <div class="flex-grow-1" style="overflow-x:hidden;">
    <?php include 'includes/topbar.php'; ?>
    
    <div class="p-4 p-md-5">
      
      <div class="admin-table-wrap shadow-sm animate-fade-up">
        <div class="admin-table-header">
          <div class="d-flex align-items-center gap-3">
            <div class="input-group input-group-sm" style="width:250px;">
              <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-search"></i></span>
              <input type="text" class="form-control border-start-0 ps-0 shadow-none bg-light" placeholder="Search orders...">
            </div>
            
            <select class="form-select form-select-sm shadow-none bg-light" style="width:150px;">
              <option value="">All Statuses</option>
              <option value="Pending">Pending</option>
              <option value="Approved">Approved</option>
              <option value="Delivered">Delivered</option>
              <option value="Cancelled">Cancelled</option>
            </select>
          </div>
          
          <a href="export_orders.php" class="btn btn-outline-secondary btn-sm py-1 px-3 fw-700 shadow-sm" style="font-size:.85rem;">
            <i class="fas fa-file-export me-1"></i> Export CSV
          </a>
        </div>
        
        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Date & Time</th>
                <th>Customer</th>
                <th>Total Items</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Status</th>
                <th class="text-end">Manage</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($db_orders as $o): ?>
              <tr>
                <td><strong class="text-dark">ORD-<?= sprintf('%06d', $o['id']) ?></strong></td>
                <td>
                  <span class="d-block mb-1"><?= date('d M Y', strtotime($o['created_at'])) ?></span>
                  <span class="text-muted" style="font-size:.7rem;"><?= date('H:i A', strtotime($o['created_at'])) ?></span>
                </td>
                <td>
                  <strong class="text-dark d-block mb-1"><?= htmlspecialchars($o['customer_name'] ?? 'Guest') ?></strong>
                  <span class="text-muted" style="font-size:.7rem;"><?= htmlspecialchars($o['phone'] ?? 'N/A') ?></span>
                </td>
                <td class="fw-700 text-secondary"><?= $o['items_count'] ?> Items</td>
                <td class="fw-800 text-primary-dark fs-6">₹<?= number_format($o['total_amount'], 2) ?></td>
                <td><span class="badge bg-light text-dark border fw-800">PREPAID</span></td>
                <td>
                  <form method="POST" action="orders.php" style="display:inline;">
                    <input type="hidden" name="update_order_status" value="1">
                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                    <select name="status" class="form-select form-select-sm fw-700 shadow-none border-0" 
                            onchange="this.form.submit()"
                            style="font-size:.75rem; background-color:transparent; padding-left:0; width:110px; color:var(--primary-dark); cursor:pointer;">
                      <option value="Pending"   <?= $o['status']=='Pending'?'selected':'' ?>>Pending</option>
                      <option value="Approved"  <?= $o['status']=='Approved'?'selected':'' ?>>Approved</option>
                      <option value="Delivered" <?= $o['status']=='Delivered'?'selected':'' ?>>Delivered</option>
                      <option value="Cancelled" <?= $o['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
                    </select>
                  </form>
                </td>
                <td class="text-end">
                  <a href="view_order.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-primary py-1 px-3 fw-700 shadow-sm" style="font-size:.75rem;">Details</a>
                </td>
              </tr>
              <?php endforeach; 
              if (empty($db_orders)): ?>
                <tr><td colspan="8" class="text-center py-4 text-muted">No orders found matching your criteria.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
          <small class="text-muted fw-600">Showing <?= count($db_orders) ?> of <?= $total_orders ?> orders</small>
          <nav aria-label="Page navigation">
            <ul class="pagination pagination-sm pharma-pagination m-0">
              <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $current_page - 1 ?>"><i class="fas fa-chevron-left"></i></a>
              </li>
              
              <?php for($i = 1; $i <= $total_pages; $i++): ?>
              <li class="page-item <?= ($i == $current_page) ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
              </li>
              <?php endfor; ?>
              
              <li class="page-item <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $current_page + 1 ?>"><i class="fas fa-chevron-right"></i></a>
              </li>
            </ul>
          </nav>
        </div>
        
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
