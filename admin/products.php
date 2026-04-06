<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'Inventory Management';
include '../includes/data.php';

// Fetch real products from DB
$stmt = $pdo->query("
    SELECT p.*, c.name as category, sc.name as subcategory, b.name as brand 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
    LEFT JOIN brands b ON p.brand_id = b.id 
    ORDER BY p.created_at DESC
");
$db_products = $stmt->fetchAll();

$msg = $_GET['msg'] ?? '';
$alert = '';
if($msg == 'added') $alert = ['type' => 'success', 'text' => 'Product added successfully!'];
if($msg == 'updated') $alert = ['type' => 'success', 'text' => 'Product updated successfully!'];
if($msg == 'deleted') $alert = ['type' => 'danger', 'text' => 'Product has been removed.'];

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
      
      <?php if($alert): ?>
        <div class="alert alert-<?= $alert['type'] ?> alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
          <i class="fas fa-check-circle me-2"></i> <?= $alert['text'] ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <div class="admin-table-wrap shadow-sm animate-fade-up">
        <div class="admin-table-header flex-wrap gap-3">
          <div class="d-flex align-items-center gap-3">
            <div class="input-group input-group-sm" style="width:250px;">
              <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-search"></i></span>
              <input type="text" class="form-control border-start-0 ps-0 shadow-none bg-light" placeholder="Search products...">
            </div>
          </div>
          
          <a href="add_product.php" class="btn btn-primary-custom py-2 px-3 fw-700 shadow-sm" style="font-size:.85rem;">
            <i class="fas fa-plus me-1"></i> Add Product
          </a>
        </div>
        
        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th width="80">Image</th>
                <th>Product Details</th>
                <th>Category</th>
                <th>Pricing (₹)</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Rx</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($db_products as $p): ?>
              <tr>
                <td>
                  <div class="bg-white border rounded p-1" style="width:50px;height:50px;">
                    <img src="../<?= htmlspecialchars($p['image'] ?? 'assets/img/product.png') ?>" alt="Product" class="w-100 h-100" style="object-fit:contain;">
                  </div>
                </td>
                <td>
                  <strong class="text-dark d-block mb-1 fs-6"><?= htmlspecialchars($p['name'] ?? 'Untitled') ?></strong>
                  <span class="text-uppercase fw-800 text-muted" style="font-size:.65rem;letter-spacing:1px;"><?= htmlspecialchars($p['brand'] ?? 'General') ?></span>
                </td>
                <td style="font-size: .85rem;">
                  <div class="fw-700 text-dark"><?= htmlspecialchars($p['category'] ?? 'General') ?></div>
                  <?php if($p['subcategory']): ?>
                    <div class="text-muted small">› <?= htmlspecialchars($p['subcategory'] ?? '') ?></div>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="fw-800 text-primary-dark fs-6 d-block">₹<?= number_format($p['price'], 2) ?></span>
                </td>
                <td>
                  <?php if($p['stock'] > 10): ?>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">In Stock (<?= $p['stock'] ?>)</span>
                  <?php elseif($p['stock'] > 0): ?>
                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2 py-1">Low Stock (<?= $p['stock'] ?>)</span>
                  <?php else: ?>
                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1">Out of Stock</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php 
                    $s = $p['status'] ?? 'Draft';
                    $s_class = ($s == 'Active') ? 'bg-success' : (($s == 'Draft') ? 'bg-secondary' : 'bg-danger');
                  ?>
                  <span class="badge <?= $s_class ?> bg-opacity-10 text-<?= str_replace('bg-','',$s_class) ?> border border-<?= str_replace('bg-','',$s_class) ?> border-opacity-25 px-2 py-1" style="font-size:.7rem;">
                    <?= $s ?>
                  </span>
                </td>
                <td>
                  <?php if($p['prescription_required']): ?>
                     <i class="fas fa-check-circle text-warning fs-5" title="Prescription Required"></i>
                  <?php else: ?>
                     <i class="fas fa-times-circle text-muted fs-5 opacity-50" title="Not Required"></i>
                  <?php endif; ?>
                </td>
                <td class="text-end">
                  <a href="edit_product.php?id=<?= $p['id'] ?>" class="action-btn action-edit shadow-sm" title="Edit"><i class="fas fa-pen"></i></a>
                  <button class="action-btn action-delete shadow-sm ms-1" onclick="confirmDelete(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['name'] ?? '')) ?>')"><i class="fas fa-trash-alt"></i></button>
                </td>
              </tr>
              <?php endforeach; 
              if (empty($db_products)): ?>
                <tr><td colspan="7" class="text-center py-4 text-muted">No products found in the inventory.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmDelete(id, name) {
    Swal.fire({
        title: 'Delete Product?',
        html: `Are you sure you want to delete <strong>"${name}"</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, Delete It!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `delete_product.php?id=${id}`;
        }
    });
}
</script>
</body>
</html>
