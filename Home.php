<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'velvet';

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Velvet Vogue - Premium Fashion & Style</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Velvet Vogue - Express your identity through trendy casualwear and formal wear for young adults. Premium fashion collection.">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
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
            font-family: 'Inter', sans-serif;
            color: var(--dark-text);
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }
        
        /* Header Styles */
        .navbar {
            padding: 1rem 0;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-family: 'Playfair Display', serif;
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
        
        /* Hero Carousel */
        .hero-carousel {
            height: 80vh;
            min-height: 600px;
        }
        
        .carousel-item {
            height: 80vh;
            min-height: 600px;
        }
        
        .carousel-caption {
            bottom: 50%;
            transform: translateY(50%);
            text-align: left;
        }
        
        .carousel-caption h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .carousel-caption p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        
        .btn-hero {
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 30px;
            transition: all 0.3s ease;
        }
        
        /* Categories Section */
        .categories-section {
            padding: 80px 0;
            background-color: var(--light-bg);
        }
        
        .category-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .category-img {
            height: 200px;
            object-fit: cover;
        }
        
        .category-content {
            padding: 1.5rem;
        }
        
        /* Products Section */
        .products-section {
            padding: 80px 0;
        }
        
        .section-title {
            position: relative;
            margin-bottom: 3rem;
            text-align: center;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--secondary-color);
        }
        
        .product-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .product-img {
            height: 250px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .product-card:hover .product-img {
            transform: scale(1.05);
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 2;
        }
        
        .product-price {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--secondary-color);
        }
        
        .btn-product {
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        /* Features Section */
        .features-section {
            padding: 80px 0;
            background-color: var(--light-bg);
        }
        
        .feature-box {
            text-align: center;
            padding: 2rem 1rem;
            transition: all 0.3s ease;
        }
        
        .feature-box:hover {
            transform: translateY(-10px);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.8rem;
            transition: all 0.3s ease;
        }
        
        .feature-box:hover .feature-icon {
            background: var(--secondary-color);
            transform: rotateY(180deg);
        }
        
        /* Newsletter Section */
        .newsletter-section {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary-color) 0%, #34495e 100%);
            color: white;
        }
        
        .newsletter-form .form-control {
            padding: 12px 20px;
            border-radius: 30px 0 0 30px;
            border: none;
        }
        
        .newsletter-form .btn {
            border-radius: 0 30px 30px 0;
            padding: 12px 30px;
        }
        
        /* Footer */
        .footer {
            background-color: var(--primary-color);
            color: white;
            padding: 60px 0 20px;
        }
        
        .footer h5 {
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer h5:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--secondary-color);
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: var(--secondary-color);
            transform: translateY(-5px);
        }
        
        .copyright {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: 40px;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 1s ease forwards;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-carousel, .carousel-item {
                height: 60vh;
                min-height: 400px;
            }
            
            .carousel-caption h1 {
                font-size: 2rem;
            }
            
            .carousel-caption p {
                font-size: 1rem;
            }
            
            .categories-section, .products-section, .features-section {
                padding: 50px 0;
            }
        }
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
                    <a class="nav-link active" href="Home.php">Home</a>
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
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i><?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="orders.php"><i class="fas fa-shopping-bag me-2"></i>My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link position-relative" href="cart.php">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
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

<!-- Hero Carousel -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active" data-bs-interval="5000">
            <div class="carousel-slide-1" style="
                height: 100%;
                background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                            url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
                background-size: cover;
                background-position: center;
            "></div>
            <div class="carousel-caption d-none d-md-block">
                <h1 class="animate__animated animate__fadeInDown">New Collection 2024</h1>
                <p class="animate__animated animate__fadeInUp animate__delay-1s">Discover the latest trends in fashion with our exclusive new arrivals</p>
                <a href="products.php" class="btn btn-hero btn-light animate__animated animate__fadeInUp animate__delay-2s">Shop Now</a>
            </div>
        </div>
        <div class="carousel-item" data-bs-interval="5000">
            <div class="carousel-slide-2" style="
                height: 100%;
                background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                            url('https://images.unsplash.com/photo-1490481651871-ab68de25d43d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
                background-size: cover;
                background-position: center;
            "></div>
            <div class="carousel-caption d-none d-md-block text-center">
                <h1 class="animate__animated animate__zoomIn">Summer Sale</h1>
                <p class="animate__animated animate__fadeInUp animate__delay-1s">Up to 50% off on selected items. Limited time offer!</p>
                <a href="products.php?category=sale" class="btn btn-hero btn-warning animate__animated animate__bounceIn animate__delay-2s">View Offers</a>
            </div>
        </div>
        <div class="carousel-item" data-bs-interval="5000">
            <div class="carousel-slide-3" style="
                height: 100%;
                background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                            url('https://images.unsplash.com/photo-1483985988355-763728e1935b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
                background-size: cover;
                background-position: center;
            "></div>
            <div class="carousel-caption d-none d-md-block text-end">
                <h1 class="animate__animated animate__fadeInRight">Express Your Style</h1>
                <p class="animate__animated animate__fadeInLeft animate__delay-1s">Be unique with Velvet Vogue's premium collection</p>
                <a href="products.php" class="btn btn-hero btn-outline-light animate__animated animate__fadeInUp animate__delay-2s">Explore Collection</a>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <div class="section-title fade-in-up">
            <h2>Shop By Category</h2>
            <p class="text-muted">Explore our diverse range of fashion categories</p>
        </div>
        <div class="row g-4">
            <?php
            $cat_query = "SELECT * FROM category c JOIN gender g ON c.Gender_ID = g.Gender_ID";
            $cat_result = $conn->query($cat_query);
            while ($row = $cat_result->fetch_assoc()) {
                echo '
                <div class="col-md-4 col-lg-2">
                    <div class="card category-card fade-in-up">
                        <div class="category-img" style="
                            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            color: white;
                            font-size: 2.5rem;
                        ">
                            <i class="fas fa-tshirt"></i>
                        </div>
                        <div class="category-content text-center">
                            <h5 class="mb-1">' . $row['Category_Name'] . '</h5>
                            <small class="text-muted">' . $row['Type'] . '</small>
                        </div>
                    </div>
                </div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="products-section">
    <div class="container">
        <div class="section-title fade-in-up">
            <h2>New Arrivals</h2>
            <p class="text-muted">Check out our latest products</p>
        </div>
        <div class="row g-4">
            <?php
            $product_query = "SELECT p.*, c.Category_Name FROM product p 
                             JOIN category c ON p.Category_ID = c.Category_ID 
                             ORDER BY p.Created_Date DESC LIMIT 8";
            $product_result = $conn->query($product_query);
            
            if($product_result->num_rows > 0) {
                while ($product = $product_result->fetch_assoc()) {
                    echo '
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card product-card fade-in-up">
                            <div class="position-relative">
                                <img src="images/' . $product['Image'] . '" class="card-img-top product-img" alt="' . $product['Product_Name'] . '">
                                <span class="product-badge">
                                    <span class="badge bg-danger">New</span>
                                </span>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">' . $product['Product_Name'] . '</h6>
                                <p class="card-text text-muted small mb-2">' . $product['Category_Name'] . '</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="product-price">Rs. ' . number_format($product['Price'], 2) . '</span>
                                    <button class="btn btn-product btn-outline-primary btn-sm add-to-cart" data-id="' . $product['Product_ID'] . '">
                                        <i class="fas fa-shopping-cart me-1"></i> Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>';
                }
            } else {
                echo '<div class="col-12 text-center"><p>No products available at the moment.</p></div>';
            }
            ?>
        </div>
        <div class="text-center mt-5">
            <a href="products.php" class="btn btn-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="feature-box fade-in-up">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h5>Free Shipping</h5>
                    <p class="text-muted">Free shipping on orders over Rs. 15,000</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box fade-in-up" style="animation-delay: 0.2s">
                    <div class="feature-icon">
                        <i class="fas fa-undo-alt"></i>
                    </div>
                    <h5>Easy Returns</h5>
                    <p class="text-muted">7-day hassle-free return policy</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box fade-in-up" style="animation-delay: 0.4s">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5>Secure Payment</h5>
                    <p class="text-muted">Your payment information is safe with us</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box fade-in-up" style="animation-delay: 0.6s">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h5>24/7 Support</h5>
                    <p class="text-muted">We're here to help you anytime</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <h2 class="mb-3">Subscribe to Our Newsletter</h2>
                <p class="mb-4">Get the latest updates on new products, exclusive offers, and fashion tips.</p>
                <form class="newsletter-form d-flex">
                    <input type="email" class="form-control" placeholder="Enter your email address" required>
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <h5>Velvet Vogue</h5>
                <p>Expressing identity through style with trendy casualwear and formal wear for young adults. Premium fashion collection for the modern individual.</p>
                <div class="social-links mt-4">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Customer Service</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="faq.php">FAQ</a></li>
                    <li><a href="shipping.php">Shipping Info</a></li>
                    <li><a href="returns.php">Returns & Exchanges</a></li>
                    <li><a href="size-guide.php">Size Guide</a></li>
                    <li><a href="track-order.php">Track Your Order</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Contact Info</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        123 Fashion Street, Colombo 01, Sri Lanka
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-phone me-2"></i>
                        +94 11 234 5678
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-envelope me-2"></i>
                        info@velvetvogue.lk
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-clock me-2"></i>
                        Mon - Sat: 9:00 AM - 6:00 PM
                    </li>
                </ul>
            </div>
        </div>
        <div class="copyright text-center">
            <p>&copy; <?php echo date("Y"); ?> Velvet Vogue. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add to cart functionality
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            addToCart(productId);
        });
    });
    
    // Fade in elements on scroll
    const fadeElements = document.querySelectorAll('.fade-in-up');
    
    const fadeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = 1;
                entry.target.style.transform = 'translateY(0)';
                fadeObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    
    fadeElements.forEach(element => {
        element.style.opacity = 0;
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        fadeObserver.observe(element);
    });
    
    // Navbar background on scroll
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.style.padding = '0.5rem 0';
            navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
        } else {
            navbar.style.padding = '1rem 0';
            navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
        }
    });
});

function addToCart(productId) {
    // Simple AJAX call to add to cart
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&quantity=1'
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // Update cart count
            const cartBadge = document.querySelector('.badge');
            if(cartBadge) {
                cartBadge.textContent = data.cart_count;
            }
            
            // Show success message
            showNotification('Product added to cart!', 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error adding product to cart', 'error');
    });
}

function showNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '9999';
    notification.style.minWidth = '300px';
    notification.textContent = message;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
</body>
</html>
<?php
$conn->close();
?>