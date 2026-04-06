<?php
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM sub_categories WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: categories.php?msg=sub_deleted");
        exit;
    } catch(PDOException $e) {
        die("Error deleting sub-category: " . $e->getMessage());
    }
} else {
    header("Location: categories.php");
    exit;
}
