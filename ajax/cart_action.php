<?php
require_once __DIR__ . '/../includes/config.php';

if (!isLoggedIn()) {
    jsonResponse(false, "Please login to manage your cart.");
}

$user = getUser();
$user_id = $user['id'];
$action = $_POST['action'] ?? '';

switch($action) {
    case 'add':
        $product_id = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        if (!$product_id) jsonResponse(false, "Invalid product.");
        
        // Check if product exists and is active
        $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ? AND status = 'Active'");
        $stmt->execute([$product_id]);
        if (!$stmt->fetch()) {
            jsonResponse(false, "Product not found or unavailable.");
        }

        // Check if already in cart
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
        $existing = $stmt->fetch();

        if ($existing) {
            $new_qty = $existing['quantity'] + $quantity;
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->execute([$new_qty, $existing['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $product_id, $quantity]);
        }
        
        jsonResponse(true, "Product added to cart!");
        break;

    case 'update':
        $cart_id = (int)($_POST['cart_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        if ($quantity < 1) {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
            $stmt->execute([$cart_id, $user_id]);
            jsonResponse(true, "Item removed.");
        }

        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$quantity, $cart_id, $user_id]);
        jsonResponse(true, "Quantity updated.");
        break;

    case 'remove':
        $cart_id = (int)($_POST['cart_id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->execute([$cart_id, $user_id]);
        jsonResponse(true, "Item removed from cart.");
        break;

    case 'clear':
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);
        jsonResponse(true, "Cart cleared.");
        break;

    default:
        jsonResponse(false, "Invalid action.");
}
