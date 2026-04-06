<?php
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: blogs.php");
    exit;
}

// Fetch blog
$stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
$stmt->execute([$id]);
$blog = $stmt->fetch();

if (!$blog) {
    header("Location: blogs.php");
    exit;
}

$blog_categories = ['Chronic Ailments','Home Remedies','Lifestyle','Wellness','Health Today','Conditions','Founders Desk','Research & Insights','Mental Wellness','Baby Care',"Women's Health"];

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $author_role = trim($_POST['author_role'] ?? '');
    $slug = trim(strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)), '-');
    $read_time = (int)($_POST['read_time'] ?? 5);
    $status = $_POST['status'] ?? 'Published';
    $tags = trim($_POST['tags'] ?? '');
    $content = $_POST['content'] ?? '';

    // Handle Image Upload
    $image_path = $blog['image']; // Keep old image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/img/";
        $file_name = 'blog_' . time() . '.' . pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $file_name)) {
            $image_path = "assets/img/" . $file_name;
        }
    }

    if (empty($title) || empty($content)) {
        $error = 'Title and content are required.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE blogs SET title=?, slug=?, excerpt=?, content=?, category=?, author=?, author_role=?, image=?, read_time=?, status=?, tags=? WHERE id=?");
            $stmt->execute([$title, $slug, $excerpt, $content, $category, $author, $author_role, $image_path, $read_time, $status, $tags, $id]);
            header("Location: blogs.php?msg=updated");
            exit;
        } catch(PDOException $e) {
            $error = "Error updating blog: " . $e->getMessage();
        }
    }
}

$page_title = 'Edit Blog';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'includes/head.php'; ?>
    <style>
        .editor-toolbar { border: 1.5px solid #dee2e6; border-bottom: none; border-radius: 8px 8px 0 0; padding: 10px; background: #f8f9fa; display: flex; gap: 5px; }
        .editor-toolbar button { border: none; background: transparent; padding: 5px 10px; border-radius: 4px; color: #495057; font-weight: bold; }
        .editor-toolbar button:hover { background: #e9ecef; }
        .editor-area { min-height: 400px; border: 1.5px solid #dee2e6; border-radius: 0 0 8px 8px; padding: 20px; outline: none; background: white; line-height: 1.8; }
    </style>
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
                        <li class="breadcrumb-item"><a href="blogs.php">Blogs</a></li>
                        <li class="breadcrumb-item active">Edit Article</li>
                    </ol>
                </nav>
                <h4 class="fw-800 text-dark">Edit: <?= htmlspecialchars($blog['title']) ?></h4>
            </div>

            <form method="POST" enctype="multipart/form-data" onsubmit="prepareForm()">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-custom mb-4">
                            <div class="card-body p-4">
                                <?php if($error): ?>
                                    <div class="alert alert-danger"><?= $error ?></div>
                                <?php endif; ?>

                                <div class="mb-3">
                                    <label class="form-label fw-600">Article Title</label>
                                    <input type="text" name="title" id="blogTitle" class="form-control py-2 fs-5 fw-700" value="<?= htmlspecialchars($blog['title']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-600">Excerpt / Summary</label>
                                    <textarea name="excerpt" class="form-control" rows="2"><?= htmlspecialchars($blog['excerpt']) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-600 text-dark">Article Content</label>
                                    <div class="editor-toolbar">
                                        <button type="button" onclick="formatDoc('bold')" title="Bold"><i class="fas fa-bold"></i></button>
                                        <button type="button" onclick="formatDoc('italic')" title="Italic"><i class="fas fa-italic"></i></button>
                                        <button type="button" onclick="formatDoc('underline')" title="Underline"><i class="fas fa-underline"></i></button>
                                        <button type="button" onclick="formatDoc('insertUnorderedList')" title="List"><i class="fas fa-list-ul"></i></button>
                                        <button type="button" onclick="formatHeading('h2')" title="H2">H2</button>
                                        <button type="button" onclick="formatHeading('h3')" title="H3">H3</button>
                                    </div>
                                    <div id="editor" class="editor-area" contenteditable="true" oninput="prepareForm()"><?= $blog['content'] ?? '' ?></div>
                                    <input type="hidden" name="content" id="contentInput" value="<?= htmlspecialchars($blog['content'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-custom mb-4">
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-600">Featured Image</label>
                                    <div class="border rounded-custom mb-2 p-1 bg-light text-center" style="height: 150px; overflow:hidden;">
                                        <img id="previewImg" src="../<?= htmlspecialchars($blog['image']) ?>" style="height: 100%; width: 100%; object-fit: cover;">
                                    </div>
                                    <input type="file" name="image" id="imageInput" class="form-control" accept="image/*">
                                </div>

                                <!-- Slug removed as per request -->

                                <div class="mb-3">
                                    <label class="form-label fw-600">Category</label>
                                    <select name="category" class="form-select" required>
                                        <option value="">Select Category</option>
                                        <?php foreach($blog_categories as $cat): ?>
                                            <option value="<?= $cat ?>" <?= ($cat == $blog['category']) ? 'selected' : '' ?>><?= $cat ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-600">Author Name</label>
                                    <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($blog['author']) ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-600">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="Published" <?= $blog['status'] == 'Published' ? 'selected' : '' ?>>Published</option>
                                        <option value="Draft" <?= $blog['status'] == 'Draft' ? 'selected' : '' ?>>Draft</option>
                                    </select>
                                </div>

                                <hr>
                                <button type="submit" class="btn btn-primary-custom w-100 py-3 fw-700 shadow-sm">Update Article</button>
                                <a href="blogs.php" class="btn btn-light w-100 mt-2 py-3 fw-700">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function formatDoc(cmd) { document.execCommand(cmd, false, null); }
function formatHeading(tag) { document.execCommand('formatBlock', false, tag); }

function prepareForm() {
    const editor = document.getElementById('editor');
    const input = document.getElementById('contentInput');
    input.value = editor.innerHTML.trim();
    
    // Safety check: if editor is visually empty but has <br> or <div> tags
    if (editor.innerText.trim() === '') {
        input.value = '';
    }
}

document.getElementById('imageInput').onchange = evt => {
  const [file] = document.getElementById('imageInput').files
  if (file) {
    document.getElementById('previewImg').src = URL.createObjectURL(file)
  }
}
</script>
</body>
</html>
