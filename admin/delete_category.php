<?php
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    try {
        // Delete subcategories first (Cascade simulation if not set in DB)
        $pdo->prepare("DELETE FROM sub_categories WHERE category_id = ?")->execute([$id]);
        
        // Delete category
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        
        header("Location: categories.php?msg=deleted");
        exit;
    } catch(PDOException $e) {
        die("Error deleting category: " . $e->getMessage());
    }
} else {
    header("Location: categories.php");
    exit;
}
