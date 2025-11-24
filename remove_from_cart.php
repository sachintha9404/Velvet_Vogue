<?php
include 'config.php';

if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        
        // Return JSON response for AJAX calls
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'cart_count' => count($_SESSION['cart']),
                'message' => 'Product removed from cart'
            ]);
            exit();
        }
    }
}

// Redirect back to cart page if not AJAX
header('Location: cart.php');
exit();
?>