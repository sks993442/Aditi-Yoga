</main>

<!-- Footer -->
<footer class="footer pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            <!-- About Section -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-om text-primary"></i> <?= SITE_NAME ?>
                </h5>
                <p class="text-white-50">
                    Authentic yoga education for students, practitioners, and teachers. 
                    Learn from certified instructors and transform your practice.
                </p>
                <div class="social-links mt-3">
                    <a href="#" class="btn btn-outline-light btn-sm me-2"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm me-2"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm me-2"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm"><i class="fab fa-x-twitter"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?= SITE_URL ?>" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="<?= SITE_URL ?>/courses.php" class="text-white-50 text-decoration-none">Courses</a></li>
                    <li class="mb-2"><a href="<?= SITE_URL ?>/about.php" class="text-white-50 text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="<?= SITE_URL ?>/contact.php" class="text-white-50 text-decoration-none">Contact</a></li>
                </ul>
            </div>
            
            <!-- Resources -->
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-3">Resources</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?= SITE_URL ?>/practice-library.php" class="text-white-50 text-decoration-none">Practice Library</a></li>
                    <li class="mb-2"><a href="<?= SITE_URL ?>/exam-vault.php" class="text-white-50 text-decoration-none">Exam Vault</a></li>
                    <li class="mb-2"><a href="<?= SITE_URL ?>/therapy-hub.php" class="text-white-50 text-decoration-none">Therapy Hub</a></li>
                    <li class="mb-2"><a href="<?= SITE_URL ?>/events.php" class="text-white-50 text-decoration-none">Events</a></li>
                    <li class="mb-2"><a href="<?= SITE_URL ?>/forum.php" class="text-white-50 text-decoration-none">Community</a></li>
                </ul>
            </div>
            
            <!-- Support -->
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-3">Support</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?= SITE_URL ?>/faq.php" class="text-white-50 text-decoration-none">FAQ</a></li>
                    <li class="mb-2"><a href="<?= SITE_URL ?>/help.php" class="text-white-50 text-decoration-none">Help Center</a></li>
                    <li class="mb-2"><a href="<?= SITE_URL ?>/privacy.php" class="text-white-50 text-decoration-none">Privacy Policy</a></li>
                    <li class="mb-2"><a href="<?= SITE_URL ?>/terms.php" class="text-white-50 text-decoration-none">Terms of Use</a></li>
                    <li class="mb-2"><a href="<?= SITE_URL ?>/refund.php" class="text-white-50 text-decoration-none">Refund Policy</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-3">Contact Us</h5>
                <ul class="list-unstyled">
                    <li class="mb-2 text-white-50">
                        <i class="fas fa-envelope me-2"></i>
                        <?= SITE_EMAIL ?>
                    </li>
                    <li class="mb-2 text-white-50">
                        <i class="fas fa-phone me-2"></i>
                        +91 98765 43210
                    </li>
                    <li class="mb-2 text-white-50">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        New Delhi, India
                    </li>
                </ul>
                <div class="mt-3">
                    <h6 class="fw-bold mb-2">Newsletter</h6>
                    <form class="newsletter-form" id="newsletterForm">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Your email" required>
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <hr class="my-4 border-secondary">
        
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-white-50">
                    &copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0 text-white-50">
                    Made with <i class="fas fa-heart text-danger"></i> for Yoga Community
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery (optional, for easier AJAX) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Custom JS -->
<script src="<?= ASSETS_URL ?>/js/main.js"></script>

<script>
// Update cart count on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});

function updateCartCount() {
    fetch('<?= SITE_URL ?>/api/cart-count.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cart-count').textContent = data.count;
                const mobileCount = document.getElementById('mobile-cart-count');
                if (mobileCount) {
                    mobileCount.textContent = data.count;
                }
            }
        })
        .catch(error => console.error('Error:', error));
}

// Newsletter form submission
document.getElementById('newsletterForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const email = this.querySelector('input[type="email"]').value;
    
    fetch('<?= SITE_URL ?>/api/newsletter-subscribe.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ email: email })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Thank you for subscribing!');
            this.reset();
        } else {
            alert(data.message || 'Subscription failed. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
});
</script>

</body>
</html>
