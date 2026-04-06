<?php
require_once 'includes/config.php';
requireLogin('cart.php');

$page_title = 'Your Cart — PharmaPlus';
include 'includes/data.php';
include 'includes/head.php';
include 'includes/navbar.php';

$user = getUser();
$user_id = $user['id'];

// Fetch real items from DB
$stmt = $pdo->prepare("
    SELECT c.id as cart_id, c.quantity as qty, p.*, b.name as brand_name, cat.name as category_name
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    LEFT JOIN brands b ON p.brand_id = b.id 
    LEFT JOIN categories cat ON p.category_id = cat.id
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$db_items = $stmt->fetchAll();

$cart_items = [];
$mrp_total = 0;
$price_total = 0;
$requires_rx = false;

foreach($db_items as $item) {
    $price = (float)$item['price'];
    $mrp = $price * 1.25; // 25% higher MRP
    $qty = (int)$item['qty'];
    
    $cart_items[] = [
        'cart_id' => $item['cart_id'],
        'qty' => $qty,
        'product' => [
            'id' => $item['id'],
            'name' => $item['name'],
            'brand' => $item['brand_name'] ?? 'Generic',
            'category' => $item['category_name'] ?? 'General',
            'price' => $price,
            'mrp' => $mrp,
            'rx' => (bool)$item['prescription_required'],
            'img' => $item['image'] ?: 'assets/img/product.png'
        ]
    ];
    
    $mrp_total += $mrp * $qty;
    $price_total += $price * $qty;
    if ($item['prescription_required']) $requires_rx = true;
}

$discount_total = $mrp_total - $price_total;
$delivery = ($price_total > 499 || empty($cart_items)) ? 0 : 50;
$final_total = $price_total + $delivery;
?>

<div class="pharma-breadcrumb mb-4">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
      </ol>
    </nav>
  </div>
</div>

<div class="container mb-5 pb-5">
  <h3 class="section-title mb-4">Your <span>Cart</span> (<?= count($cart_items) ?> Items)</h3>

  <?php if (empty($cart_items)): ?>
    <div class="text-center py-5 shadow-sm bg-white rounded-custom">
      <div class="mb-4"><i class="fas fa-shopping-basket text-light" style="font-size: 6rem;"></i></div>
      <h4 class="fw-800 text-dark">Your cart is empty!</h4>
      <p class="text-muted mb-4">Looks like you haven't added anything to your cart yet.</p>
      <a href="search.php" class="btn btn-primary-custom px-5 py-3 fw-700">Explore Medicines</a>
    </div>
  <?php else: ?>

  <div class="row gy-4">
    <!-- CART ITEMS -->
    <div class="col-lg-8">
      
      <?php if($requires_rx): ?>
      <div class="pharma-alert pharma-alert-warning mb-4 shadow-sm">
        <i class="fas fa-file-prescription fs-5"></i>
        <span>Your cart contains medicines that require a prescription. You will need to upload it during checkout.</span>
      </div>
      <?php endif; ?>

      <div class="d-flex flex-column gap-3">
        <?php foreach($cart_items as $item): $p = $item['product']; ?>
        <div class="cart-item d-flex gap-3 position-relative shadow-sm" id="cartItem_<?= $item['cart_id'] ?>">
          <button class="remove-btn position-absolute top-0 end-0 mt-3 me-3" title="Remove" onclick="Cart.remove(<?= $item['cart_id'] ?>)"><i class="fas fa-trash-alt fs-5"></i></button>
          
          <img src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="item-img">
          
          <div class="d-flex flex-column justify-content-between flex-grow-1 py-1">
             <div>
               <div class="d-flex align-items-center gap-2 mb-1">
                 <span class="text-uppercase fw-800 text-muted" style="font-size:.7rem;letter-spacing:1px;"><?= htmlspecialchars($p['brand']) ?></span>
                 <?php if($p['rx']): ?>
                   <span class="rx-badge" style="font-size:.6rem;padding:.1rem .3rem;"><i class="fas fa-file-prescription"></i> Rx</span>
                 <?php endif; ?>
               </div>
               <a href="product-details.php?id=<?= $p['id'] ?>">
                 <h5 class="fw-800 text-dark m-0 fs-6"><?= htmlspecialchars($p['name']) ?></h5>
               </a>
             </div>
             
             <div class="d-flex align-items-end justify-content-between mt-3">
               <div class="qty-selector cart-qty-wrap" data-price="<?= $p['price'] ?>" data-cart-id="<?= $item['cart_id'] ?>">
                 <button class="qty-btn" onclick="updateQty(<?= $item['cart_id'] ?>, -1)">-</button>
                 <input type="number" class="cart-qty" id="qtyInput_<?= $item['cart_id'] ?>" value="<?= $item['qty'] ?>" min="1" readonly>
                 <button class="qty-btn" onclick="updateQty(<?= $item['cart_id'] ?>, 1)">+</button>
               </div>
               
               <div class="text-end">
                 <?php if(number_format($p['mrp'], 2) > $p['price']): ?>
                   <div class="text-muted text-decoration-line-through fw-600" style="font-size:.8rem;">₹<?= number_format($p['mrp'], 2) ?></div>
                 <?php endif; ?>
                 <div class="fw-800 fs-5 text-primary-c">₹<span class="item-total"><?= number_format($p['price'] * $item['qty'], 2) ?></span></div>
               </div>
             </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-4"><a href="search.php" class="btn btn-outline-custom"><i class="fas fa-arrow-left me-2"></i> Continue Shopping</a></div>
    </div>

    <!-- ORDER SUMMARY -->
    <div class="col-lg-4">
      <div class="order-summary-card shadow-sm">
        <h6 class="text-uppercase" style="letter-spacing:1px;">Bill Details</h6>
        
        <div class="summary-row mt-3">
          <span class="text-secondary fw-600">Item Total (MRP)</span>
          <span class="text-dark fw-700">₹<?= number_format($mrp_total, 2) ?></span>
        </div>
        <div class="summary-row text-success fw-700">
          <span>Total Discount</span>
          <span>-₹<?= number_format($discount_total, 2) ?></span>
        </div>
        <div class="summary-row">
          <span class="text-secondary fw-600">Delivery Charges</span>
          <?php if($delivery == 0): ?>
             <span class="text-success fw-700">FREE</span>
          <?php else: ?>
             <span class="text-dark fw-700">₹<?= number_format($delivery, 2) ?></span>
          <?php endif; ?>
        </div>
        
        <div class="summary-row total">
          <span>To Pay</span>
          <span class="text-primary-c fs-4">₹<span id="cartFinalTotal"><?= number_format($final_total, 2) ?></span></span>
        </div>
        
        <?php if($discount_total > 0): ?>
          <div class="alert alert-success mt-3 py-2 px-3 fw-700 text-center" style="font-size:.85rem; border-radius:8px;">
            <i class="fas fa-tags me-1"></i> You are saving ₹<?= number_format($discount_total, 2) ?> on this order!
          </div>
        <?php endif; ?>

        <a href="checkout.php" class="btn-checkout text-center d-block text-decoration-none">Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i></a>
        
        <div class="mt-4 text-center">
          <div class="d-flex align-items-center justify-content-center gap-2 text-secondary fw-700" style="font-size:.7rem;letter-spacing:1px;">
             <i class="fas fa-shield-alt text-success fs-5"></i> 100% Secure Payments
          </div>
          <div class="mt-2 d-flex justify-content-center gap-2 opacity-75">
            <img src="https://img.icons8.com/color/36/visa.png" alt="Visa" height="24">
            <img src="https://img.icons8.com/color/36/mastercard.png" alt="Mastercard" height="24">
            <img src="https://img.icons8.com/color/36/rupay.png" alt="RuPay" height="24">
          </div>
        </div>
      </div>
    </div>

  </div>
  <?php endif; ?>
</div>

<script>
async function updateQty(cartId, delta) {
    const input = document.getElementById('qtyInput_' + cartId);
    let newQty = parseInt(input.value) + delta;
    if (newQty < 1) return; // Cart.remove will handle 0/remove
    
    if (await Cart.update(cartId, newQty)) {
        input.value = newQty;
        window.location.reload(); // Quickest way to update bill details for now
    }
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
