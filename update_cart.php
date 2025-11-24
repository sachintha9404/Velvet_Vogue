<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $product_id => $quantity) {
        $quantity = intval($quantity);
        
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }
    
    // Return JSON response for AJAX calls
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        
        // Calculate new totals
        $total = 0;
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $product_sql = "SELECT Price FROM product WHERE Product_ID = $product_id";
            $product_result = $conn->query($product_sql);
            if ($product_result->num_rows > 0) {
                $product = $product_result->fetch_assoc();
                $total += $product['Price'] * $quantity;
            }
        }
        
        $shipping = 300;
        $tax = $total * 0.12;
        $grand_total = $total + $shipping + $tax;
        
        echo json_encode([
            'success' => true,
            'cart_count' => count($_SESSION['cart']),
            'subtotal' => number_format($total, 2),
            'tax' => number_format($tax, 2),
            'grand_total' => number_format($grand_total, 2),
            'message' => 'Cart updated successfully'
        ]);
        exit();
    }
}

// Redirect back to cart page if not AJAX
header('Location: cart.php');
exit();
?>