<?php
require_once '../includes/config.php';
requireAdmin();

$order_id = (int)($_GET['id'] ?? 0);

if (!$order_id) {
    header("Location: orders.php");
    exit;
}

// Fetch order and customer info
$stmt = $pdo->prepare("
    SELECT o.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ? 
    LIMIT 1
");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    die("Order not found.");
}

// Fetch order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name as product_name, p.image as product_image 
    FROM order_items oi 
    LEFT JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

$page_title = 'Order Details — ORD-' . sprintf('%06d', $order_id);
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
      <div class="d-flex align-items-center justify-content-between mb-4">
        <a href="orders.php" class="btn btn-sm btn-outline-secondary px-3 fw-700">
           <i class="fas fa-arrow-left me-1"></i> Back to Orders
        </a>
        <div class="d-flex gap-2">
           <a href="../invoice.php?id=<?= $order_id ?>" target="_blank" class="btn btn-sm btn-light border px-3 fw-700"><i class="fas fa-print me-1"></i> Print Invoice</a>
        </div>
      </div>

      <div class="row">
        <!-- ORDER DETAILS -->
        <div class="col-lg-8">
          <div class="card border-0 shadow-sm mb-4" style="border-radius:var(--radius-lg);">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
               <h5 class="fw-800 text-dark mb-0">Order Summary</h5>
            </div>
            <div class="card-body p-4">
              <div class="table-responsive">
                <table class="table align-middle">
                  <thead class="text-muted" style="font-size:.75rem; text-transform:uppercase; letter-spacing:1px;">
                    <tr>
                      <th>Product</th>
                      <th>Price</th>
                      <th>Qty</th>
                      <th class="text-end">Total</th>
                    </tr>
                  </thead>
                  <tbody class="border-top-0">
                    <?php foreach($items as $item): ?>
                    <tr>
                      <td>
                        <div class="d-flex align-items-center gap-3">
                          <img src="../<?= htmlspecialchars($item['product_image'] ?? 'assets/img/product.png') ?>" 
                               style="width:45px;height:45px;object-fit:contain;" class="border rounded p-1 bg-white">
                          <span class="fw-700 text-dark"><?= htmlspecialchars($item['product_name'] ?? 'Deleted Product') ?></span>
                        </div>
                      </td>
                      <td class="fw-600">₹<?= number_format($item['price'], 2) ?></td>
                      <td class="fw-600">x<?= $item['quantity'] ?></td>
                      <td class="text-end fw-800 text-primary-dark">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
                  <tfoot class="border-top">
                    <tr>
                      <td colspan="3" class="text-end py-3 fw-700 text-muted">Subtotal</td>
                      <td class="text-end py-3 fw-800 fs-6 text-dark font-monospace">₹<?= number_format($order['total_amount'], 2) ?></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- CUSTOMER & STATUS -->
        <div class="col-lg-4">
          <!-- Status Card -->
          <div class="card border-0 shadow-sm mb-4" style="border-radius:var(--radius-lg);">
            <div class="card-body p-4">
              <label class="text-muted fw-800 small text-uppercase mb-3 d-block">Order Status</label>
              <form method="POST" action="orders.php">
                <input type="hidden" name="update_order_status" value="1">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <select name="status" class="form-select fw-700 mb-3 shadow-none border-dashed" style="padding:.6rem .8rem;">
                  <option value="Pending"   <?= $order['status']=='Pending'?'selected':'' ?>>Pending</option>
                  <option value="Approved"  <?= $order['status']=='Approved'?'selected':'' ?>>Approved</option>
                  <option value="Delivered" <?= $order['status']=='Delivered'?'selected':'' ?>>Delivered</option>
                  <option value="Cancelled" <?= $order['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
                </select>
                <button type="submit" class="btn btn-primary-custom w-100 py-2 fw-800">Update Status</button>
              </form>
            </div>
          </div>

          <!-- Customer info -->
          <div class="card border-0 shadow-sm" style="border-radius:var(--radius-lg);">
            <div class="card-body p-4">
              <label class="text-muted fw-800 small text-uppercase mb-3 d-block">Customer Details</label>
              <div class="d-flex align-items-center gap-3 mb-4">
                <div class="bg-primary-light text-primary-dark rounded-circle d-flex align-items-center justify-content-center" style="width:50px;height:50px;font-size:1.2rem;">
                  <i class="fas fa-user"></i>
                </div>
                <div>
                  <h6 class="fw-800 mb-0"><?= htmlspecialchars($order['customer_name']) ?></h6>
                  <small class="text-muted">Customer since <?= date('Y', strtotime($order['created_at'])) ?></small>
                </div>
              </div>
              
              <ul class="list-unstyled mb-0 d-grid gap-3">
                <li class="d-flex gap-3 align-items-center">
                  <i class="fas fa-envelope text-muted" style="width:16px;"></i>
                  <span class="fw-600 small text-dark"><?= htmlspecialchars($order['customer_email']) ?></span>
                </li>
                <li class="d-flex gap-3 align-items-center">
                  <i class="fas fa-phone text-muted" style="width:16px;"></i>
                  <span class="fw-600 small text-dark"><?= htmlspecialchars($order['customer_phone']) ?></span>
                </li>
              </ul>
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
