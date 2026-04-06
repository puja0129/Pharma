<?php
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    try {
        // Optional: delete image file from server
        $stmtImg = $pdo->prepare("SELECT image FROM blogs WHERE id = ?");
        $stmtImg->execute([$id]);
        $image = $stmtImg->fetchColumn();
        if ($image && !str_contains($image, 'blog-default.jpg') && file_exists("../".$image)) {
            unlink("../".$image);
        }

        $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: blogs.php?msg=deleted");
        exit;
    } catch(PDOException $e) {
        die("Error deleting blog: " . $e->getMessage());
    }
} else {
    header("Location: blogs.php");
    exit;
}
