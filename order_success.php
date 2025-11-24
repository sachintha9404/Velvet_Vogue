<?php
session_start();
include 'config.php';

if (!isset($_GET['order_id'])) {
    header('Location: Home.php');
    exit;
}

$order_id = $_GET['order_id'];
?>

<?php include 'header.php'; ?>

<div class="container mt-5 text-center">
    <h2>Order Placed Successfully!</h2>
    <p>Your order ID is: <?= $order_id ?></p>
    <p>Thank you for shopping with us.</p>
    <a href="products.php" class="btn btn-dark">Continue Shopping</a>
</div>

<?php include 'footer.php'; ?>