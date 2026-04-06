<?php
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: categories.php");
    exit;
}

// Fetch category
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    header("Location: categories.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if (empty($name)) {
        $error = 'Category name is required.';
    } else {
        try {
            $upd = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
            $upd->execute([$name, $id]);
            header("Location: categories.php?msg=updated");
            exit;
        } catch(PDOException $e) {
            $error = "Error updating category: " . $e->getMessage();
        }
    }
}

$page_title = 'Edit Category';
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
                        <li class="breadcrumb-item"><a href="categories.php">Categories</a></li>
                        <li class="breadcrumb-item active">Edit Category</li>
                    </ol>
                </nav>
                <h4 class="fw-800 text-dark">Edit: <?= htmlspecialchars($category['name']) ?></h4>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-custom overflow-hidden">
                        <div class="card-body p-4">
                            <?php if($error): ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-600">Category Name</label>
                                    <input type="text" name="name" class="form-control py-2" value="<?= htmlspecialchars($category['name']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-600">Sequence / Sort Order</label>
                                    <input type="number" name="sort_order" class="form-control py-2" placeholder="0">
                                </div>
                                <hr class="my-4 op-1">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary-custom px-4 py-2 fw-700">Update Category</button>
                                    <a href="categories.php" class="btn btn-light px-4 py-2 fw-700">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
