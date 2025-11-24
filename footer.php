<!-- Footer -->
<footer class="footer bg-dark text-white py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <h5>Velvet Vogue</h5>
                <p>Expressing identity through style with trendy casualwear and formal wear for young adults. Premium fashion collection for the modern individual.</p>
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
                    <li><a href="home.php" class="text-white text-decoration-none">Home</a></li>
                    <li><a href="products.php" class="text-white text-decoration-none">Products</a></li>
                    <li><a href="about.php" class="text-white text-decoration-none">About Us</a></li>
                    <li><a href="contact.php" class="text-white text-decoration-none">Contact</a></li>
                    <li><a href="privacy.php" class="text-white text-decoration-none">Privacy Policy</a></li>
                    <li><a href="terms.php" class="text-white text-decoration-none">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Customer Service</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="faq.php" class="text-white text-decoration-none">FAQ</a></li>
                    <li><a href="shipping.php" class="text-white text-decoration-none">Shipping Info</a></li>
                    <li><a href="returns.php" class="text-white text-decoration-none">Returns & Exchanges</a></li>
                    <li><a href="size-guide.php" class="text-white text-decoration-none">Size Guide</a></li>
                    <li><a href="track-order.php" class="text-white text-decoration-none">Track Your Order</a></li>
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
        <div class="copyright text-center pt-4 border-top border-secondary">
            <p class="mb-0">&copy; <?php echo date("Y"); ?> Velvet Vogue. All rights reserved.</p>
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
            const cartBadge = document.querySelector('.badge');
            if(cartBadge) {
                cartBadge.textContent = data.cart_count;
            }
            showNotification('Product added to cart!', 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error adding product to cart', 'error');
    });
}

function updateCartBadge(count) {
    const cartBadges = document.querySelectorAll('.cart-badge');
    cartBadges.forEach(badge => {
        badge.textContent = count;
    });
}

// Then in your addToCart and removeFromCart functions, call:
// updateCartBadge(data.cart_count);

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '9999';
    notification.style.minWidth = '300px';
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
</body>
</html>