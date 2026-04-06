<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'Manage Customers';
include '../includes/data.php';

// --- CORE PHP CRUD LOGIC ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['delete_customer'])) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id) {
      $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
      $stmt->execute([$id]);
    }
    header("Location: customers.php");
    exit;
  }
}

// Fetch real customers from DB
$stmt = $pdo->query("
    SELECT u.*, 
           (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as total_orders
    FROM users u 
    WHERE u.role = 'user'
    ORDER BY u.created_at DESC
");
$db_customers = $stmt->fetchAll();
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
          <div>
            <h4 class="fw-800 mb-1">Customers</h4>
            <p class="text-muted fw-600 mb-0">View and manage registered users</p>
          </div>
        </div>

        <div class="admin-table-wrap shadow-sm">
          <div class="admin-table-header">
            <h5 class="mb-0">All Customers</h5>
          </div>
          <div class="table-responsive">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Contact info</th>
                  <th>Total Orders</th>
                  <th>Status</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($db_customers as $c): ?>
                  <tr>
                    <td class="fw-700 text-muted">USR-<?= sprintf('%04d', $c['id']) ?></td>
                    <td><strong class="text-dark"><?= htmlspecialchars($c['name']) ?></strong></td>
                    <td>
                      <div class="fs-6"><?= htmlspecialchars($c['email']) ?></div>
                      <div class="text-muted" style="font-size:.75rem;"><?= htmlspecialchars($c['phone'] ?? 'N/A') ?>
                      </div>
                    </td>
                    <td class="fw-800 text-primary-dark"><?= $c['total_orders'] ?> Orders</td>
                    <td><span class="badge border bg-light text-dark fw-800">Active</span></td>
                    <td class="text-end">

                      <button class="action-btn action-delete shadow-sm ms-1" data-id="<?= $c['id'] ?>"><i
                          class="fas fa-trash-alt"></i></button>
                    </td>
                  </tr>
                <?php endforeach;
                if (empty($db_customers)): ?>
                  <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No customers found.</td>
                  </tr>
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
    document.querySelectorAll('.action-delete').forEach(btn => {
      btn.addEventListener('click', function () {
        const id = this.getAttribute('data-id');
        Swal.fire({
          title: 'Delete Customer?',
          text: 'Are you sure? This will remove the customer account permanently.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          confirmButtonText: 'Yes, Delete'
        }).then((result) => {
          if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.value = id;
            const delInput = document.createElement('input');
            delInput.type = 'hidden';
            delInput.name = 'delete_customer';
            delInput.value = '1';
            form.appendChild(idInput);
            form.appendChild(delInput);
            document.body.appendChild(form);
            form.submit();
          }
        });
      });
    });
  </script>
</body>

</html>