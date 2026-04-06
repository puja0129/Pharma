<?php // admin/includes/topbar.php ?>
<header class="admin-topbar shadow-sm">
  <div class="d-flex align-items-center gap-3">
    <button id="mobileMenuBtn" class="btn btn-light d-md-none" style="border:1.5px solid var(--gray-200);"><i class="fas fa-bars"></i></button>
    <h5 class="fw-800 m-0"><?= $page_title ?? 'Dashboard' ?></h5>
  </div>
  
  <div class="d-flex align-items-center gap-4">
    <div class="position-relative">
      <i class="far fa-bell fs-5 text-muted" style="cursor:pointer;"></i>
      <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
    </div>
    
    <?php $u = getUser(); ?>
    <div class="d-flex align-items-center gap-2" style="cursor:pointer;" onclick="window.location.href='../logout.php'">
      <div class="admin-avatar text-uppercase fw-800 text-white" style="background:var(--primary-dark);"><?= strtoupper(substr($u['name'], 0, 1)) ?></div>
      <div class="d-none d-sm-block text-start">
        <div class="fw-800 text-dark" style="font-size:.85rem;line-height:1;"><?= htmlspecialchars($u['name']) ?></div>
        <div class="text-muted fw-600 mt-1" style="font-size:.7rem;"><?= ucfirst($u['role']) ?></div>
      </div>
      <i class="fas fa-chevron-down ms-1 text-muted" style="font-size:.7rem;"></i>
    </div>
  </div>
</header>
