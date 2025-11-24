<?php include 'header.php'; ?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-center">Shipping Information</h1>
                <p class="lead text-center text-muted">Learn about our shipping options and delivery process</p>
            </div>
        </div>
    </div>
</section>

<!-- Shipping Info Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <!-- Shipping Options -->
                <div class="row mb-5">
                    <div class="col-md-4 text-center mb-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-truck fa-2x text-primary"></i>
                        </div>
                        <h5>Standard Shipping</h5>
                        <p class="text-muted">3-5 business days</p>
                        <p class="small text-muted">Rs. 300</p>
                    </div>
                    <div class="col-md-4 text-center mb-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-bolt fa-2x text-warning"></i>
                        </div>
                        <h5>Express Shipping</h5>
                        <p class="text-muted">1-2 business days</p>
                        <p class="small text-muted">Rs. 1,000</p>
                    </div>
                    <div class="col-md-4 text-center mb-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-shipping-fast fa-2x text-success"></i>
                        </div>
                        <h5>Free Shipping</h5>
                        <p class="text-muted">On orders over Rs. 15,000</p>
                        <p class="small text-muted">3-5 business days</p>
                    </div>
                </div>

                <!-- Shipping Details -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-4">Shipping Details</h4>
                        
                        <div class="mb-4">
                            <h5><i class="fas fa-map-marker-alt text-primary me-2"></i>Delivery Areas</h5>
                            <p class="text-muted">We currently deliver to all major cities and towns in Sri Lanka. Remote areas may require additional delivery time.</p>
                        </div>

                        <div class="mb-4">
                            <h5><i class="fas fa-clock text-primary me-2"></i>Processing Time</h5>
                            <p class="text-muted">Orders are processed within 24 hours during business days (Monday to Friday). Orders placed on weekends or holidays will be processed on the next business day.</p>
                        </div>

                        <div class="mb-4">
                            <h5><i class="fas fa-box text-primary me-2"></i>Order Tracking</h5>
                            <p class="text-muted">Once your order is shipped, you will receive a tracking number via email to monitor your delivery status.</p>
                        </div>

                        <div class="mb-4">
                            <h5><i class="fas fa-exclamation-triangle text-primary me-2"></i>Delivery Issues</h5>
                            <p class="text-muted">If you encounter any issues with delivery, please contact our customer service team immediately at <strong>+94 11 234 5678</strong> or <strong>support@velvetvogue.lk</strong>.</p>
                        </div>
                    </div>
                </div>

                <!-- International Shipping -->
                <div class="card border-0 bg-light mt-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">International Shipping</h4>
                        <p class="text-muted mb-3">We currently ship within Sri Lanka only. International shipping options will be available soon. Subscribe to our newsletter to stay updated!</p>
                        <a href="contact.php" class="btn btn-outline-primary">Contact for International Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>