<?php include 'header.php'; ?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-center">Our Collection</h1>
                <p class="lead text-center text-muted">Discover our premium fashion collection</p>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Filters</h5>
                        
                        <!-- Category Filter -->
                        <div class="mb-4">
                            <h6 class="mb-3">Category</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="cat-all" checked>
                                <label class="form-check-label" for="cat-all">All Categories</label>
                            </div>
                            <?php
                            $categories = $conn->query("SELECT * FROM category");
                            while($cat = $categories->fetch_assoc()) {
                                echo '
                                <div class="form-check mb-2">
                                    <input class="form-check-input category-filter" type="checkbox" value="'.$cat['Category_ID'].'" id="cat-'.$cat['Category_ID'].'">
                                    <label class="form-check-label" for="cat-'.$cat['Category_ID'].'">'.$cat['Category_Name'].'</label>
                                </div>';
                            }
                            ?>
                        </div>
                        
                        <!-- Price Filter -->
                        <div class="mb-4">
                            <h6 class="mb-3">Price Range</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input price-filter" type="radio" name="priceRange" id="price-all" checked>
                                <label class="form-check-label" for="price-all">All Prices</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input price-filter" type="radio" name="priceRange" id="price-1" value="0-5000">
                                <label class="form-check-label" for="price-1">Under Rs. 5,000</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input price-filter" type="radio" name="priceRange" id="price-2" value="5000-10000">
                                <label class="form-check-label" for="price-2">Rs. 5,000 - 10,000</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input price-filter" type="radio" name="priceRange" id="price-3" value="10000-20000">
                                <label class="form-check-label" for="price-3">Rs. 10,000 - 20,000</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input price-filter" type="radio" name="priceRange" id="price-4" value="20000-999999">
                                <label class="form-check-label" for="price-4">Over Rs. 20,000</label>
                            </div>
                        </div>
                        
                        <button class="btn btn-primary w-100" onclick="applyFilters()">Apply Filters</button>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="text-muted" id="productCount">
                            <?php
                            $count_query = "SELECT COUNT(*) as total FROM product";
                            $count_result = $conn->query($count_query);
                            $total_products = $count_result->fetch_assoc()['total'];
                            echo "Showing {$total_products} products";
                            ?>
                        </span>
                    </div>
                    <div class="d-flex align-items-center">
                        <label class="me-2 mb-0">Sort by:</label>
                        <select class="form-select" style="width: auto;" onchange="sortProducts(this.value)">
                            <option value="newest">Newest First</option>
                            <option value="price_low">Price: Low to High</option>
                            <option value="price_high">Price: High to Low</option>
                            <option value="name">Product Name</option>
                        </select>
                    </div>
                </div>

                <div class="row g-4" id="productsContainer">
                    <?php
                    $product_query = "SELECT p.*, c.Category_Name FROM product p 
                                     JOIN category c ON p.Category_ID = c.Category_ID 
                                     ORDER BY p.Created_Date DESC";
                    $product_result = $conn->query($product_query);
                    
                    if($product_result->num_rows > 0) {
                        while ($product = $product_result->fetch_assoc()) {
                            echo '
                            <div class="col-md-6 col-lg-4 fade-in-up">
                                <div class="card product-card h-100 border-0 shadow-sm">
                                    <div class="position-relative">
                                        <img src="images/' . $product['Image'] . '" class="card-img-top product-img" alt="' . $product['Product_Name'] . '" style="height: 250px; object-fit: cover;">
                                        <div class="product-badge">
                                            <span class="badge bg-danger">New</span>
                                        </div>
                                        <div class="product-actions position-absolute top-0 end-0 p-2">
                                            <button class="btn btn-light btn-sm rounded-circle me-1">
                                                <i class="fas fa-heart"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title">' . $product['Product_Name'] . '</h6>
                                        <p class="card-text text-muted small mb-2">' . $product['Category_Name'] . '</p>
                                        <p class="card-text text-muted small flex-grow-1">' . substr($product['Description'], 0, 80) . '...</p>
                                        <div class="mt-auto">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="product-price fw-bold text-primary">Rs. ' . number_format($product['Price'], 2) . '</span>
                                                <button class="btn btn-outline-primary btn-sm add-to-cart" data-id="' . $product['Product_ID'] . '">
                                                    <i class="fas fa-shopping-cart me-1"></i> Add
                                                </button>
                                            </div>
                                            <a href="product_details.php?id=' . $product['Product_ID'] . '" class="btn btn-link btn-sm p-0 mt-2 text-decoration-none">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                        }
                    } else {
                        echo '<div class="col-12 text-center"><p>No products found.</p></div>';
                    }
                    ?>
                </div>

                <!-- Pagination -->
                <nav aria-label="Product pagination" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
function applyFilters() {
    const selectedCategories = [];
    document.querySelectorAll('.category-filter:checked').forEach(checkbox => {
        selectedCategories.push(checkbox.value);
    });
    
    const priceRange = document.querySelector('.price-filter:checked').value;
    
    // Show loading state
    document.getElementById('productsContainer').innerHTML = '<div class="col-12 text-center"><div class="spinner-border text-primary" role="status"></div></div>';
    
    // Simulate API call (replace with actual AJAX call)
    setTimeout(() => {
        alert('Filters applied: Categories=' + selectedCategories.join(',') + ', Price=' + priceRange);
        // In real implementation, you would fetch filtered products via AJAX
    }, 1000);
}

function sortProducts(sortBy) {
    // Show loading state
    document.getElementById('productsContainer').innerHTML = '<div class="col-12 text-center"><div class="spinner-border text-primary" role="status"></div></div>';
    
    // Simulate API call (replace with actual AJAX call)
    setTimeout(() => {
        alert('Sorting by: ' + sortBy);
        // In real implementation, you would fetch sorted products via AJAX
    }, 1000);
}
</script>