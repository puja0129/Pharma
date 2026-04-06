<?php // includes/footer.php ?>
</div>
<footer class="site-footer mt-5">
  <div class="container">
    <div class="row gy-4">
      <!-- Brand -->
      <div class="col-lg-3 col-md-6">
        <div class="footer-brand mb-3">
          <span class="logo-text text-white"><i class="fas fa-pills me-1"></i>Pharma<span>Plus</span></span>
        </div>
        <p style="font-size:.85rem;color:var(--gray-400);line-height:1.7;">
          India's most trusted online pharmacy. Get 100% genuine medicines delivered to your door.
        </p>
        <div class="footer-social mt-3">
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
        <div class="mt-3">
          <img src="https://img.shields.io/badge/ISO_9001%3A2015-Certified-27ae60?style=flat-square" alt="ISO Certified"
            style="height:24px;">
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-2 col-md-6">
        <h6>Quick Links</h6>
        <ul class="footer-links">
          <li><a href="index.php"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Home</a></li>
          <li><a href="search.php"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Shop</a></li>
          <li><a href="orders.php"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> My Orders</a></li>
          <li><a href="cart.php"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Cart</a></li>
          <li><a href="login.php"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Login /
              Register</a></li>
        </ul>
      </div>

      <!-- Categories -->
      <div class="col-lg-2 col-md-6">
        <h6>Categories</h6>
        <ul class="footer-links">
          <li><a href="search.php?cat=Diabetes+Care"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i>
              Diabetes Care</a></li>
          <li><a href="search.php?cat=Skin+Care"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Skin
              Care</a></li>
          <li><a href="search.php?cat=Baby+Care"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Baby
              Care</a></li>
          <li><a href="search.php?cat=Fitness+%26+Supplements"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i>
              Fitness & Supplements</a></li>
          <li><a href="search.php?cat=Eye+Care"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Eye
              Care</a></li>
        </ul>
      </div>

      <!-- Company -->
      <div class="col-lg-2 col-md-6">
        <h6>Company</h6>
        <ul class="footer-links">
          <li><a href="#"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> About Us</a></li>
          <li><a href="#"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Careers</a></li>
          <li><a href="#"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Blog</a></li>
          <li><a href="#"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Press</a></li>
          <li><a href="#"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Contact Us</a></li>
        </ul>
      </div>

      <!-- Help & App -->
      <div class="col-lg-3 col-md-6">
        <h6>Help & Support</h6>
        <ul class="footer-links">
          <li><a href="#"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> FAQs</a></li>
          <li><a href="#"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Privacy Policy</a></li>
          <li><a href="#"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Terms of Service</a></li>
          <li><a href="#"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Return Policy</a></li>
          <li><a href="#"><i class="fas fa-chevron-right me-1" style="font-size:.7rem;"></i> Prescription Upload</a>
          </li>
        </ul>

      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
      <span>&copy; <?= date('Y') ?> PharmaPlus. All rights reserved. Licensed by Drug Controller General of
        India.</span>
      <div class="d-flex align-items-center gap-2">
        <img src="https://img.icons8.com/color/36/visa.png" alt="Visa" height="22">
        <img src="https://img.icons8.com/color/36/mastercard.png" alt="Mastercard" height="22">
        <img src="https://img.icons8.com/color/36/rupay.png" alt="RuPay" height="22">
        <img src="https://img.icons8.com/color/36/upi.png" alt="UPI" height="22">
      </div>
    </div>
  </div>
</footer>

<!-- SweetAlert 2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="assets/js/main.js"></script>
<script src="assets/js/cart.js"></script>