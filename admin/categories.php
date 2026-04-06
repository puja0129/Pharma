<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'Product Categories';
include '../includes/data.php';

// Fetch categories and subcategories from DB
$catStmt = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
$db_categories = $catStmt->fetchAll();

$subStmt = $pdo->query("SELECT * FROM sub_categories");
$db_subcategories = $subStmt->fetchAll();

// Map subcategories
$cat_list = [];
foreach($db_categories as $c) {
    $subs = array_filter($db_subcategories, fn($s) => $s['category_id'] == $c['id']);
    $cat_list[] = [
        'id' => $c['id'],
        'name' => $c['name'],
        'subs' => $subs
    ];
}

$msg = $_GET['msg'] ?? '';
$alert = '';
if($msg == 'added') $alert = ['type' => 'success', 'text' => 'Category added successfully!'];
if($msg == 'updated') $alert = ['type' => 'success', 'text' => 'Updated successfully!'];
if($msg == 'deleted') $alert = ['type' => 'danger', 'text' => 'Category deleted.'];
if($msg == 'sub_added') $alert = ['type' => 'success', 'text' => 'Sub-category added!'];
if($msg == 'sub_deleted') $alert = ['type' => 'danger', 'text' => 'Sub-category deleted.'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body class="bg-light admin-body">

<div class="d-flex">
  <?php include 'includes/sidebar.php'; ?>

  <div class="flex-grow-1 overflow-hidden">
    <?php include 'includes/topbar.php'; ?>

    <div class="admin-content p-4">
      
      <?php if($alert): ?>
        <div class="alert alert-<?= $alert['type'] ?> alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
          <i class="fas fa-check-circle me-2"></i> <?= $alert['text'] ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h4 class="fw-800 text-dark mb-1">Categories & Sub-categories</h4>
          <p class="text-muted fw-600 mb-0">Manage your product taxonomy and hierarchy</p>
        </div>
        <div class="d-flex gap-2">
          <a href="add_sub_category.php" class="btn btn-outline-custom py-2 px-3 fw-700 shadow-sm" style="font-size:.85rem;">
            <i class="fas fa-plus me-1"></i> Add Sub-category
          </a>
          <a href="add_category.php" class="btn btn-primary-custom py-2 px-3 fw-700 shadow-sm" style="font-size:.85rem;">
            <i class="fas fa-plus me-1"></i> Add Category
          </a>
        </div>
      </div>

      <!-- STAT CARDS -->
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <div class="stat-card shadow-sm border-0 d-flex align-items-center p-3" style="background: white; border-radius:15px;">
            <div class="admin-avatar bg-light-primary text-primary me-3 fs-4"><i class="fas fa-layer-group"></i></div>
            <div>
              <div class="text-muted fw-700 small text-uppercase">Total Categories</div>
              <div class="fs-4 fw-800 text-dark"><?= count($db_categories) ?></div>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="stat-card shadow-sm border-0 d-flex align-items-center p-3" style="background: white; border-radius:15px;">
            <div class="admin-avatar bg-light-success text-success me-3 fs-4"><i class="fas fa-sitemap"></i></div>
            <div>
              <div class="text-muted fw-700 small text-uppercase">Total Sub-categories</div>
              <div class="fs-4 fw-800 text-dark"><?= count($db_subcategories) ?></div>
            </div>
          </div>
        </div>
      </div>

      <!-- MAIN TABLE -->
      <div class="admin-table-wrap shadow-sm border-0 overflow-hidden" style="background:white; border-radius:15px;">
        <div class="table-responsive">
          <table class="table pharma-admin-table align-middle m-0">
            <thead class="bg-light">
              <tr>
                <th class="ps-4">Category Name</th>
                <th>Sub-categories</th>
                <th>Status</th>
                <th class="text-end pe-4">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($cat_list as $cat): ?>
              <tr>
                <td class="ps-4 fw-700 text-dark"><?= htmlspecialchars($cat['name']) ?></td>
                <td>
                  <?php if(empty($cat['subs'])): ?>
                    <span class="text-muted small">None</span>
                  <?php else: ?>
                    <div class="d-flex flex-wrap gap-2">
                    <?php foreach($cat['subs'] as $sub): ?>
                      <div class="badge-subcat d-flex align-items-center gap-2 px-2 py-1 rounded border bg-light text-primary" style="font-size: .75rem; font-weight: 600;">
                        <span><?= htmlspecialchars($sub['name']) ?></span>
                        <div class="d-flex gap-1 ms-2 border-start ps-1 op-7">
                          <a href="edit_sub_category.php?id=<?= $sub['id'] ?>" class="text-primary"><i class="fas fa-edit"></i></a>
                          <a href="javascript:void(0)" onclick="confirmDeleteSub(<?= $sub['id'] ?>, '<?= htmlspecialchars($sub['name']) ?>')" class="text-danger"><i class="fas fa-trash-alt"></i></a>
                        </div>
                      </div>
                    <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td><span class="badge badge-status bg-light-success text-success fw-800">Active</span></td>
                <td class="text-end pe-4">
                  <div class="action-btns">
                    <a href="edit_category.php?id=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-primary border-0" title="Edit"><i class="fas fa-pen"></i></a>
                    <button class="btn btn-sm btn-outline-danger border-0" onclick="confirmDelete(<?= $cat['id'] ?>, '<?= htmlspecialchars($cat['name']) ?>')" title="Delete"><i class="fas fa-trash"></i></button>
                  </div>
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
        title: 'Delete Category?',
        html: `Are you sure you want to delete <strong>"${name}"</strong>?<br><small class="text-danger">This will also delete all linked sub-categories.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, Delete It!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `delete_category.php?id=${id}`;
        }
    });
}

function confirmDeleteSub(id, name) {
    Swal.fire({
        title: 'Delete Sub-category?',
        html: `Delete <strong>"${name}"</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `delete_sub_category.php?id=${id}`;
        }
    });
}
</script>
</body>
</html>
