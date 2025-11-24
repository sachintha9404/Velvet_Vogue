<?php
session_start();
include 'config.php';

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$product_id = $_GET['id'];
$product_query = "SELECT p.*, c.Category_Name, g.Type as Gender 
                  FROM product p 
                  JOIN category c ON p.Category_ID = c.Category_ID 
                  JOIN gender g ON c.Gender_ID = g.Gender_ID 
                  WHERE p.Product_ID = ?";
$stmt = $conn->prepare($product_query);
$stmt->bind_param('i', $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header('Location: products.php');
    exit;
}

// Get available sizes for this product
$size_query = "SELECT s.Size_ID, s.Size 
               FROM productsize ps 
               JOIN size s ON ps.Size_ID = s.Size_ID 
               WHERE ps.Product_ID = ?";
$stmt_sizes = $conn->prepare($size_query);
$stmt_sizes->bind_param('i', $product_id);
$stmt_sizes->execute();
$sizes = $stmt_sizes->get_result();

// Get available colors for this product
$color_query = "SELECT c.Color_ID, c.Colors 
                FROM productcolor pc 
                JOIN color c ON pc.Color_ID = c.Color_ID 
                WHERE pc.Product_ID = ?";
$stmt_colors = $conn->prepare($color_query);
$stmt_colors->bind_param('i', $product_id);
$stmt_colors->execute();
$colors = $stmt_colors->get_result();
?>

<?php include 'header.php'; ?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <img src="images/<?= $product['Image'] ?>" class="img-fluid" alt="<?= $product['Product_Name'] ?>">
        </div>
        <div class="col-md-6">
            <h2><?= $product['Product_Name'] ?></h2>
            <p class="text-muted">Category: <?= $product['Category_Name'] ?> (<?= $product['Gender'] ?>)</p>
            <h4 class="text-dark">Rs. <?= number_format($product['Price'], 2) ?></h4>
            <p><?= $product['Description'] ?></p>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?= $product['Product_ID'] ?>">

                <div class="mb-3">
                    <label class="form-label">Size</label>
                    <select name="size" class="form-select" required>
                        <option value="">Select Size</option>
                        <?php while ($size = $sizes->fetch_assoc()): ?>
                            <option value="<?= $size['Size_ID'] ?>"><?= $size['Size'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Color</label>
                    <select name="color" class="form-select" required>
                        <option value="">Select Color</option>
                        <?php while ($color = $colors->fetch_assoc()): ?>
                            <option value="<?= $color['Color_ID'] ?>"><?= $color['Colors'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" class="form-control" value="1" min="1" required>
                </div>

                <button type="submit" class="btn btn-dark btn-lg">Add to Cart</button>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>