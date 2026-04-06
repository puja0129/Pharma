<?php
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    try {
        // Find image to delete it from server (optional but good practice)
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $img = $stmt->fetchColumn();
        if ($img && !str_contains($img, 'default.png') && file_exists("../".$img)) {
            unlink("../".$img);
        }

        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: products.php?msg=deleted");
        exit;
    } catch(PDOException $e) {
        die("Error deleting product: " . $e->getMessage());
    }
} else {
    header("Location: products.php");
    exit;
}
