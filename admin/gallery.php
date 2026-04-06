<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'Media Gallery';

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_image'])) {
    $img_name = basename($_POST['image_name']);
    $file_path = '../assets/img/' . $img_name;
    if (file_exists($file_path)) {
        unlink($file_path);
    }
    header("Location: gallery.php?msg=deleted");
    exit;
}

// Fetch all images from assets/img/
$img_dir = '../assets/img/';
$images = glob($img_dir . "*.{jpg,jpeg,png,webp,gif}", GLOB_BRACE);

$msg = $_GET['msg'] ?? '';
$alert = '';
if($msg == 'uploaded') {
    $count = (int)($_GET['count'] ?? 0);
    $alert = ['type' => 'success', 'text' => "Uploaded $count images!"];
}
if($msg == 'deleted') $alert = ['type' => 'danger', 'text' => 'Image removed from gallery.'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
  <style>
    .masonry-grid {
      column-count: 4;
      column-gap: 20px;
    }
    @media (max-width: 1200px) { .masonry-grid { column-count: 3; } }
    @media (max-width: 992px) { .masonry-grid { column-count: 2; } }
    @media (max-width: 576px) { .masonry-grid { column-count: 1; } }
    
    .gallery-item {
      break-inside: avoid;
      margin-bottom: 20px;
      transition: all 0.3s ease;
      border-radius: 16px;
      overflow: hidden;
      background: #fff;
      border: 1px solid var(--gray-200);
      position: relative;
      display: inline-block;
      width: 100%;
    }
    .gallery-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }
    .gallery-img-wrap {
      width: 100%;
      background: #f8f9fa;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0;
    }
    .gallery-img-wrap img {
      width: 100%;
      height: auto;
      display: block;
    }
    .gallery-actions {
      position: absolute;
      top: 10px;
      right: 10px;
      display: flex;
      gap: 5px;
      opacity: 0;
      transition: 0.3s ease;
      z-index: 10;
    }
    .gallery-item:hover .gallery-actions {
      opacity: 1;
    }
    .btn-circle {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      padding: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.8rem;
    }
    .gallery-info {
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(4px);
    }
  </style>
</head>
<body style="background:var(--gray-50);">

<div class="d-flex">
  <?php include 'includes/sidebar.php'; ?>

  <div class="flex-grow-1 overflow-hidden">
    <?php include 'includes/topbar.php'; ?>

    <div class="admin-content p-4 p-md-5">

      <?php if($alert): ?>
        <div class="alert alert-<?= $alert['type'] ?> alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
          <i class="fas fa-check-circle me-2"></i> <?= $alert['text'] ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
        <div>
          <h4 class="fw-800 text-dark mb-1">Media Gallery</h4>
          <p class="text-muted fw-600 mb-0">Browse and manage product images</p>
        </div>
        <a href="upload_media.php" class="btn btn-primary-custom px-4 py-2 fw-700 shadow-sm">
          <i class="fas fa-plus me-2"></i> Upload New
        </a>
      </div>

      <?php if(empty($images)): ?>
      <div class="text-center py-5 my-5 bg-white rounded-custom border shadow-sm">
          <i class="far fa-images text-muted" style="font-size:4rem;"></i>
          <h5 class="fw-800 text-dark mt-4">Gallery is Empty</h5>
          <p class="text-muted">Start by uploading some images.</p>
          <a href="upload_media.php" class="btn btn-outline-custom mt-2 px-4 fw-700">Go to Upload</a>
      </div>
      <?php else: ?>
      
      <div class="masonry-grid">
        <?php foreach($images as $img): $name = basename($img); ?>
        <div class="gallery-item shadow-sm border-0">
          <div class="gallery-actions">
            <button class="btn btn-danger btn-circle shadow-sm" onclick="confirmDelete('<?= $name ?>')" title="Delete"><i class="fas fa-trash-alt"></i></button>
          </div>
          <div class="gallery-img-wrap">
            <img src="../assets/img/<?= $name ?>" alt="<?= $name ?>" loading="lazy">
          </div>
          <div class="gallery-info p-2 border-top">
            <div class="fw-700 text-dark text-truncate" style="font-size:.72rem;"><?= $name ?></div>
            <code class="d-block text-muted" style="font-size: .6rem; letter-spacing: -0.2px;">assets/img/<?= $name ?></code>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      
      <?php endif; ?>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmDelete(name) {
    Swal.fire({
        title: 'Delete Asset?',
        html: `Are you sure you want to delete <strong>"${name}"</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'gallery.php';
            const delInput = document.createElement('input');
            delInput.type = 'hidden';
            delInput.name = 'delete_image';
            delInput.value = '1';
            form.appendChild(delInput);
            const nameInput = document.createElement('input');
            nameInput.type = 'hidden';
            nameInput.name = 'image_name';
            nameInput.value = name;
            form.appendChild(nameInput);
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
</body>
</html>
