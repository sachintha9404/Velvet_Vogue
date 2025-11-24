<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    // Validate product exists
    $product_sql = "SELECT * FROM product WHERE Product_ID = $product_id";
    $product_result = $conn->query($product_sql);
    
    if ($product_result->num_rows == 0) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Product not found'
        ]);
        exit();
    }
    
    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Add product to cart or update quantity
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    
    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'cart_count' => count($_SESSION['cart']),
        'message' => 'Product added to cart successfully'
    ]);
    exit();
}

// If not POST request, return error
header('Content-Type: application/json');
echo json_encode([
    'success' => false,
    'message' => 'Invalid request method'
]);
exit();
?>