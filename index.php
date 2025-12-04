<?php
require_once 'config/config.php';
require_once 'includes/auth.php';

// Fetch featured courses
$db = Database::getInstance()->getConnection();
$stmt = $db->query("
    SELECT c.*, cat.name as category_name 
    FROM courses c 
    LEFT JOIN categories cat ON c.category_id = cat.id 
    WHERE c.status = 'active' AND c.featured = 1 
    ORDER BY c.created_at DESC 
    LIMIT 6
");
$featuredCourses = $stmt->fetchAll();

$pageTitle = 'Home - ' . SITE_NAME;
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center text-center min-vh-75">
            <div class="col-lg-8 col-md-12">
                <h1 class="display-4 fw-bold mb-4">Transform Your Life Through Yoga</h1>
                <p class="lead mb-4">
                    Discover authentic yoga education from certified instructors. 
                    Learn asanas, pranayama, meditation, and prepare for professional certifications.
                </p>
                <div class="d-flex gap-3 flex-wrap justify-content-center">
                    <a href="courses.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-book-open me-2"></i>Explore Courses
                    </a>
                    <a href="practice-library.php" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-om me-2"></i>Practice Library
                    </a>
                </div>
                <div class="mt-4">
                    <div class="d-flex gap-4 flex-wrap justify-content-center">
                        <div>
                            <h3 class="fw-bold mb-0">500+</h3>
                            <small class="text-muted">Students</small>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0">50+</h3>
                            <small class="text-muted">Courses</small>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0">20+</h3>
                            <small class="text-muted">Instructors</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <a href="courses.php" class="text-decoration-none text-dark">
                    <div class="feature-card text-center p-4 bg-white rounded-3 h-100 shadow-sm">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-certificate fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Certified Programs</h5>
                        <p class="text-muted mb-0">YCB, UGC-NET, NIOS aligned courses</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="about.php" class="text-decoration-none text-dark">
                    <div class="feature-card text-center p-4 bg-white rounded-3 h-100 shadow-sm">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-users fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Expert Instructors</h5>
                        <p class="text-muted mb-0">Learn from experienced yoga teachers</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="therapy-hub.php" class="text-decoration-none text-dark">
                    <div class="feature-card text-center p-4 bg-white rounded-3 h-100 shadow-sm">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-book-medical fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Therapy Hub</h5>
                        <p class="text-muted mb-0">Therapeutic yoga for various conditions</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="exam-vault.php" class="text-decoration-none text-dark">
                    <div class="feature-card text-center p-4 bg-white rounded-3 h-100 shadow-sm">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-file-alt fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Exam Vault</h5>
                        <p class="text-muted mb-0">Previous papers & mock tests</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Courses Section -->
<section class="courses-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Featured Courses</h2>
            <p class="lead text-muted">Start your yoga journey with our most popular courses</p>
        </div>
        
        <div class="row g-4">
            <?php if (empty($featuredCourses)): ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-book fa-4x text-muted mb-3"></i>
                    <p class="text-muted">No courses available yet. Check back soon!</p>
                </div>
            <?php else: ?>
                <?php foreach ($featuredCourses as $course): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="course-card card h-100 shadow-sm border-0">
                        <div class="course-thumbnail position-relative">
                            <img src="<?= UPLOAD_URL ?>/courses/<?= $course['thumbnail'] ?? 'default-course.jpg' ?>" 
                                 class="card-img-top" alt="<?= htmlspecialchars($course['title']) ?>"
                                 onerror="this.src='<?= ASSETS_URL ?>/images/default-course.jpg'">
                                    <?php if ($course['price'] == 0): ?>
                                        <span class="badge bg-success position-absolute top-0 end-0 m-3">FREE</span>
                                    <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-primary-subtle text-primary"><?= htmlspecialchars($course['category_name'] ?? 'General') ?></span>
                                <span class="badge bg-secondary-subtle text-secondary"><?= ucfirst($course['level']) ?></span>
                            </div>
                            <h5 class="card-title fw-bold mb-2">
                                <a href="course-details.php?slug=<?= $course['slug'] ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($course['title']) ?>
                                </a>
                            </h5>
                            <p class="card-text text-muted small mb-3">
                                <?= htmlspecialchars(substr($course['description'] ?? '', 0, 100)) ?>...
                            </p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="rating">
                                        <?php 
                                        $rating = $course['rating'] ?? 0;
                                        for ($i = 1; $i <= 5; $i++): 
                                        ?>
                                            <i class="fas fa-star <?= $i <= $rating ? 'text-warning' : 'text-muted' ?>"></i>
                                        <?php endfor; ?>
                                        <small class="text-muted ms-1">(0)</small>
                                    </div>
                                    <div class="enrollments">
                                        <small class="text-muted">
                                            <i class="fas fa-users"></i> <?= $course['enrollment_count'] ?? 0 ?>
                                        </small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">
                                        <?php if ($course['price'] == 0): ?>
                                            <span class="h5 mb-0 text-success fw-bold">FREE</span>
                                        <?php else: ?>
                                            <span class="h5 mb-0 fw-bold"><?= formatPrice($course['price']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <a href="course-details.php?slug=<?= $course['slug'] ?>" class="btn btn-primary btn-sm">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="courses.php" class="btn btn-outline-primary btn-lg">
                View All Courses <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Explore by Category</h2>
            <p class="lead text-muted">Choose your path in yoga education</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <a href="courses.php?category=foundation-courses" class="text-decoration-none">
                    <div class="category-card card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-seedling fa-3x text-primary mb-3"></i>
                            <h4 class="fw-bold mb-2">Foundation Courses</h4>
                            <p class="text-muted">Start your yoga journey with basics</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6">
                <a href="courses.php?category=teacher-training" class="text-decoration-none">
                    <div class="category-card card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-chalkboard-teacher fa-3x text-primary mb-3"></i>
                            <h4 class="fw-bold mb-2">Teacher Training</h4>
                            <p class="text-muted">Become a certified yoga instructor</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6">
                <a href="courses.php?category=therapy-programs" class="text-decoration-none">
                    <div class="category-card card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-heartbeat fa-3x text-primary mb-3"></i>
                            <h4 class="fw-bold mb-2">Therapy Programs</h4>
                            <p class="text-muted">Therapeutic yoga for wellness</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6">
                <a href="courses.php?category=exam-preparation" class="text-decoration-none">
                    <div class="category-card card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                            <h4 class="fw-bold mb-2">Exam Preparation</h4>
                            <p class="text-muted">YCB, UGC-NET, NIOS prep courses</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6">
                <a href="practice-library.php" class="text-decoration-none">
                    <div class="category-card card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-book-reader fa-3x text-primary mb-3"></i>
                            <h4 class="fw-bold mb-2">Practice Library</h4>
                            <p class="text-muted">Asanas, Pranayama, Meditation</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6">
                <a href="exam-vault.php" class="text-decoration-none">
                    <div class="category-card card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-file-alt fa-3x text-primary mb-3"></i>
                            <h4 class="fw-bold mb-2">Exam Vault</h4>
                            <p class="text-muted">Previous papers & mock tests</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">What Our Students Say</h2>
            <p class="lead text-muted">Real experiences from our yoga community</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="rating mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text mb-4">"The foundation course helped me understand yoga from its roots. The instructors are knowledgeable and supportive."</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-user text-primary"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold user-name">Priya Sharma</h6>
                                <small class="text-muted">Foundation Student</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="rating mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text mb-4">"Excellent exam preparation materials. Cleared my YCB exam with flying colors thanks to the mock tests."</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-user text-primary"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold user-name">Rahul Verma</h6>
                                <small class="text-muted">YCB Aspirant</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="rating mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text mb-4">"The teacher training program transformed my practice. Now I'm confidently teaching my own classes."</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-user text-primary"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold user-name">Anjali Patel</h6>
                                <small class="text-muted">Certified Teacher</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-12 mb-4 mb-lg-0">
                <h2 class="display-5 fw-bold mb-3">Ready to Start Your Yoga Journey?</h2>
                <p class="lead mb-0">Join thousands of students learning authentic yoga online</p>
            </div>
            <div class="col-lg-4 col-md-12 text-lg-end">
                <a href="register.php" class="btn btn-light btn-lg px-5">
                    Get Started Now
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
