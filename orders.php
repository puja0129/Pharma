<?php
require_once 'includes/config.php';
requireLogin('orders.php');

$page_title = 'My Orders — PharmaPlus';
include 'includes/data.php';
include 'includes/head.php';
include 'includes/navbar.php';
?>

<div class="pharma-breadcrumb mb-4">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">My Orders</li>
      </ol>
    </nav>
  </div>
</div>

<div class="container mb-5 pb-5">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h3 class="section-title m-0">My <span>Orders</span></h3>
    <div class="text-muted fw-700 fs-sm"><i class="fas fa-box text-primary-c me-1"></i> <?= count($orders) ?> Orders
    </div>
  </div>

  <div class="row">
    <div class="col-lg-9 col-md-11 mx-auto mx-lg-0">
      <div class="d-flex flex-column gap-4">

        <?php foreach ($orders as $order): ?>
          <div class="order-card shadow-sm position-relative">
            <?php if ($order['rx']): ?>
              <div class="position-absolute top-0 end-0 mt-3 me-3 text-warning fw-800" style="font-size:.7rem;"
                title="Prescription Order">
                <i class="fas fa-file-prescription fs-5"></i>
              </div>
            <?php endif; ?>

            <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-3 mb-3">
              <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                  <span class="fw-800 text-dark fs-5"><?= htmlspecialchars($order['id']) ?></span>
                  <span
                    class="status-badge status-<?= strtolower($order['status']) ?> ms-2"><?= htmlspecialchars($order['status']) ?></span>
                </div>
                <div class="text-muted fw-600" style="font-size:.85rem;">Placed on <?= htmlspecialchars($order['date']) ?>
                </div>
              </div>
              <div class="text-end mt-2 mt-md-0 pe-4 pe-md-0">
                <div class="text-secondary fw-700 mb-1" style="font-size:.8rem;">Total Amount</div>
                <div class="fw-800 text-primary-c fs-5">₹<?= number_format($order['amount'], 2) ?></div>
              </div>
            </div>

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
              <div class="text-muted fw-700" style="font-size:.85rem;">
                <i class="fas fa-shopping-bag me-1 text-secondary"></i> <?= $order['items'] ?> Items
              </div>

              <div class="d-flex gap-2">
                <?php if ($order['status'] == 'Delivered'): ?>
                  <a href="invoice.php?id=<?= $order['raw_id'] ?>" target="_blank" class="btn btn-outline-custom py-1 px-3"
                    style="font-size:.8rem;"><i class="fas fa-file-invoice me-1"></i> Invoice</a>
                  <button class="btn btn-outline-custom py-1 px-3" style="font-size:.8rem;">Reorder</button>
                <?php endif; ?>

              </div>
            </div>
          </div>
        <?php endforeach; ?>

      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>

</html>