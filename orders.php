<?php
// Start session and include config at the very top
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get orders for the current user
$orders_query = "SELECT o.*, 
                        COUNT(oi.Order_Item_ID) as item_count,
                        SUM(oi.Quantity * oi.Unit_Price) as total_amount
                 FROM `order` o 
                 LEFT JOIN order_items oi ON o.Order_ID = oi.Order_ID 
                 WHERE o.Customer_ID = $user_id 
                 GROUP BY o.Order_ID 
                 ORDER BY o.Order_Date DESC";
$orders_result = $conn->query($orders_query);

// Get order count for stats
$order_count_query = "SELECT COUNT(*) as total_orders FROM `order` WHERE Customer_ID = $user_id";
$order_count_result = $conn->query($order_count_query);
$order_count = $order_count_result->fetch_assoc()['total_orders'];

// Get total spent
$total_spent_query = "SELECT SUM(oi.Quantity * oi.Unit_Price) as total_spent FROM `order` o JOIN order_items oi ON o.Order_ID = oi.Order_ID WHERE o.Customer_ID = $user_id AND o.Order_Status = 'Delivered'";
$total_spent_result = $conn->query($total_spent_query);
$total_spent = $total_spent_result->fetch_assoc()['total_spent'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Order History - Velvet Vogue</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />

    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #e74c3c;
            --accent-color: #3498db;
            --light-bg: #f8f9fa;
            --dark-text: #2c3e50;
            --light-text: #7f8c8d;
        }

        body {
            font-family: "Inter", sans-serif;
            color: var(--dark-text);
            overflow-x: hidden;
            background-color: var(--light-bg);
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: "Playfair Display", serif;
            font-weight: 600;
        }

        .navbar {
            padding: 1rem 0;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-family: "Playfair Display", serif;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .nav-link {
            font-weight: 500;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--secondary-color) !important;
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #34495e 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .order-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            transition: all 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
        }

        .order-card .card-header {
            background: var(--primary-color);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
            border: none;
        }

        .order-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-pending { background: #f39c12; color: white; }
        .status-processing { background: #3498db; color: white; }
        .status-shipped { background: #9b59b6; color: white; }
        .status-delivered { background: #2ecc71; color: white; }
        .status-cancelled { background: #e74c3c; color: white; }

        .order-stats {
            display: flex;
            justify-content: space-around;
            text-align: center;
            padding: 20px 0;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .stat-item { padding: 0 20px; }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
            display: block;
        }
        .stat-label { color: var(--light-text); font-size: 0.9rem; }

        .order-item-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
        }

        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background: #1a252f;
            border-color: #1a252f;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 4rem;
            color: #bdc3c7;
            margin-bottom: 20px;
        }

        .tracking-progress {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 30px 0;
        }

        .tracking-progress:before {
            content: "";
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 3px;
            background: #ecf0f1;
            z-index: 1;
        }

        .tracking-step {
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .step-icon {
            width: 35px;
            height: 35px;
            background: #ecf0f1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            color: #7f8c8d;
        }

        .step-active .step-icon {
            background: var(--primary-color);
            color: white;
        }

        .step-completed .step-icon {
            background: #2ecc71;
            color: white;
        }

        .step-label {
            font-size: 0.8rem;
            color: #7f8c8d;
        }

        .step-active .step-label {
            color: var(--primary-color);
            font-weight: 600;
        }

        .step-completed .step-label { color: #2ecc71; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand text-primary" href="Home.php">
                <i class="fas fa-crown me-2"></i>Velvet Vogue
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="Home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.html">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i><?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="profile.php">
                                    <i class="fas fa-user me-2"></i>Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item active" href="orders.php">
                                    <i class="fas fa-shopping-bag me-2"></i>My Orders
                                </a>
                            </li>
                            <li><hr class="dropdown-divider" /></li>
                            <li>
                                <a class="dropdown-item" href="logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="cart.php">
                            <i class="fas fa-shopping-bag"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge">
                                <?php 
                                $cart_count = 0;
                                if(isset($_SESSION['cart'])) {
                                    $cart_count = count($_SESSION['cart']);
                                }
                                echo $cart_count;
                                ?>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="display-5 fw-bold">Order History</h1>
            <p class="lead">Track and manage your orders</p>
        </div>
    </section>

    <!-- Order Stats -->
    <section class="py-4">
        <div class="container">
            <div class="order-stats">
                <div class="stat-item">
                    <span class="stat-number"><?php echo $order_count; ?></span>
                    <span class="stat-label">Total Orders</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">Rs. <?php echo number_format($total_spent, 2); ?></span>
                    <span class="stat-label">Total Spent</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo date('M Y'); ?></span>
                    <span class="stat-label">Member Since</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Orders Section -->
    <section class="py-4">
        <div class="container">
            <?php if($orders_result->num_rows > 0): ?>
                <div class="row">
                    <div class="col-12">
                        <h3 class="mb-4">Your Orders</h3>

                        <?php while($order = $orders_result->fetch_assoc()): 
                            // Get order items for this order
                            $order_id = $order['Order_ID'];
                            $items_query = "SELECT oi.*, p.Product_Name, p.Image 
                                          FROM order_items oi 
                                          JOIN product p ON oi.Product_ID = p.Product_ID 
                                          WHERE oi.Order_ID = $order_id";
                            $items_result = $conn->query($items_query);
                        ?>
                            <div class="card order-card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="mb-1">Order #<?php echo $order['Order_ID']; ?></h5>
                                        <small class="text-light">
                                            Placed on <?php echo date('F j, Y', strtotime($order['Order_Date'])); ?>
                                        </small>
                                    </div>
                                    <div>
                                        <span class="order-status status-<?php echo strtolower($order['Order_Status']); ?>">
                                            <?php echo $order['Order_Status']; ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <!-- Order Items -->
                                    <div class="mb-4">
                                        <h6>Items Ordered</h6>
                                        <?php while($item = $items_result->fetch_assoc()): ?>
                                            <div class="row align-items-center mb-3">
                                                <div class="col-md-1">
                                                    <img src="images/<?php echo $item['Image']; ?>" 
                                                         alt="<?php echo $item['Product_Name']; ?>" 
                                                         class="order-item-img">
                                                </div>
                                                <div class="col-md-5">
                                                    <h6 class="mb-1"><?php echo $item['Product_Name']; ?></h6>
                                                    <small class="text-muted">Quantity: <?php echo $item['Quantity']; ?></small>
                                                </div>
                                                <div class="col-md-3">
                                                    <span class="fw-bold">Rs. <?php echo number_format($item['Unit_Price'], 2); ?></span>
                                                </div>
                                                <div class="col-md-3 text-end">
                                                    <small class="text-muted">
                                                        Rs. <?php echo number_format($item['Quantity'] * $item['Unit_Price'], 2); ?>
                                                    </small>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>

                                    <!-- Order Tracking -->
                                    <div class="mb-4">
                                        <h6>Order Tracking</h6>
                                        <div class="tracking-progress">
                                            <?php
                                            $steps = ['Pending', 'Processing', 'Shipped', 'Delivered'];
                                            $current_status = $order['Order_Status'];
                                            $current_index = array_search($current_status, $steps);
                                            
                                            if ($current_index === false) {
                                                $current_index = -1;
                                            }
                                            
                                            foreach($steps as $index => $step): 
                                                $step_class = '';
                                                if($index < $current_index) {
                                                    $step_class = 'step-completed';
                                                } elseif($index == $current_index) {
                                                    $step_class = 'step-active';
                                                }
                                            ?>
                                                <div class="tracking-step <?php echo $step_class; ?>">
                                                    <div class="step-icon">
                                                        <i class="fas fa-<?php 
                                                            switch($step) { 
                                                                case 'Pending': echo 'clock'; break;
                                                                case 'Processing': echo 'cog'; break;
                                                                case 'Shipped': echo 'shipping-fast'; break;
                                                                case 'Delivered': echo 'check'; break;
                                                                default: echo 'circle';
                                                            }
                                                        ?>"></i>
                                                    </div>
                                                    <div class="step-label"><?php echo $step; ?></div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <!-- Order Summary -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>Shipping Address</h6>
                                            <p class="text-muted">
                                                <?php echo nl2br(htmlspecialchars($order['Shipping_Address'])); ?>
                                            </p>
                                            <p class="text-muted">
                                                <strong>Contact:</strong> <?php echo htmlspecialchars($order['Contact']); ?>
                                            </p>
                                        </div>
                                        <div class="col-md-6 text-md-end">
                                            <h6>Order Summary</h6>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Items (<?php echo $order['item_count']; ?>):</span>
                                                <span>Rs. <?php echo number_format($order['total_amount'], 2); ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Shipping:</span>
                                                <span>Rs. 300.00</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Tax:</span>
                                                <span>Rs. <?php echo number_format($order['total_amount'] * 0.12, 2); ?></span>
                                            </div>
                                            <hr />
                                            <div class="d-flex justify-content-between">
                                                <strong>Total:</strong>
                                                <strong>Rs. <?php echo number_format($order['total_amount'] + 300 + ($order['total_amount'] * 0.12), 2); ?></strong>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="mt-4 pt-3 border-top">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <button class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-redo me-1"></i>Reorder
                                                </button>
                                                <button class="btn btn-outline-secondary btn-sm ms-2">
                                                    <i class="fas fa-file-invoice me-1"></i>View Invoice
                                                </button>
                                            </div>
                                            <div class="col-md-6 text-md-end">
                                                <?php if($order['Order_Status'] == 'Delivered'): ?>
                                                    <button class="btn btn-success btn-sm">
                                                        <i class="fas fa-star me-1"></i>Rate Products
                                                    </button>
                                                <?php elseif($order['Order_Status'] == 'Pending'): ?>
                                                    <button class="btn btn-danger btn-sm">
                                                        <i class="fas fa-times me-1"></i>Cancel Order
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-shopping-bag"></i>
                    <h3 class="mb-3">No Orders Yet</h3>
                    <p class="text-muted mb-4">
                        You haven't placed any orders with us yet. Start shopping to see your order history here.
                    </p>
                    <a href="products.php" class="btn btn-primary btn-lg">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5>Velvet Vogue</h5>
                    <p>
                        Expressing identity through style with trendy casualwear and formal wear for young adults. 
                        Premium fashion collection for the modern individual.
                    </p>
                    <div class="social-links mt-4">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="Home.php" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="products.php" class="text-white text-decoration-none">Products</a></li>
                        <li><a href="about.html" class="text-white text-decoration-none">About Us</a></li>
                        <li><a href="contact.php" class="text-white text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Customer Service</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="faq.php" class="text-white text-decoration-none">FAQ</a></li>
                        <li><a href="shipping.php" class="text-white text-decoration-none">Shipping Info</a></li>
                        <li><a href="returns.php" class="text-white text-decoration-none">Returns & Exchanges</a></li>
                        <li><a href="size-guide.php" class="text-white text-decoration-none">Size Guide</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>123 Fashion Street, Colombo 01, Sri Lanka</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i>+94 11 234 5678</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i>info@velvetvogue.lk</li>
                        <li class="mb-2"><i class="fas fa-clock me-2"></i>Mon - Sat: 9:00 AM - 6:00 PM</li>
                    </ul>
                </div>
            </div>
            <div class="copyright text-center pt-4 border-top border-secondary">
                <p class="mb-0">&copy; <?php echo date("Y"); ?> Velvet Vogue. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Add hover effects to order cards
            const orderCards = document.querySelectorAll(".order-card");
            orderCards.forEach((card) => {
                card.addEventListener("mouseenter", function () {
                    this.style.transform = "translateY(-5px)";
                    this.style.boxShadow = "0 10px 35px rgba(0,0,0,0.15)";
                });

                card.addEventListener("mouseleave", function () {
                    this.style.transform = "translateY(0)";
                    this.style.boxShadow = "0 5px 25px rgba(0,0,0,0.1)";
                });
            });

            // Simulate order actions
            document.querySelectorAll(".btn").forEach((button) => {
                button.addEventListener("click", function (e) {
                    if (this.textContent.includes("Reorder") ||
                        this.textContent.includes("Invoice") ||
                        this.textContent.includes("Rate") ||
                        this.textContent.includes("Cancel")) {
                        e.preventDefault();
                        alert("This feature will be implemented soon!");
                    }
                });
            });
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>