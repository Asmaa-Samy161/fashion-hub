<?php
require_once 'config.php';
include 'includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-md-6">
            <h2>Contact Us</h2>
            <p><i class="fas fa-map-marker-alt me-2"></i> Cairo, Egypt</p>
            <p><i class="fas fa-phone me-2"></i> +20 123 456 789</p>
            <p><i class="fas fa-envelope me-2"></i> info@fashionhub.com</p>
            <p><i class="fas fa-clock me-2"></i> Sun-Thu: 9AM - 6PM</p>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Send a Message</h5>
                    <form>
                        <div class="mb-3"><input type="text" class="form-control" placeholder="Your Name"></div>
                        <div class="mb-3"><input type="email" class="form-control" placeholder="Your Email"></div>
                        <div class="mb-3"><textarea class="form-control" rows="5" placeholder="Your Message"></textarea></div>
                        <button class="btn btn-pink w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>