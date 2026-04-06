<?php
require_once '../includes/config.php';
requireAdmin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['images'])) {
        $files = $_FILES['images'];
        $uploaded = 0;
        $failed = 0;

        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] === 0) {
                $target_dir = "../assets/img/";
                $name = basename($files['name'][$i]);
                $target_file = $target_dir . $name;
                
                // Avoid overwriting by adding a timestamp if exists
                if (file_exists($target_file)) {
                    $name = time() . "_" . $name;
                    $target_file = $target_dir . $name;
                }

                if (move_uploaded_file($files['tmp_name'][$i], $target_file)) {
                    $uploaded++;
                } else {
                    $failed++;
                }
            }
        }
        
        if ($uploaded > 0) {
            header("Location: gallery.php?msg=uploaded&count=$uploaded");
            exit;
        } else {
            $error = "Failed to upload files.";
        }
    }
}

$page_title = 'Upload Media';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'includes/head.php'; ?>
</head>
<body class="bg-light admin-body">

<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>

    <div class="flex-grow-1 overflow-hidden">
        <?php include 'includes/topbar.php'; ?>

        <div class="admin-content p-4">
            <div class="mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="gallery.php">Gallery</a></li>
                        <li class="breadcrumb-item active">Upload Media</li>
                    </ol>
                </nav>
                <h4 class="fw-800 text-dark">Upload New Assets</h4>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-custom overflow-hidden">
                        <div class="card-body p-4">
                            <?php if($error): ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php endif; ?>

                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-4 text-center p-5 border-2 border-dashed rounded-custom bg-light">
                                    <i class="fas fa-cloud-upload-alt fs-1 text-primary mb-3"></i>
                                    <h5 class="fw-800">Select Files</h5>
                                    <p class="text-muted small">You can select multiple images at once.</p>
                                    <input type="file" name="images[]" class="form-control" multiple accept="image/*" required>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary-custom px-4 py-2 fw-700 w-100">Start Upload</button>
                                    <a href="gallery.php" class="btn btn-light px-4 py-2 fw-700">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
