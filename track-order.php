<?php include 'header.php'; ?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-center">Track Your Order</h1>
                <p class="lead text-center text-muted">Check the status of your delivery</p>
            </div>
        </div>
    </div>
</section>

<!-- Track Order Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <h4 class="text-center mb-4">Enter Your Order Details</h4>
                        <form id="trackOrderForm">
                            <div class="mb-3">
                                <label for="orderNumber" class="form-label">Order Number *</label>
                                <input type="text" class="form-control" id="orderNumber" name="orderNumber" required placeholder="e.g., VV20240001">
                            </div>
                            <div class="mb-4">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" required placeholder="your@email.com">
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Track Order</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Order Status Info -->
                <div class="card border-0 bg-light mt-4">
                    <div class="card-body p-4">
                        <h5 class="mb-3">Order Status Meanings</h5>
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-secondary me-2">Processing</span>
                            <small class="text-muted">Your order is being prepared for shipment</small>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-primary me-2">Shipped</span>
                            <small class="text-muted">Your order has left our warehouse</small>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-warning me-2">Out for Delivery</span>
                            <small class="text-muted">Your order is with the delivery courier</small>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-success me-2">Delivered</span>
                            <small class="text-muted">Your order has been delivered</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('trackOrderForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const orderNumber = document.getElementById('orderNumber').value;
    const email = document.getElementById('email').value;
    
    // Simulate tracking lookup
    const trackingInfo = {
        'VV20240001': {
            status: 'Shipped',
            estimatedDelivery: '2024-12-25',
            trackingNumber: 'TRK123456789',
            steps: [
                { status: 'Order Placed', date: '2024-12-20', completed: true },
                { status: 'Processing', date: '2024-12-21', completed: true },
                { status: 'Shipped', date: '2024-12-22', completed: true },
                { status: 'Out for Delivery', date: '2024-12-25', completed: false },
                { status: 'Delivered', date: '', completed: false }
            ]
        }
    };
    
    if (trackingInfo[orderNumber]) {
        showTrackingResult(trackingInfo[orderNumber]);
    } else {
        alert('Order not found. Please check your order number and email address.');
    }
});

function showTrackingResult(trackingData) {
    // Create and show tracking result modal or update page content
    alert(`Order Status: ${trackingData.status}\nEstimated Delivery: ${trackingData.estimatedDelivery}\nTracking Number: ${trackingData.trackingNumber}`);
}
</script>

<?php include 'footer.php'; ?>