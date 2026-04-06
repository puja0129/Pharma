<?php
/**
 * PharmaPlus — Register Page with Real PHP Backend
 */
require_once 'includes/config.php';

// Already logged in → redirect home
redirectIfLoggedIn('index.php');

$error = '';
$success = '';

// ─── PROCESS REGISTER FORM ────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm = $_POST['confirm'] ?? '';
  $phone = trim($_POST['phone'] ?? '');

  // Validate
  if (empty($name) || strlen($name) < 2) {
    $error = 'Please enter your full name (minimum 2 characters).';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Please enter a valid email address.';
  } elseif (empty($password)) {
    $error = 'Please enter a password.';
  } elseif ($phone && !preg_match('/^[0-9]{10}$/', $phone)) {
    $error = 'Phone number must be 10 digits.';
  } else {
    if ($conn) {
      // Check if email already exists
      $chk = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
      $chk->bind_param('s', $email);
      $chk->execute();
      $chk->store_result();

      if ($chk->num_rows > 0) {
        $error = 'This email is already registered. <a href="login.php" class="fw-700">Login instead</a>';
      } else {
        // Hash password and insert
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $ins = $conn->prepare("INSERT INTO users (name, email, password, phone, created_at) VALUES (?, ?, ?, ?, NOW())");
        $ins->bind_param('ssss', $name, $email, $hashed, $phone);

        if ($ins->execute()) {
          $new_user_id = $conn->insert_id;
          $ins->close();
          // Auto-login after registration
          loginUser([
            'id' => $new_user_id,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'role' => 'user'
          ]);
          $success = 'Account created successfully! Redirecting...';
          // Redirect after 1 second (handled by JS)
        } else {
          $error = 'Registration failed. Please try again.';
        }
      }
      $chk->close();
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

  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Create your PharmaPlus account to order medicines, manage prescriptions and get health tips.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body class="auth-page">

  <div class="container d-flex justify-content-center py-5" style="min-height:100vh;">
    <div class="auth-card animate-fade-up" style="max-width:480px;width:100%;">
      <div class="auth-logo">
        <i class="fas fa-pills me-2"></i>Pharma<span>Plus</span>
      </div>



      <?php if ($error): ?>
        <div class="alert alert-danger py-2 rounded-custom mb-3" style="font-size:.88rem;">
          <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
        </div>
      <?php endif; ?>

      <form id="registerForm" method="POST" action="register.php" novalidate>

        <!-- Name -->
        <div class="mb-3">
          <label class="form-label">Full Name <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="far fa-user"></i></span>
            <input type="text" name="name" id="regName" class="form-control border-start-0 ps-0"
              placeholder="e.g. Rahul Sharma" value="<?= e($_POST['name'] ?? '') ?>" required minlength="2">
            <div class="invalid-feedback">Full name is required (min 2 chars).</div>
          </div>
        </div>

        <!-- Email -->
        <div class="mb-3">
          <label class="form-label">Email Address <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="far fa-envelope"></i></span>
            <input type="email" name="email" id="regEmail" class="form-control border-start-0 ps-0"
              placeholder="name@example.com" value="<?= e($_POST['email'] ?? '') ?>" required>
            <div class="invalid-feedback">A valid email address is required.</div>
          </div>
        </div>

        <!-- Phone -->
        <div class="mb-3">
          <label class="form-label">Mobile Number <small class="text-muted">(Optional)</small></label>
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-phone"></i></span>
            <input type="tel" name="phone" id="regPhone" class="form-control border-start-0 ps-0"
              placeholder="10-digit mobile number" value="<?= e($_POST['phone'] ?? '') ?>" maxlength="10"
              pattern="[0-9]{10}">
            <div class="invalid-feedback">Phone must be 10 digits.</div>
          </div>
        </div>

        <!-- Password -->
        <div class="mb-3">
          <label class="form-label">Password <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-lock"></i></span>
            <input type="password" name="password" id="regPassword" class="form-control border-start-0 ps-0"
              placeholder="At least 6 characters" required minlength="6">
            <span class="input-group-text bg-white border-start-0 text-muted" id="togglePass" style="cursor:pointer;">
              <i class="far fa-eye" id="passEyeIcon"></i>
            </span>
            <div class="invalid-feedback">Password must be at least 6 characters.</div>
          </div>
          <!-- Password strength bar -->
          <div class="mt-1" id="strengthBar"
            style="height:3px;border-radius:99px;background:var(--gray-200);transition:all .3s;">
            <div id="strengthFill" style="height:100%;border-radius:99px;width:0;transition:all .3s;"></div>
          </div>
          <div id="strengthLabel" class="mt-1" style="font-size:.72rem;"></div>
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
          <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-lock"></i></span>
            <input type="password" name="confirm" id="regConfirm" class="form-control border-start-0 ps-0"
              placeholder="Re-enter password" required>
            <div class="invalid-feedback" id="confirmFeedback">Passwords do not match.</div>
          </div>
        </div>



        <button type="submit" class="btn-auth" id="regSubmitBtn">
          <i class="fas fa-user-plus me-2"></i>Create Account
        </button>

        <div class="text-center mt-4 text-muted fw-600" style="font-size:.9rem;">
          Already have an account? <a href="login.php" class="text-primary-c text-decoration-none fw-800">Sign In</a>
        </div>
      </form>
    </div>
  </div>

  <?php if ($success): ?>
    <script>
      // Auto-redirect after successful registration
      document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
          icon: 'success',
          title: 'Account Created!',
          text: 'Welcome to PharmaPlus! Redirecting to homepage...',
          timer: 2000,
          showConfirmButton: false,
          confirmButtonColor: 'var(--primary)'
        }).then(() => { window.location.href = 'index.php'; });
      });
    </script>
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Password visibility toggle
    document.getElementById('togglePass').addEventListener('click', () => {
      const inp = document.getElementById('regPassword');
      const ico = document.getElementById('passEyeIcon');
      inp.type = inp.type === 'password' ? 'text' : 'password';
      ico.classList.toggle('fa-eye');
      ico.classList.toggle('fa-eye-slash');
    });

    // Password strength indicator
    document.getElementById('regPassword').addEventListener('input', function () {
      const v = this.value;
      const fill = document.getElementById('strengthFill');
      const label = document.getElementById('strengthLabel');
      let score = 0;
      if (v.length >= 6) score++;
      if (v.length >= 10) score++;
      if (/[A-Z]/.test(v)) score++;
      if (/[0-9]/.test(v)) score++;
      if (/[^A-Za-z0-9]/.test(v)) score++;
      const w = [0, 20, 40, 60, 80, 100][score];
      const colors = ['', '#e74c3c', '#e67e22', '#f39c12', '#27ae60', '#0d9b6b'];
      const labels = ['', 'Very Weak', 'Weak', 'Fair', 'Strong', 'Very Strong'];
      fill.style.width = w + '%';
      fill.style.background = colors[score];
      label.textContent = score > 0 ? labels[score] : '';
      label.style.color = colors[score];
    });

    // Password match check
    document.getElementById('regConfirm').addEventListener('input', function () {
      const pass = document.getElementById('regPassword').value;
      this.classList.toggle('is-invalid', this.value !== pass);
      this.classList.toggle('is-valid', this.value === pass && this.value !== '');
    });

    // Client-side submit validation
    document.getElementById('registerForm').addEventListener('submit', function (e) {
      const name = document.getElementById('regName');
      const email = document.getElementById('regEmail');
      const phone = document.getElementById('regPhone');
      const pass = document.getElementById('regPassword');
      const confirm = document.getElementById('regConfirm');
      const terms = document.getElementById('termsCheck');
      const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      let valid = true;

      name.classList.toggle('is-invalid', name.value.trim().length < 2);
      if (name.value.trim().length < 2) valid = false;

      email.classList.toggle('is-invalid', !emailRe.test(email.value));
      if (!emailRe.test(email.value)) valid = false;

      if (phone.value && !/^[0-9]{10}$/.test(phone.value)) {
        phone.classList.add('is-invalid'); valid = false;
      } else { phone.classList.remove('is-invalid'); }

      pass.classList.toggle('is-invalid', pass.value.length < 6);
      if (pass.value.length < 6) valid = false;

      if (confirm.value !== pass.value) {
        confirm.classList.add('is-invalid'); valid = false;
      }

      if (!terms.checked) {
        terms.classList.add('is-invalid'); valid = false;
      }

      if (!valid) {
        e.preventDefault();
        return;
      }

      const btn = document.getElementById('regSubmitBtn');
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Creating Account...';
      btn.disabled = true;
    });
  </script>
</body>

</html>