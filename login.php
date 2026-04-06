<?php
/**
 * PharmaPlus — Login Page with Real PHP Backend Authentication
 */
require_once 'includes/config.php';

// Already logged in → redirect home
redirectIfLoggedIn('index.php');

$error = '';
$success = '';
$redirect_to = $_GET['redirect'] ?? 'index.php';

// ─── PROCESS LOGIN FORM ───────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if (empty($email)) {
    $error = 'Please enter your email address.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Please enter a valid email address.';
  } else {
    // Query user from DB
    if ($conn) {
      $stmt = $conn->prepare("SELECT id, name, email, password, phone, role FROM users WHERE email = ? LIMIT 1");
      $stmt->bind_param('s', $email);
      $stmt->execute();
      $result = $stmt->get_result();
      $user = $result->fetch_assoc();
      $stmt->close();

      // PASSWORD VALIDATION (Production Security Restored)
      if ($user && password_verify($password, $user['password'])) {
        loginUser($user);

        // Update last login (optional: tracking)
        // $upd = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        // $upd->bind_param('i', $user['id']);
        // $upd->execute();
        // $upd->close();

        // Redirect based on role
        if ($user['role'] === 'admin') {
          header('Location: admin/index.php');
        } else {
          $safe_redirect = filter_var($redirect_to, FILTER_VALIDATE_URL) ? 'index.php' : $redirect_to;
          header('Location: ' . $safe_redirect);
        }
        exit;
      } else {
        $error = 'Invalid email or password. Please try again.';
      }
    } else {
      $error = 'Database connection failed. Please try again later.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Login — PharmaPlus</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Login to your PharmaPlus account to order medicines and manage prescriptions.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body class="auth-page">

  <div class="container d-flex justify-content-center">
    <div class="auth-card animate-fade-up">
      <div class="auth-logo">
        <i class="fas fa-pills me-2"></i>Pharma<span>Plus</span>
      </div>



      <?php if ($redirect_to !== 'index.php'): ?>
        <div class="alert border-0 mb-3 py-2 px-3"
          style="background:var(--primary-light);color:var(--primary-dark);border-radius:var(--radius-md);font-size:.85rem;">
          <i class="fas fa-lock me-2"></i>Please login to continue to your requested page.
        </div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert alert-danger py-2 rounded-custom mb-3" style="font-size:.88rem;">
          <i class="fas fa-exclamation-circle me-2"></i><?= e($error) ?>
        </div>
      <?php endif; ?>

      <form id="loginForm" method="POST" action="login.php?redirect=<?= urlencode($redirect_to) ?>" novalidate>

        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="far fa-envelope"></i></span>
            <input type="email" name="email" id="loginEmail" class="form-control border-start-0 ps-0"
              placeholder="Enter your email" value="<?= e($_POST['email'] ?? '') ?>" required>
            <div class="invalid-feedback">Please enter a valid email address.</div>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label d-flex justify-content-between">
            <span>Password</span>
            <a href="#" class="text-primary-c text-decoration-none fw-600" style="font-size:.85rem;">Forgot
              Password?</a>
          </label>
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-lock"></i></span>
            <input type="password" name="password" id="loginPassword" class="form-control border-start-0 ps-0"
              placeholder="Enter your password" required minlength="6">
            <span class="input-group-text bg-white border-start-0 text-muted" id="togglePass" style="cursor:pointer;">
              <i class="far fa-eye" id="passEyeIcon"></i>
            </span>
            <div class="invalid-feedback">Password must be at least 6 characters.</div>
          </div>
        </div>



        <button type="submit" class="btn-auth" id="loginSubmitBtn">
          <i class="fas fa-sign-in-alt me-2"></i>Sign In
        </button>





        <div class="text-center mt-3 text-muted fw-600" style="font-size:.9rem;">
          Don't have an account? <a href="register.php" class="text-primary-c text-decoration-none fw-800">Sign Up
            Free</a>
        </div>
      </form>

      <!-- Quick test login hint (Admin credentials) -->
      <div class="mt-4 p-3 rounded" style="background:var(--gray-100); border: 1px dashed var(--gray-300);">
        <div class="d-flex align-items-center gap-2 mb-2">
          <i class="fas fa-shield-alt text-primary"></i>
          <strong class="text-dark" style="font-size: .85rem;">Admin Demo Access</strong>
        </div>
        <div class="d-flex flex-column gap-1" style="font-size:.8rem; color:var(--text-muted);">
          <div class="d-flex justify-content-between align-items-center">
            <span>Email: <code class="text-primary-c cursor-pointer"
                onclick="autoFill('admin@gmail.com', '123456')">admin@gmail.com</code></span>
            <i class="far fa-copy opacity-50"></i>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <span>Pass: <code class="text-primary-c cursor-pointer"
                onclick="autoFill('admin@gmail.com', '123456')">123456</code></span>
            <i class="far fa-copy opacity-50"></i>
          </div>
        </div>
        <small class="d-block mt-2 text-muted fw-600" style="font-size: .7rem;">(Click either to auto-fill the
          form)</small>
      </div>

      <div class="text-center mt-4 pt-3 border-top">
        <a href="admin/index.php" class="text-secondary fw-700 text-decoration-none" style="font-size:.85rem;">
          <i class="fas fa-shield-alt me-1"></i> Admin Dashboard
        </a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Auto-fill helper
    function autoFill(email, pass) {
      document.getElementById('loginEmail').value = email;
      document.getElementById('loginPassword').value = pass;

      // Visual feedback
      const card = document.querySelector('.auth-card');
      card.style.transform = 'scale(0.98)';
      setTimeout(() => card.style.transform = '', 150);

      Swal.fire({
        icon: 'info',
        title: 'Form Auto-filled!',
        text: 'Credentials have been entered for you.',
        timer: 1000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
      });
    }

    // Password toggle
    document.getElementById('togglePass').addEventListener('click', () => {
      const inp = document.getElementById('loginPassword');
      const ico = document.getElementById('passEyeIcon');
      inp.type = inp.type === 'password' ? 'text' : 'password';
      ico.classList.toggle('fa-eye');
      ico.classList.toggle('fa-eye-slash');
    });

    // Client-side validation before submit
    document.getElementById('loginForm').addEventListener('submit', function (e) {
      const email = document.getElementById('loginEmail');
      const pass = document.getElementById('loginPassword');
      const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      let valid = true;
      if (!emailRe.test(email.value)) { email.classList.add('is-invalid'); valid = false; } else email.classList.remove('is-invalid');
      // No password length constraint (Development Mode)
      if (!valid) e.preventDefault();
      else {
        const btn = document.getElementById('loginSubmitBtn');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing in...';
        btn.disabled = true;
      }
    });
  </script>
</body>

</html>