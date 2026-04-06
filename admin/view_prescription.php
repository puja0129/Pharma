<?php
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: prescriptions.php");
    exit;
}

// Fetch prescription
$stmt = $pdo->prepare("SELECT p.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone 
                       FROM prescriptions p 
                       JOIN users u ON p.user_id = u.id 
                       WHERE p.id = ?");
$stmt->execute([$id]);
$rx = $stmt->fetch();

if (!$rx) {
    header("Location: prescriptions.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? '';
    if (in_array($status, ['Approved', 'Rejected'])) {
        try {
            $upd = $pdo->prepare("UPDATE prescriptions SET status = ? WHERE id = ?");
            $upd->execute([$status, $id]);
            header("Location: prescriptions.php?msg=" . strtolower($status));
            exit;
        } catch(PDOException $e) {
            $error = "Error updating status: " . $e->getMessage();
        }
    }
}

$page_title = 'Review Prescription';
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
            <div class="mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="prescriptions.php">Prescriptions</a></li>
                        <li class="breadcrumb-item active">Review RX-<?= sprintf('%04d', $id) ?></li>
                    </ol>
                </nav>
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="fw-800 text-dark">Prescription Review #<?= sprintf('%04d', $id) ?></h4>
                    <span class="badge status-badge status-<?= strtolower($rx['status']) ?> fs-6"><?= $rx['status'] ?></span>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-custom overflow-hidden mb-4">
                        <div class="card-body p-2 bg-dark d-flex align-items-center justify-content-center" style="min-height: 500px;">
                            <img src="../<?= htmlspecialchars($rx['image_path']) ?>" class="img-fluid rounded" alt="Prescription" style="max-height: 800px;">
                        </div>
                        <div class="card-footer bg-white border-0 text-center p-3">
                            <a href="../<?= htmlspecialchars($rx['image_path']) ?>" target="_blank" class="btn btn-outline-primary fw-700">
                                <i class="fas fa-search-plus me-1"></i> Open Full Image
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-custom mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-800 text-uppercase mb-3" style="letter-spacing:1px;">Customer Information</h6>
                            <div class="d-flex align-items-center mb-3">
                                <div class="admin-avatar bg-light-primary text-primary me-3"><i class="fas fa-user"></i></div>
                                <div>
                                    <div class="fw-800 text-dark"><?= htmlspecialchars($rx['customer_name']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($rx['customer_email']) ?></div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-2 text-muted">
                                <i class="fas fa-phone me-2" style="width:20px;"></i> <?= htmlspecialchars($rx['customer_phone']) ?>
                            </div>
                            <div class="d-flex align-items-center text-muted">
                                <i class="fas fa-clock me-2" style="width:20px;"></i> Uploaded: <?= date('d M Y, H:i A', strtotime($rx['uploaded_at'])) ?>
                            </div>

                            <hr class="my-4 op-1">

                            <h6 class="fw-800 text-uppercase mb-3" style="letter-spacing:1px;">Decision Panel</h6>
                            <?php if($rx['status'] == 'Pending'): ?>
                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label fw-600">Response Status</label>
                                        <select name="status" class="form-select py-2 fw-700" id="statusSelect">
                                            <option value="Approved">Approve Prescription</option>
                                            <option value="Rejected">Reject Prescription</option>
                                        </select>
                                    </div>
                                    <div class="mb-4 d-none" id="reasonBox">
                                        <label class="form-label fw-600">Reason for Rejection</label>
                                        <textarea name="reason" class="form-control" rows="3" placeholder="Explain why the RX was rejected..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary-custom w-100 py-3 fw-800 shadow-sm">Update Status</button>
                                </form>
                            <?php else: ?>
                                <div class="alert alert-light border border-dashed text-center py-4">
                                    <i class="fas fa-check-circle text-success fs-1 mb-2"></i>
                                    <p class="mb-0 fw-700">This prescription has already been <strong><?= strtolower($rx['status']) ?></strong>.</p>
                                </div>
                                <a href="prescriptions.php" class="btn btn-light w-100 fw-700">Back to List</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="alert alert-info border-0 shadow-sm rounded-custom p-4">
                        <h6 class="fw-800"><i class="fas fa-info-circle me-2"></i> Approval Guidelines</h6>
                        <ul class="small mb-0 mt-2 fw-600 op-8" style="list-style-type: none; padding-left: 0;">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Check for Doctor's Name and Seal.</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Ensure the Patient Name matches.</li>
                            <li><i class="fas fa-check text-success me-2"></i> Verify RX hasn't expired.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('statusSelect')?.addEventListener('change', function() {
    document.getElementById('reasonBox').classList.toggle('d-none', this.value !== 'Rejected');
});
</script>
</body>
</html>
