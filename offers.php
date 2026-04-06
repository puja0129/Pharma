<?php
$page_title = 'Offers & Coupons — PharmaPlus';
// Allow guests to view offers
include 'includes/head.php';
include 'includes/navbar.php';

$offers = [
  [
    'id' => 1,
    'title' => 'Flat 20% OFF + 10% Cashback',
    'desc' => 'Use code WELCOME30 on your first medicine order. No minimum order value.',
    'code' => 'WELCOME30',
    'bg' => 'linear-gradient(135deg, #1abc9c 0%, #16a085 100%)',
    'icon' => 'fa-gift',
    'valid' => 'Valid till 31st May'
  ],
  [
    'id' => 2,
    'title' => 'Up to 60% OFF on Lab Tests',
    'desc' => 'Book any comprehensive health checkup and get up to 60% off. Home sample collection included.',
    'code' => 'HEALTH60',
    'bg' => 'linear-gradient(135deg, #3498db 0%, #2980b9 100%)',
    'icon' => 'fa-vials',
    'valid' => 'Valid till 15th June'
  ],
  [
    'id' => 3,
    'title' => 'Flat ₹150 Wallet Cashback',
    'desc' => 'Pay via PhonePe/Paytm wallet on orders above ₹999 and get assured ₹150 cashback.',
    'code' => 'WALLET150',
    'bg' => 'linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%)',
    'icon' => 'fa-wallet',
    'valid' => 'Valid till 30th April'
  ],
  [
    'id' => 4,
    'title' => '15% OFF on Ayurvedic Products',
    'desc' => 'Additional 15% discount on all Patanjali, Dabur, and Himalaya herbal products.',
    'code' => 'HERBAL15',
    'bg' => 'linear-gradient(135deg, #27ae60 0%, #2ecc71 100%)',
    'icon' => 'fa-leaf',
    'valid' => 'No Expiry'
  ],
  [
    'id' => 5,
    'title' => 'Buy 1 Get 1 on Vitamins',
    'desc' => 'Buy 1 month supply of Multivitamins and get the 2nd completely free. Automatically applied.',
    'code' => 'BOGO24',
    'bg' => 'linear-gradient(135deg, #e67e22 0%, #d35400 100%)',
    'icon' => 'fa-pills',
    'valid' => 'Valid till Stocks Last'
  ],
  [
    'id' => 6,
    'title' => 'Free Doctor Consultation',
    'desc' => 'Get a free online doctor consultation with orders exceeding ₹1499.',
    'code' => 'DOCFREE',
    'bg' => 'linear-gradient(135deg, #e91e63 0%, #c2185b 100%)',
    'icon' => 'fa-user-md',
    'valid' => 'Valid till 10th May'
  ]
];
?>

<div class="bg-light py-4 border-bottom">
  <div class="container d-flex align-items-center gap-3">
    <div
      style="width:60px;height:60px;background:var(--white);color:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;box-shadow:0 4px 15px rgba(0,0,0,0.05);">
      <i class="fas fa-tags"></i>
    </div>
    <div>
      <h3 class="m-0 fw-800 text-dark">PharmaPlus Offers & Coupons</h3>
      <p class="text-muted m-0">Discover the best discounts on medicines, lab tests, and wellness.</p>
    </div>
  </div>
</div>

<div class="container my-5 pb-5">

  <!-- Category Tabs -->
  <ul class="nav nav-pills mb-4 gap-2 border-bottom pb-3" id="offerTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active rounded-pill fw-600 px-4" id="all-tab" data-bs-toggle="pill" data-bs-target="#all"
        type="button" role="tab">All Offers</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link rounded-pill fw-600 px-4" id="med-tab" data-bs-toggle="pill" data-bs-target="#med"
        type="button" role="tab" style="color:var(--text-color);background:var(--gray-100);">Medicines</button>
    </li>

    <li class="nav-item" role="presentation">
      <button class="nav-link rounded-pill fw-600 px-4" id="payment-tab" data-bs-toggle="pill" data-bs-target="#payment"
        type="button" role="tab" style="color:var(--text-color);background:var(--gray-100);">Payment Offers</button>
    </li>
  </ul>

  <!-- Offers Grid -->
  <div class="tab-content" id="offerTabsContent">
    <div class="tab-pane fade show active" id="all" role="tabpanel">
      <div class="row gy-4">

        <?php foreach ($offers as $offer): ?>
          <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-custom overflow-hidden offer-card-hover">
              <!-- Header -->
              <div class="p-4 text-white position-relative" style="background: <?= $offer['bg'] ?>;">
                <i class="fas <?= $offer['icon'] ?> position-absolute text-white"
                  style="font-size:6rem; right:-10px; top:-10px; opacity:0.1; transform:rotate(-15deg);"></i>
                <div class="d-flex align-items-center gap-2 mb-2">
                  <span class="badge bg-white text-dark fw-700 py-1 px-2 rounded-pill shadow-sm"
                    style="font-size:.7rem;"><i class="fas fa-check-circle text-success me-1"></i> VERIFIED</span>
                </div>
                <h4 class="fw-800 mb-1 text-white" style="line-height:1.3; font-size:1.35rem;">
                  <?= htmlspecialchars($offer['title']) ?></h4>
              </div>
              <!-- Body -->
              <div class="card-body p-4 d-flex flex-column">
                <p class="text-muted fw-500 mb-4" style="font-size:.9rem; line-height:1.5;">
                  <?= htmlspecialchars($offer['desc']) ?>
                </p>

                <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                  <div>
                    <small class="text-muted d-block fw-600 mb-1" style="font-size:.7rem;text-transform:uppercase;">Coupon
                      Code</small>
                    <div class="d-inline-flex border border-dashed rounded px-3 py-1 position-relative"
                      style="border-color:var(--primary)!important; background:var(--primary-light);">
                      <span class="fw-800 text-primary-dark ls-1"
                        id="code-<?= $offer['id'] ?>"><?= $offer['code'] ?></span>
                    </div>
                  </div>
                  <button class="btn btn-outline-custom btn-sm copy-btn" data-code="<?= $offer['code'] ?>">
                    Copy Code
                  </button>
                </div>
              </div>
              <!-- Footer -->
              <div class="bg-light px-4 py-2 d-flex justify-content-between align-items-center border-top">
                <span class="text-muted fw-600" style="font-size:.75rem;"><i class="far fa-clock me-1"></i>
                  <?= $offer['valid'] ?></span>
                <a href="#" class="text-decoration-none fw-600" style="font-size:.75rem;">T&C Apply</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>

      </div>
    </div>

    <div class="tab-pane fade" id="med" role="tabpanel">
      <div class="text-center py-5">
        <i class="fas fa-pills text-muted opacity-25 mb-3" style="font-size:4rem;"></i>
        <h4 class="fw-700 text-muted">More Medicine Offers Coming Soon</h4>
      </div>
    </div>
    <div class="tab-pane fade" id="lab" role="tabpanel">
      <div class="text-center py-5">
        <i class="fas fa-flask text-muted opacity-25 mb-3" style="font-size:4rem;"></i>
        <h4 class="fw-700 text-muted">More Lab Offers Coming Soon</h4>
      </div>
    </div>
    <div class="tab-pane fade" id="payment" role="tabpanel">
      <div class="text-center py-5">
        <i class="fas fa-wallet text-muted opacity-25 mb-3" style="font-size:4rem;"></i>
        <h4 class="fw-700 text-muted">More Payment Offers Coming Soon</h4>
      </div>
    </div>

  </div>
</div>

<style>
  .offer-card-hover {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .offer-card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
  }

  .ls-1 {
    letter-spacing: 1px;
  }

  .nav-pills .nav-link {
    color: var(--text-muted);
    transition: all .2s;
  }

  .nav-pills .nav-link.active {
    background: var(--primary) !important;
    color: white !important;
  }
</style>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const code = this.getAttribute('data-code');
      navigator.clipboard.writeText(code).then(() => {
        const originalText = this.innerHTML;
        this.innerHTML = '<i class="fas fa-check"></i> Copied';
        this.classList.replace('btn-outline-custom', 'btn-success');
        this.style.color = '#fff';

        Swal.fire({
          toast: true, position: 'top-end', icon: 'success',
          title: `Code ${code} copied to clipboard!`,
          showConfirmButton: false, timer: 2000
        });

        setTimeout(() => {
          this.innerHTML = originalText;
          this.classList.replace('btn-success', 'btn-outline-custom');
        }, 2000);
      });
    });
  });

  // Tab styling updates
  document.querySelectorAll('.nav-pills .nav-link').forEach(tab => {
    tab.addEventListener('click', function () {
      document.querySelectorAll('.nav-pills .nav-link').forEach(t => {
        if (!t.classList.contains('active')) {
          t.style.background = 'var(--gray-100)';
        }
      });
    });
  });
</script>
</body>

</html>