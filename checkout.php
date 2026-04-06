<?php
require_once 'includes/config.php';
requireLogin('checkout.php');

$user = getUser();
$user_id = $user['id'];

// Initialize variables to prevent undefined warnings
$error = '';
$requires_rx = false;
$cart_items = [];

// 1. Fetch real cart items
$stmt = $pdo->prepare("
    SELECT c.*, p.price as prod_price, p.prescription_required 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if (empty($cart_items)) {
    header("Location: cart.php");
    exit;
}

$price_total = 0;
$requires_rx = false;
foreach ($cart_items as $item) {
    $price_total += $item['prod_price'] * $item['quantity'];
    if ($item['prescription_required']) $requires_rx = true;
}

$delivery = ($price_total > 499) ? 0 : 50;
$final_total = $price_total + $delivery;

// 2. Handle Order Placement
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    try {
        $pdo->beginTransaction();
        
        // Handle Prescription Upload if required
        $rx_path = '';
        if ($requires_rx) {
            if (isset($_FILES['prescription']) && $_FILES['prescription']['error'] == 0) {
                $target_dir = "assets/uploads/prescriptions/";
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
                
                $file_ext = pathinfo($_FILES["prescription"]["name"], PATHINFO_EXTENSION);
                $file_name = "rx_" . time() . "_" . uniqid() . "." . $file_ext;
                $rx_path = $target_dir . $file_name;
                move_uploaded_file($_FILES["prescription"]["tmp_name"], $rx_path);
            } else {
                throw new Exception("Prescription is required for this order.");
            }
        }

        // Create Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $final_total, 'Pending']);
        $order_id = $pdo->lastInsertId();

        // Create Order Items
        foreach ($cart_items as $item) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['prod_price']]);
        }

        // Create Prescription Record
        if ($requires_rx) {
            $stmt = $pdo->prepare("INSERT INTO prescriptions (user_id, order_id, image_path, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $order_id, $rx_path, 'Pending']);
        }

        // Clear Cart
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);

        $pdo->commit();
        header("Location: orders.php?msg=success");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}

include 'includes/head.php';
include 'includes/navbar.php';
?>

<div class="container mb-5 mt-4">
  <div class="row align-items-center mb-4">
    <div class="col-md-6">
      <h3 class="section-title m-0">Secure <span>Checkout</span></h3>
    </div>
    <div class="col-md-6 text-md-end mt-2 mt-md-0 d-flex justify-content-md-end gap-3 align-items-center">
      <span class="text-muted fw-700" style="font-size:.85rem;"><i class="fas fa-lock text-success mb-1"></i> 256-bit SSL</span>
    </div>
  </div>

  <div class="row gy-4">
    <div class="col-lg-8">
      <form method="POST" enctype="multipart/form-data" id="checkoutForm">
        <?php if($error): ?>
          <div class="alert alert-danger mb-4 shadow-sm fw-700">
            <i class="fas fa-exclamation-circle me-2"></i> <?= $error ?>
          </div>
        <?php endif; ?>
      
      <!-- PRESCRIPTION UPLOAD -->
      <?php if($requires_rx): ?>
      <div class="checkout-section shadow-sm">
        <h5 class="fw-800 d-flex align-items-center gap-2"><div class="admin-avatar bg-warning text-dark me-2">1</div> Upload Prescription</h5>
        <div class="pharma-alert pharma-alert-warning mb-4">
          <i class="fas fa-exclamation-triangle fs-4"></i>
          <div><strong class="text-dark d-block">Mandatory Requirement</strong> Please upload a valid prescription for processing Rx medicines.</div>
        </div>
        
        <div class="upload-box" id="rxUploadBox" onclick="document.getElementById('rxFile').click()">
          <i class="fas fa-cloud-upload-alt fs-1 text-primary-c d-block mb-3"></i>
          <p class="fw-700 m-0 fs-5 text-dark" id="rxFileName">Click here to upload</p>
          <small class="text-muted fw-600">JPG, PNG, PDF up to 2MB</small>
        </div>
        <input type="file" name="prescription" id="rxFile" class="d-none" accept=".jpg,.jpeg,.png,.pdf" required>
        <div class="text-danger mt-2 fw-700 d-none" id="rxFileError" style="font-size:.85rem;"></div>
      </div>
      <?php endif; ?>

      <!-- DELIVERY ADDRESS -->
      <div class="checkout-section shadow-sm" id="addressSection">
        <h5 class="fw-800 d-flex align-items-center gap-2"><div class="admin-avatar bg-primary text-white me-2">2</div> Delivery Address</h5>
        
        <div class="row gy-3">
            <div class="col-md-6">
              <label class="form-label">Receiver Name</label>
              <input type="text" id="chkName" class="form-control" placeholder="Full Name" required value="John Doe">
              <div class="invalid-feedback">Name is required.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Phone Number</label>
              <input type="text" id="chkPhone" class="form-control" placeholder="10-digit number" required pattern="[0-9]{10}" value="9876543210">
              <div class="invalid-feedback">Must be exactly 10 digits.</div>
            </div>
            <div class="col-12">
              <label class="form-label">Full Address</label>
              <textarea id="chkAddress" class="form-control" rows="3" required placeholder="Flat, Street, Area...">Flat 401, Galaxy Apartments, MG Road, Andheri West, Mumbai 400053</textarea>
              <div class="invalid-feedback">Address cannot be empty.</div>
            </div>
          </div>
        </form>
      </div>

    </div>

    <!-- PAYMENT / ORDER SUMMARY -->
    <div class="col-lg-4">
      <div class="order-summary-card shadow-sm sticky-top" style="top:90px;">
        <h6 class="text-uppercase" style="letter-spacing:1px;">Order Summary</h6>
        
        <div class="summary-row mt-3">
          <span class="text-secondary fw-600"><?= count($cart_items) ?> Items in Cart</span>
          <a href="cart.php" class="text-primary-c fw-700 text-decoration-none fs-sm">View</a>
        </div>
        
        <hr class="filter-divider">
        
        <div class="summary-row total border-0 mt-0 pt-0 mb-3">
          <span>Amount to Pay</span>
          <span class="text-primary-c fs-4">₹<?= number_format($final_total, 2) ?></span>
        </div>
        
        <button type="submit" name="place_order" id="placeOrderBtn" class="btn-checkout text-center w-100 py-3 d-block text-decoration-none shadow-lg">
          <i class="fas fa-lock me-2"></i> Place Order Securely
        </button>
      </form>

        <p class="text-center text-muted fw-600 mt-3" style="font-size:.7rem;">By placing the order, you agree to our Terms & Conditions and Privacy Policy.</p>
      </div>
    </div>

  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
