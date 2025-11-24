<?php include 'header.php'; ?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-center">Shopping Cart</h1>
            </div>
        </div>
    </div>
</section>

<!-- Cart Section -->
<section class="py-5">
    <div class="container">
        <?php if(empty($_SESSION['cart'])): ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                <h3 class="mb-3">Your cart is empty</h3>
                <p class="text-muted mb-4">Start shopping to add items to your cart</p>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0">Cart Items (<span id="cartCount"><?php echo count($_SESSION['cart']); ?></span>)</h5>
                                <a href="products.php" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                                </a>
                            </div>
                            
                            <div id="cartItems">
                                <?php
                                $total = 0;
                                foreach($_SESSION['cart'] as $product_id => $quantity):
                                    $product_sql = "SELECT * FROM product WHERE Product_ID = $product_id";
                                    $product_result = $conn->query($product_sql);
                                    
                                    if($product_result->num_rows > 0):
                                        $product = $product_result->fetch_assoc();
                                        $subtotal = $product['Price'] * $quantity;
                                        $total += $subtotal;
                                ?>
                                <div class="row align-items-center mb-4 pb-4 border-bottom cart-item" data-product-id="<?php echo $product_id; ?>">
                                    <div class="col-md-2">
                                        <img src="images/<?php echo $product['Image']; ?>" class="img-fluid rounded" alt="<?php echo $product['Product_Name']; ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-1"><?php echo $product['Product_Name']; ?></h6>
                                        <p class="text-muted small mb-0"><?php echo $product['Description']; ?></p>
                                        <p class="text-primary fw-bold mb-0">Rs. <span class="product-price"><?php echo number_format($product['Price'], 2); ?></span></p>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group" style="max-width: 120px;">
                                            <button class="btn btn-outline-secondary quantity-decrease" type="button">-</button>
                                            <input type="number" class="form-control text-center quantity-input" 
                                                   value="<?php echo $quantity; ?>" min="1" data-product-id="<?php echo $product_id; ?>">
                                            <button class="btn btn-outline-secondary quantity-increase" type="button">+</button>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="text-primary">Rs. <span class="item-total"><?php echo number_format($subtotal, 2); ?></span></h6>
                                    </div>
                                    <div class="col-md-1">
                                        <button class="btn btn-outline-danger btn-sm remove-item" data-product-id="<?php echo $product_id; ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                <?php endif; endforeach; ?>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <button type="button" id="updateCart" class="btn btn-outline-secondary">Update Cart</button>
                                <!-- <a href="products.php" class="btn btn-outline-primary">Continue Shopping</a> -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Order Summary</h5>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>Rs. <span id="subtotal"><?php echo number_format($total, 2); ?></span></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span>Rs. <span id="shipping">300.00</span></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax:</span>
                                <span>Rs. <span id="tax"><?php echo number_format($total * 0.12, 2); ?></span></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <strong>Total:</strong>
                                <strong>Rs. <span id="grandTotal"><?php echo number_format($total + 300 + ($total * 0.12), 2); ?></span></strong>
                            </div>
                            
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <a href="checkout.php" class="btn btn-primary btn-lg w-100 mb-3">Proceed to Checkout</a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-primary btn-lg w-100 mb-3">Login to Checkout</a>
                            <?php endif; ?>
                            
                            <div class="text-center">
                                <small class="text-muted">
                                    <i class="fas fa-lock me-1"></i>Secure checkout guaranteed
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quantity controls
    document.querySelectorAll('.quantity-increase').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.quantity-input');
            input.value = parseInt(input.value) + 1;
            updateItemTotal(input);
        });
    });

    document.querySelectorAll('.quantity-decrease').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.quantity-input');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
                updateItemTotal(input);
            }
        });
    });

    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            updateItemTotal(this);
        });
    });

    // Remove item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            removeFromCart(productId);
        });
    });

    // Update cart
    document.getElementById('updateCart')?.addEventListener('click', function() {
        updateCart();
    });
});

function updateItemTotal(input) {
    const productId = input.getAttribute('data-product-id');
    const quantity = parseInt(input.value);
    const price = parseFloat(input.closest('.cart-item').querySelector('.product-price').textContent.replace(',', ''));
    const itemTotal = price * quantity;
    
    input.closest('.cart-item').querySelector('.item-total').textContent = itemTotal.toFixed(2);
}

function removeFromCart(productId) {
    if (confirm('Are you sure you want to remove this item from your cart?')) {
        fetch(`remove_from_cart.php?product_id=${productId}&ajax=1`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove item from DOM
                    document.querySelector(`.cart-item[data-product-id="${productId}"]`).remove();
                    
                    // Update cart count
                    document.querySelector('.badge').textContent = data.cart_count;
                    document.getElementById('cartCount').textContent = data.cart_count;
                    
                    // Update totals
                    updateCartTotals();
                    
                    showNotification(data.message, 'success');
                    
                    // If cart is empty, reload page
                    if (data.cart_count === 0) {
                        setTimeout(() => location.reload(), 1000);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error removing item from cart', 'error');
            });
    }
}

function updateCart() {
    const quantities = {};
    document.querySelectorAll('.quantity-input').forEach(input => {
        quantities[input.getAttribute('data-product-id')] = parseInt(input.value);
    });

    const formData = new FormData();
    formData.append('ajax', '1');
    for (const [productId, quantity] of Object.entries(quantities)) {
        formData.append(`quantities[${productId}]`, quantity);
    }

    fetch('update_cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count
            document.querySelector('.badge').textContent = data.cart_count;
            document.getElementById('cartCount').textContent = data.cart_count;
            
            // Update totals
            document.getElementById('subtotal').textContent = data.subtotal;
            document.getElementById('tax').textContent = data.tax;
            document.getElementById('grandTotal').textContent = data.grand_total;
            
            showNotification(data.message, 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error updating cart', 'error');
    });
}

function updateCartTotals() {
    let subtotal = 0;
    
    document.querySelectorAll('.cart-item').forEach(item => {
        const price = parseFloat(item.querySelector('.product-price').textContent.replace(',', ''));
        const quantity = parseInt(item.querySelector('.quantity-input').value);
        subtotal += price * quantity;
    });
    
    const shipping = 300;
    const tax = subtotal * 0.12;
    const grandTotal = subtotal + shipping + tax;
    
    document.getElementById('subtotal').textContent = subtotal.toFixed(2);
    document.getElementById('tax').textContent = tax.toFixed(2);
    document.getElementById('grandTotal').textContent = grandTotal.toFixed(2);
}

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