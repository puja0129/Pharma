<?php
require_once 'includes/config.php';

if (!isLoggedIn()) {
    die("Please log in first to fix the invoice.");
}

$user = getUser();
$userId = $user['id'];

// Move order 1 to current user
$stmt = $pdo->prepare("UPDATE orders SET user_id = ? WHERE id = 1");
$stmt->execute([$userId]);

// Ensure dummy data in session matches too?
echo "Order #1 has been assigned to " . $user['name'] . " (ID: $userId). You can now view its invoice!";
?>
