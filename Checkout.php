<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=checkout');
    exit;
}

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

// Process checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_SESSION['user_id'];
    $shipping_address = $_POST['shipping_address'];
    $contact = $_POST['contact'];

    // Insert order
    $order_query = "INSERT INTO `order` (Customer_ID, Order_Status, Shipping_Address, Contact) VALUES (?, 'Pending', ?, ?)";
    $stmt = $conn->prepare($order_query);
    $stmt->bind_param('iss', $customer_id, $shipping_address, $contact);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert order items
    $order_item_query = "INSERT INTO order_items (Order_ID, Product_ID, Quantity, Unit_Price) VALUES (?, ?, ?, ?)";
    $stmt_item = $conn->prepare($order_item_query);

    foreach ($_SESSION['cart'] as $item) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];

        // Get product price
        $product_query = "SELECT Price FROM product WHERE Product_ID = ?";
        $stmt_product = $conn->prepare($product_query);
        $stmt_product->bind_param('i', $product_id);
        $stmt_product->execute();
        $product = $stmt_product->get_result()->fetch_assoc();

        $stmt_item->bind_param('iiid', $order_id, $product_id, $quantity, $product['Price']);
        $stmt_item->execute();
    }

    // Clear cart
    unset($_SESSION['cart']);

    header('Location: order_success.php?order_id=' . $order_id);
    exit;
}

// Get user details
$user_id = $_SESSION['user_id'];
$user_query = "SELECT * FROM customer WHERE Customer_ID = ?";
$stmt = $conn->prepare($user_query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<?php include 'header.php'; ?>

<div class="container mt-5">
    <h2>Checkout</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Shipping Address</label>
            <textarea name="shipping_address" class="form-control" required><?= $user['Address'] ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact" class="form-control" value="<?= $user['Contact'] ?>" required>
        </div>
        <button type="submit" class="btn btn-dark btn-lg">Place Order</button>
    </form>
</div>

<?php include 'footer.php'; ?>