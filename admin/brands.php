<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'Brand Management';
include '../includes/data.php';

// Fetch real brands from DB
$stmt = $pdo->query("SELECT * FROM brands ORDER BY id ASC");
$db_brands = $stmt->fetchAll();

$msg = $_GET['msg'] ?? '';
$alert = '';
if($msg == 'added') $alert = ['type' => 'success', 'text' => 'Brand added successfully!'];
if($msg == 'updated') $alert = ['type' => 'success', 'text' => 'Brand updated successfully!'];
if($msg == 'deleted') $alert = ['type' => 'danger', 'text' => 'Brand has been removed.'];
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
        <div class="admin-table-header d-flex justify-content-between align-items-center">
            <h5 class="m-0">Product Brands</h5>
            <a href="add_brand.php" class="btn btn-primary-custom py-2 px-3 fw-700 shadow-sm" style="font-size:.85rem;">
                <i class="fas fa-plus me-1"></i> Add Brand
            </a>
        </div>
        
        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th width="100">ID</th>
                <th>Brand Name</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($db_brands as $b): ?>
              <tr>
                <td class="fw-800 text-muted">#<?= $b['id'] ?></td>
                <td class="fw-700 text-dark"><?= htmlspecialchars($b['name']) ?></td>
                <td class="text-end">
                  <a href="edit_brand.php?id=<?= $b['id'] ?>" class="action-btn action-edit shadow-sm" title="Edit"><i class="fas fa-pen"></i></a>
                  <button class="action-btn action-delete shadow-sm ms-1" onclick="confirmDelete(<?= $b['id'] ?>, '<?= htmlspecialchars($b['name']) ?>')"><i class="fas fa-trash-alt"></i></button>
                </td>
              </tr>
              <?php endforeach; ?>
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
        title: 'Delete Brand?',
        html: `Are you sure you want to delete <strong>"${name}"</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, Delete It!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `delete_brand.php?id=${id}`;
        }
    });
}
</script>
</body>
</html>
