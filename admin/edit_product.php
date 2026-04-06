<?php
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: products.php");
    exit;
}

// Fetch Product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: products.php");
    exit;
}

// Fetch categories, sub-categories, and brands for dropdowns
$stmtCat = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmtCat->fetchAll();

$stmtSub = $pdo->query("SELECT * FROM sub_categories ORDER BY name ASC");
$sub_categories = $stmtSub->fetchAll();

$stmtBrand = $pdo->query("SELECT * FROM brands ORDER BY name ASC");
$brands = $stmtBrand->fetchAll();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $category_id = (int)($_POST['category_id'] ?? 0);
    $subcategory_id = (int)($_POST['subcategory_id'] ?? 0) ?: null;
    $brand_id = (int)($_POST['brand_id'] ?? 0);
    $status = $_POST['status'] ?? 'Draft';
    $prescription_required = isset($_POST['prescription_required']) ? 1 : 0;
    
    // Handle Image Upload
    $image_path = $product['image']; // Keep old image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/img/products/";
        $file_ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $file_name = time() . "_" . uniqid() . "." . $file_ext;
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = "assets/img/products/" . $file_name;
        }
    }

    if (empty($name) || !$category_id) {
        $error = 'Product name and category are required.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category_id = ?, subcategory_id = ?, brand_id = ?, image = ?, prescription_required = ?, status = ? WHERE id = ?");
            $stmt->execute([$name, $description, $price, $stock, $category_id, $subcategory_id, $brand_id, $image_path, $prescription_required, $status, $id]);
            header("Location: products.php?msg=updated");
            exit;
        } catch(PDOException $e) {
            $error = "Error updating product: " . $e->getMessage();
        }
    }
}

$page_title = 'Edit Product';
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
                        <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                        <li class="breadcrumb-item active">Edit Product</li>
                    </ol>
                </nav>
                <h4 class="fw-800 text-dark">Edit: <?= htmlspecialchars($product['name']) ?></h4>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-custom mb-4 mt-2">
                            <div class="card-body p-4">
                                <?php if($error): ?>
                                    <div class="alert alert-danger"><?= $error ?></div>
                                <?php endif; ?>

                                <div class="mb-3">
                                    <label class="form-label fw-600">Product Name</label>
                                    <input type="text" name="name" class="form-control py-2" value="<?= htmlspecialchars($product['name']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-600">Description</label>
                                    <textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($product['description']) ?></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-600">Category</label>
                                        <select name="category_id" id="categorySelect" class="form-select py-2" required>
                                            <option value="">Select Category</option>
                                            <?php foreach($categories as $c): ?>
                                                <option value="<?= $c['id'] ?>" <?= ($c['id'] == $product['category_id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($c['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-600">Sub-Category</label>
                                        <select name="subcategory_id" id="subcategorySelect" class="form-select py-2">
                                            <option value="">Select Sub-category</option>
                                            <!-- Dynamic via JS -->
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-600">Brand</label>
                                        <select name="brand_id" class="form-select py-2">
                                            <option value="">Select Brand (Optional)</option>
                                            <?php foreach($brands as $b): ?>
                                                <option value="<?= $b['id'] ?>" <?= ($b['id'] == $product['brand_id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($b['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-custom mb-4 mt-2">
                            <div class="card-body p-4 text-center">
                                <label class="form-label fw-600 d-block text-start">Product Image</label>
                                <div id="imagePreview" class="mb-3 border rounded-custom d-flex align-items-center justify-content-center bg-light" style="height: 200px; overflow:hidden;">
                                    <img src="../<?= htmlspecialchars($product['image']) ?>" id="previewImg" style="max-height: 100%; max-width:100%;">
                                </div>
                                <input type="file" name="image" id="imageInput" class="form-control" accept="image/*">
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm rounded-custom mb-4 mt-2">
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-600">Price (₹)</label>
                                    <input type="number" step="0.01" name="price" class="form-control py-2" value="<?= $product['price'] ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-600">Stock Quantity</label>
                                    <input type="number" name="stock" class="form-control py-2" value="<?= $product['stock'] ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-600">Product Status</label>
                                    <select name="status" class="form-select py-2">
                                        <option value="Draft" <?= ($product['status'] == 'Draft') ? 'selected' : '' ?>>Draft (Hidden from Store)</option>
                                        <option value="Active" <?= ($product['status'] == 'Active') ? 'selected' : '' ?>>Active (Live in Store)</option>
                                        <option value="Disabled" <?= ($product['status'] == 'Disabled') ? 'selected' : '' ?>>Disabled</option>
                                    </select>
                                </div>
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="prescription_required" id="rxSwitch" <?= $product['prescription_required'] ? 'checked' : '' ?>>
                                    <label class="form-check-label fw-700 ms-1" for="rxSwitch">Prescription Required</label>
                                </div>
                                <hr class="my-4 op-1">
                                <button type="submit" class="btn btn-primary-custom w-100 py-3 fw-700 shadow-sm">Update Product</button>
                                <a href="products.php" class="btn btn-light w-100 mt-2 py-3 fw-700">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const subCategories = <?= json_encode($sub_categories) ?>;
const currentSubId = <?= json_encode($product['subcategory_id']) ?>;

function updateSubCategories(categoryId, selectedSubId = null) {
    const subcatSelect = document.getElementById('subcategorySelect');
    subcatSelect.innerHTML = '<option value="">Select Sub-category</option>';
    
    if (categoryId) {
        const filtered = subCategories.filter(s => s.category_id == categoryId);
        filtered.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.name;
            if (selectedSubId && s.id == selectedSubId) opt.selected = true;
            subcatSelect.appendChild(opt);
        });
    }
}

document.getElementById('categorySelect').addEventListener('change', function() {
    updateSubCategories(this.value);
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    updateSubCategories(document.getElementById('categorySelect').value, currentSubId);
});

document.getElementById('imageInput').onchange = evt => {
  const [file] = document.getElementById('imageInput').files
  if (file) {
    document.getElementById('previewImg').src = URL.createObjectURL(file)
  }
}
</script>
</body>
</html>
