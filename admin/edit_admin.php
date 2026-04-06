<?php
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: admins.php");
    exit;
}

// Fetch Admin
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'admin'");
$stmt->execute([$id]);
$admin = $stmt->fetch();

if (!$admin) {
    header("Location: admins.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($name) || empty($email)) {
        $error = 'Name and email are required.';
    } else {
        try {
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ? AND role = 'admin'");
                $stmt->execute([$name, $email, $hash, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ? AND role = 'admin'");
                $stmt->execute([$name, $email, $id]);
            }
            header("Location: admins.php?msg=updated");
            exit;
        } catch(PDOException $e) {
            $error = "Error updating admin: " . $e->getMessage();
        }
    }
}

$page_title = 'Edit Admin';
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
            <h4 class="fw-800 text-dark mb-4">Edit: <?= htmlspecialchars($admin['name']) ?></h4>

            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-custom overflow-hidden">
                        <div class="card-body p-4">
                            <?php if($error): ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-600">Full Name</label>
                                    <input type="text" name="name" class="form-control py-2" value="<?= htmlspecialchars($admin['name']) ?>" required autofocus>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-600">Email Address</label>
                                    <input type="email" name="email" class="form-control py-2" value="<?= htmlspecialchars($admin['email']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-600">Password</label>
                                    <input type="password" name="password" class="form-control py-2" placeholder="Leave blank to keep same">
                                </div>
                                <div class="d-flex gap-2 mt-4">
                                    <button type="submit" class="btn btn-primary-custom px-4 py-2 fw-700">Update Admin</button>
                                    <a href="admins.php" class="btn btn-light px-4 py-2 fw-700">Cancel</a>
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
