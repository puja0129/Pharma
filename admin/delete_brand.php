<?php
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM brands WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: brands.php?msg=deleted");
        exit;
    } catch(PDOException $e) {
        die("Error deleting brand: " . $e->getMessage());
    }
} else {
    header("Location: brands.php");
    exit;
}
