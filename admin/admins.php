<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'System Admins';
include '../includes/data.php';

// Fetch real admins from DB
$stmt = $pdo->query("SELECT * FROM users WHERE role = 'admin' ORDER BY created_at DESC");
$db_admins = $stmt->fetchAll();

$msg = $_GET['msg'] ?? '';
$alert = '';
if($msg == 'added') $alert = ['type' => 'success', 'text' => 'Admin added successfully!'];
if($msg == 'updated') $alert = ['type' => 'success', 'text' => 'Admin updated successfully!'];
if($msg == 'deleted') $alert = ['type' => 'success', 'text' => 'Admin removed.'];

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

      <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h4 class="fw-800 mb-1">System Admins</h4>
          <p class="text-muted fw-600 mb-0">Manage platform administrators and roles</p>
        </div>
      </div>

      <div class="admin-table-wrap shadow-sm">
        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Admin Name</th>
                <th>Email</th>
                <th>Role (Rights)</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($db_admins as $a): ?>
              <tr>
                <td><strong class="text-dark"><?= htmlspecialchars($a['name']) ?></strong></td>
                <td><?= htmlspecialchars($a['email']) ?></td>
                <td><span class="badge" style="background:var(--primary-light);color:var(--primary-dark);"><?= htmlspecialchars($a['role']) ?></span></td>
                <td><span class="status-badge status-delivered">Active</span></td>
                <td class="text-end">
                  <a href="edit_admin.php?id=<?= $a['id'] ?>" class="action-btn action-edit shadow-sm" title="Edit"><i class="fas fa-pen"></i></a>
                  <?php if($a['id'] != $_SESSION['user_id']): ?>
                    <button class="action-btn action-delete shadow-sm ms-1" onclick="confirmDelete(<?= $a['id'] ?>, '<?= htmlspecialchars($a['name']) ?>')" title="Delete"><i class="fas fa-trash-alt"></i></button>
                  <?php endif; ?>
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
        title: 'Remove Admin?',
        html: `Are you sure you want to remove <strong>"${name}"</strong> access?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, Remove Access'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `delete_admin.php?id=${id}`;
        }
    });
}
</script>
</body>
</html>
