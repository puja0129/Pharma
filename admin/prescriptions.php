<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'Prescription Approvals';

// Fetch real prescriptions from DB
$status_filter = $_GET['status'] ?? 'Pending';
$stmt = $pdo->prepare("
    SELECT p.*, u.name as user 
    FROM prescriptions p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.status = ? OR ? = 'All'
    ORDER BY p.uploaded_at DESC
");
$stmt->execute([$status_filter, $status_filter]);
$db_rx = $stmt->fetchAll();

// Fetch counts
$count_pending = $pdo->query("SELECT COUNT(*) FROM prescriptions WHERE status = 'Pending'")->fetchColumn();
$count_approved = $pdo->query("SELECT COUNT(*) FROM prescriptions WHERE status = 'Approved'")->fetchColumn();
$count_rejected = $pdo->query("SELECT COUNT(*) FROM prescriptions WHERE status = 'Rejected'")->fetchColumn();

$msg = $_GET['msg'] ?? '';
$alert = '';
if($msg == 'approved') $alert = ['type' => 'success', 'text' => 'Prescription approved!'];
if($msg == 'rejected') $alert = ['type' => 'danger', 'text' => 'Prescription rejected.'];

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

      <!-- Filter Bar -->
      <div class="bg-white p-3 rounded-custom shadow-sm mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
        <h6 class="m-0 fw-800 text-uppercase" style="letter-spacing:1px;"><i class="fas fa-filter text-primary me-2"></i> Filter Requests</h6>
        
        <div class="d-flex gap-2 text-nowrap">
          <a href="prescriptions.php?status=Pending" class="btn btn-sm <?= $status_filter=='Pending'?'btn-primary':'btn-outline-secondary' ?> fw-700 px-3">Pending (<?= $count_pending ?>)</a>
          <a href="prescriptions.php?status=Approved" class="btn btn-sm <?= $status_filter=='Approved'?'btn-primary':'btn-outline-secondary' ?> fw-700 px-3">Approved (<?= $count_approved ?>)</a>
          <a href="prescriptions.php?status=Rejected" class="btn btn-sm <?= $status_filter=='Rejected'?'btn-primary':'btn-outline-secondary' ?> fw-700 px-3">Rejected (<?= $count_rejected ?>)</a>
          <a href="prescriptions.php?status=All" class="btn btn-sm <?= $status_filter=='All'?'btn-primary':'btn-outline-secondary' ?> fw-700 px-3">All</a>
        </div>
      </div>
      
      <div class="row gy-4">
        <?php foreach($db_rx as $rx): ?>
        <div class="col-xl-3 col-lg-4 col-sm-6">
          <div class="rx-card shadow-sm border-0 rounded-custom overflow-hidden bg-white h-100 d-flex flex-column">
            
            <div class="position-relative" style="height: 200px; overflow:hidden;">
              <img src="../<?= htmlspecialchars($rx['image_path']) ?>" class="w-100 h-100" style="object-fit: cover;" alt="Prescription">
              <div class="position-absolute top-0 end-0 m-2">
                <span class="status-badge shadow-sm status-<?= strtolower($rx['status']) ?>"><?= htmlspecialchars($rx['status']) ?></span>
              </div>
            </div>
            
            <div class="rx-card-body p-3 flex-grow-1">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                  <h6 class="fw-800 text-dark m-0 fs-6">RX-<?= sprintf('%04d', $rx['id']) ?></h6>
                  <span class="text-muted fw-600" style="font-size:.7rem;">Uploaded: <?= date('d M Y', strtotime($rx['uploaded_at'])) ?></span>
                </div>
              </div>
              
              <div class="d-flex align-items-center gap-2 mb-3 mt-1 text-secondary" style="font-size:.8rem;">
                 <i class="far fa-user bg-light p-1 rounded-circle"></i> 
                 <span class="fw-700"><?= htmlspecialchars($rx['user']) ?></span>
              </div>
              
              <div class="border-top pt-3 mt-auto">
                <a href="view_prescription.php?id=<?= $rx['id'] ?>" class="btn btn-primary-custom w-100 py-2 fw-700 shadow-sm border-0">Review Prescription</a>
              </div>
            </div>
            
          </div>
        </div>
        <?php endforeach; 
        if (empty($db_rx)): ?>
          <div class="col-12 text-center py-5 text-muted">
            <i class="fas fa-file-prescription fs-1 mb-3" style="color:var(--gray-300);"></i>
            <h5>No Prescriptions Found</h5>
          </div>
        <?php endif; ?>
      </div>
      
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
