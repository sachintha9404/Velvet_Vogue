<?php include 'header.php'; ?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-center">Frequently Asked Questions</h1>
                <p class="lead text-center text-muted">Find answers to common questions about our products and services</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    <!-- Shipping FAQs -->
                    <h3 class="mb-4 text-primary"><i class="fas fa-shipping-fast me-2"></i>Shipping & Delivery</h3>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How long does delivery take?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Standard delivery takes 3-5 business days within Sri Lanka. Express delivery is available for Colombo areas with 1-2 business days delivery time.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Do you offer free shipping?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! We offer free shipping on all orders over Rs. 15,000. For orders below this amount, standard shipping charges apply.
                            </div>
                        </div>
                    </div>

                    <!-- Returns & Exchanges FAQs -->
                    <h3 class="mb-4 mt-5 text-primary"><i class="fas fa-undo-alt me-2"></i>Returns & Exchanges</h3>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                What is your return policy?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We offer a 7-day return policy from the date of delivery. Items must be unworn, unwashed, and with original tags attached. Return shipping is free for defective items.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                How do I exchange an item?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Contact our customer service within 7 days of delivery. We'll guide you through the exchange process. Exchanges are subject to stock availability.
                            </div>
                        </div>
                    </div>

                    <!-- Product & Sizing FAQs -->
                    <h3 class="mb-4 mt-5 text-primary"><i class="fas fa-tshirt me-2"></i>Product & Sizing</h3>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                How do I know what size to order?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Check our detailed size guide on each product page. You can also contact our customer service for personalized sizing recommendations.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                Are your products true to size?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, our products are generally true to size. However, we recommend checking the specific size chart for each item as fit may vary between styles.
                            </div>
                        </div>
                    </div>

                    <!-- Payment & Security FAQs -->
                    <h3 class="mb-4 mt-5 text-primary"><i class="fas fa-credit-card me-2"></i>Payment & Security</h3>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                                What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We accept all major credit/debit cards, bank transfers, and cash on delivery (within Sri Lanka). All online payments are secured with SSL encryption.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Still Have Questions -->
                <div class="card mt-5 border-0 bg-light">
                    <div class="card-body text-center p-5">
                        <h4 class="mb-3">Still have questions?</h4>
                        <p class="text-muted mb-4">Can't find the answer you're looking for? Please contact our friendly team.</p>
                        <a href="contact.php" class="btn btn-primary">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>