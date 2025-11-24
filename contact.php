<?php 
// Include header and start session
include 'header.php'; 

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);
    
    // Get customer ID if logged in, otherwise set to NULL
    $customer_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
    
    // Insert feedback into database
    $sql = "INSERT INTO feedback (customer_id, name, email, subject, message, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $customer_id, $name, $email, $subject, $message);
    
    if($stmt->execute()) {
        $success = "Thank you for your message! We'll get back to you within 24 hours.";
    } else {
        $error = "Sorry, there was an error sending your message. Please try again.";
    }
    
    $stmt->close();
}
?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-center">Contact Us</h1>
                <p class="lead text-center text-muted">We'd love to hear from you</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <?php if(isset($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" id="name" name="name" 
                                               value="<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>" 
                                               required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''; ?>" 
                                               required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject *</label>
                                <input type="text" class="form-control" id="subject" name="subject" required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="message" class="form-label">Message *</label>
                                <textarea class="form-control" id="message" name="message" rows="5" 
                                          placeholder="Please share your feedback, questions, or concerns..." required></textarea>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="row mt-5">
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon mx-auto mb-3">
                    <i class="fas fa-map-marker-alt fa-2x text-primary"></i>
                </div>
                <h5>Visit Our Store</h5>
                <p class="text-muted">123 Fashion Street<br>Colombo 01, Sri Lanka</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon mx-auto mb-3">
                    <i class="fas fa-phone fa-2x text-primary"></i>
                </div>
                <h5>Call Us</h5>
                <p class="text-muted">+94 11 234 5678<br>Mon - Sat, 9:00 AM - 6:00 PM</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon mx-auto mb-3">
                    <i class="fas fa-envelope fa-2x text-primary"></i>
                </div>
                <h5>Email Us</h5>
                <p class="text-muted">info@velvetvogue.lk<br>support@velvetvogue.lk</p>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3 class="text-center mb-4">Find Us</h3>
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.798511757687!2d79.85237541532638!3d6.927038295003794!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2591c2c5c1c0d%3A0x5f2e2e5e2e5e2e5e!2sColombo%2C%20Sri%20Lanka!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus" 
                            style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>