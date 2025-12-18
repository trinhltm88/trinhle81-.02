<?php
session_start();
include 'includes/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get product ID and quantity
if ($_POST['product_id'] && $_POST['quantity']) {
    $user_id = $_SESSION['user_id'];
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    // Validate product exists and has stock
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ? AND stock >= ?");
    $stmt->execute([$product_id, $quantity]);
    if ($stmt->fetch()) {
        // Add to cart (or update quantity if already exists)
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?) 
                              ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)");
        $stmt->execute([$user_id, $product_id, $quantity]);
        
        // Optional: Set success message
        $_SESSION['cart_success'] = "✅ Đã thêm vào giỏ hàng!";
    } else {
        $_SESSION['cart_error'] = "❌ Số lượng vượt quá tồn kho.";
    }
}

// Redirect back to product page
header("Location: product.php?id=" . $product_id);
exit;
?>