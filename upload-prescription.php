<?php
$page_title = 'Upload Prescription — PharmaPlus';
// The config and session start are in head.php, so require head.php first or config.php explicitly
require_once 'includes/config.php';

// Force user to login if not already
requireLogin('upload-prescription.php');

include 'includes/head.php';
include 'includes/navbar.php';
$user = getUser();
?>

<div class="container my-5 pb-5">
  <div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
      
      <div class="d-flex align-items-center mb-4 pb-2 border-bottom">
        <div style="width:50px;height:50px;background:var(--primary-light);color:var(--primary-dark);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;margin-right:15px;">
          <i class="fas fa-file-medical"></i>
        </div>
        <div>
          <h3 class="m-0 fw-800 text-dark">Upload Prescription</h3>
          <p class="text-muted m-0">Please upload a clear image of your prescription to proceed.</p>
        </div>
      </div>

      <div class="row">
        <!-- Guidelines -->
        <div class="col-md-5 order-md-2 mb-4 mb-md-0">
          <div class="card border-0 shadow-sm rounded-custom bg-white">
            <div class="card-body p-4">
              <h5 class="fw-700 mb-3"><i class="fas fa-info-circle text-primary me-2"></i>Valid Prescription Guide</h5>
              <div class="d-flex align-items-start gap-3 mb-3">
                <i class="fas fa-check-circle text-success mt-1"></i>
                <p class="m-0 text-muted" style="font-size:.85rem;">Must contain Doctor's Name, Clinic Details & Signature</p>
              </div>
              <div class="d-flex align-items-start gap-3 mb-3">
                <i class="fas fa-check-circle text-success mt-1"></i>
                <p class="m-0 text-muted" style="font-size:.85rem;">Must contain Patient's Name and Date</p>
              </div>
              <div class="d-flex align-items-start gap-3 mb-3">
                <i class="fas fa-times-circle text-danger mt-1"></i>
                <p class="m-0 text-muted" style="font-size:.85rem;">Do not crop out any part of the image</p>
              </div>
              <div class="d-flex align-items-start gap-3">
                <i class="fas fa-times-circle text-danger mt-1"></i>
                <p class="m-0 text-muted" style="font-size:.85rem;">Avoid blurred or illegible images</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Upload Form -->
        <div class="col-md-7 border-md-1">
          <div class="card border-0 shadow-sm rounded-custom">
            <div class="card-body p-4 p-md-5">
              
              <form id="rxUploadForm" action="#" method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                  <label class="form-label fw-700">Patient Details</label>
                  <input type="text" class="form-control bg-light" value="<?= e($user['name']) ?>" readonly>
                  <div class="form-text mt-2"><i class="fas fa-lock me-1"></i>Secure ordering for logged in user.</div>
                </div>

                <div class="upload-area border-2 border-dashed rounded text-center p-5 mb-4 position-relative" style="background:#f8faff; border-color:#d0e2ff!important; transition:all .3s ease;" id="dropZone">
                  <input type="file" id="rxFile" name="rx_file" class="position-absolute w-100 h-100 top-0 start-0 opacity-0" style="cursor:pointer;" accept="image/jpeg, image/png, application/pdf" required>
                  <i class="fas fa-cloud-upload-alt text-primary mb-3" style="font-size:3rem;"></i>
                  <h5 class="fw-700 text-dark mb-1">Click or drag file to upload</h5>
                  <p class="text-muted m-0" style="font-size:.85rem;">Supported formats: JPEG, PNG, PDF (Max 5MB)</p>
                  
                  <!-- Preview -->
                  <div id="filePreview" class="mt-3 d-none p-2 bg-white rounded shadow-sm d-flex align-items-center justify-content-between position-relative z-1">
                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                      <i class="fas fa-file-image text-primary fs-4"></i>
                      <span id="fileName" class="fw-600 text-dark text-truncate" style="font-size:.85rem;max-width:200px;"></span>
                    </div>
                    <button type="button" class="btn btn-sm btn-light text-danger" id="removeFileObj" style="z-index:10;"><i class="fas fa-times"></i></button>
                  </div>
                </div>

                <div class="mb-4">
                  <label class="form-label fw-700">Any special instructions? <span class="text-muted fw-normal">(Optional)</span></label>
                  <textarea class="form-control" rows="3" placeholder="E.g., Please provide substitutes if original is unavailable..."></textarea>
                </div>

                <button type="button" class="btn btn-primary-custom w-100 py-3 d-flex justify-content-center align-items-center gap-2" id="submitRxBtn">
                  <span>Continue to Order</span> <i class="fas fa-arrow-right"></i>
                </button>

              </form>

            </div>
          </div>
        </div>
        
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const fileInput = document.getElementById('rxFile');
  const dropZone = document.getElementById('dropZone');
  const filePreview = document.getElementById('filePreview');
  const fileName = document.getElementById('fileName');
  const removeBtn = document.getElementById('removeFileObj');
  const submitBtn = document.getElementById('submitRxBtn');

  // Highlight dropzone
  ['dragenter', 'dragover'].forEach(eventName => {
    dropZone.addEventListener(eventName, (e) => {
      e.preventDefault();
      dropZone.style.background = '#e1ecfc';
      dropZone.style.borderColor = 'var(--primary)';
    });
  });

  ['dragleave', 'drop'].forEach(eventName => {
    dropZone.addEventListener(eventName, (e) => {
      e.preventDefault();
      dropZone.style.background = '#f8faff';
      dropZone.style.borderColor = '#d0e2ff';
    });
  });

  // Handle file select
  fileInput.addEventListener('change', function() {
    if (this.files && this.files[0]) {
      const file = this.files[0];
      if(file.size > 5 * 1024 * 1024) {
         Swal.fire('File too large', 'Max upload size is 5MB', 'warning');
         this.value = '';
         return;
      }
      fileName.textContent = file.name;
      filePreview.classList.remove('d-none');
    }
  });

  // Remove file
  removeBtn.addEventListener('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    fileInput.value = '';
    filePreview.classList.add('d-none');
    fileName.textContent = '';
  });

  // Submit Handler
  submitBtn.addEventListener('click', function() {
    if (!fileInput.files || fileInput.files.length === 0) {
      Swal.fire({
        icon: 'warning',
        title: 'Missing Prescription',
        text: 'Please upload a valid prescription file to continue.',
        confirmButtonColor: 'var(--primary)'
      });
      return;
    }

    // Simulate upload and redirect
    const oldHtml = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Uploading...';
    submitBtn.disabled = true;

    setTimeout(() => {
      Swal.fire({
        icon: 'success',
        title: 'Prescription Uploaded',
        text: 'Your prescription is under review by our pharmacists. Proceeding to checkout.',
        timer: 3000,
        showConfirmButton: false
      }).then(() => {
        window.location.href = 'checkout.php?rx_attached=1';
      });
    }, 1500);
  });

});
</script>
</body>
</html>
