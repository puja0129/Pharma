<?php
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: brands.php");
    exit;
}

// Fetch Brand
$stmt = $pdo->prepare("SELECT * FROM brands WHERE id = ?");
$stmt->execute([$id]);
$brand = $stmt->fetch();

if (!$brand) {
    header("Location: brands.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if (empty($name)) {
        $error = 'Brand name is required.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE brands SET name = ? WHERE id = ?");
            $stmt->execute([$name, $id]);
            header("Location: brands.php?msg=updated");
            exit;
        } catch(PDOException $e) {
            $error = "Error updating brand: " . $e->getMessage();
        }
    }
}

$page_title = 'Edit Brand';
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
            <h4 class="fw-800 text-dark mb-4">Edit: <?= htmlspecialchars($brand['name']) ?></h4>

            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-custom overflow-hidden">
                        <div class="card-body p-4">
                            <?php if($error): ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-600">Brand Name</label>
                                    <input type="text" name="name" class="form-control py-2" value="<?= htmlspecialchars($brand['name']) ?>" required>
                                </div>
                                <div class="d-flex gap-2 mt-4">
                                    <button type="submit" class="btn btn-primary-custom px-4 py-2 fw-700">Update Brand</button>
                                    <a href="brands.php" class="btn btn-light px-4 py-2 fw-700">Cancel</a>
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
