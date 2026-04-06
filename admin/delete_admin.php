<?php
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id && $id != $_SESSION['user_id']) {
    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'admin'");
        $stmt->execute([$id]);
        header("Location: admins.php?msg=deleted");
        exit;
    } catch(PDOException $e) {
        die("Error deleting admin: " . $e->getMessage());
    }
} else {
    header("Location: admins.php");
    exit;
}
