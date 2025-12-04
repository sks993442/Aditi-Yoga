<?php
require_once 'config/config.php';

$pageTitle = 'About Us - ' . SITE_NAME;
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header bg-gradient py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-white">
                <h1 class="display-4 fw-bold mb-3">About Aditi Yoga</h1>
                <p class="lead mb-0">Authentic yoga education for the modern world</p>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="fw-bold mb-4">Our Mission</h2>
                <p class="lead text-muted mb-4">
                    To make authentic yoga education accessible to everyone, preserving traditional wisdom 
                    while embracing modern teaching methods.
                </p>
                <p class="text-muted mb-4">
                    Aditi Yoga is committed to providing comprehensive yoga education that encompasses not just 
                    physical practices, but also the philosophical, therapeutic, and spiritual dimensions of yoga. 
                    We believe in empowering individuals to become skilled practitioners, teachers, and advocates 
                    of this ancient science.
                </p>
                <p class="text-muted">
                    Our platform bridges the gap between traditional yoga teachings and contemporary learning needs, 
                    offering courses aligned with national certifications (YCB, UGC-NET, NIOS) while maintaining 
                    the integrity of classical yoga traditions.
                </p>
            </div>
            <div class="col-lg-6">
                <img src="<?= ASSETS_URL ?>/images/about-mission.jpg" alt="Our Mission" 
                     class="img-fluid rounded-4 shadow-lg"
                     onerror="this.src='<?= ASSETS_URL ?>/images/placeholder.jpg'">
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-3">Our Core Values</h2>
                <p class="text-muted">The principles that guide everything we do</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body p-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-book-open fa-2x text-primary"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Authenticity</h5>
                        <p class="text-muted mb-0">
                            We honor traditional yoga teachings while making them relevant for today's learners.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-users fa-2x text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Accessibility</h5>
                        <p class="text-muted mb-0">
                            Quality yoga education should be available to everyone, regardless of location or background.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body p-4">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-certificate fa-2x text-warning"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Excellence</h5>
                        <p class="text-muted mb-0">
                            We maintain the highest standards in course content, instruction, and student support.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body p-4">
                        <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-heart fa-2x text-info"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Compassion</h5>
                        <p class="text-muted mb-0">
                            We create a supportive learning environment where every student feels valued and encouraged.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- What We Offer -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-3">What We Offer</h2>
                <p class="text-muted">Comprehensive yoga education for all levels</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-graduation-cap fa-2x text-primary"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="fw-bold mb-2">Certification Courses</h5>
                        <p class="text-muted mb-0">
                            YCB, UGC-NET, and NIOS aligned programs for professional certification.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-chalkboard-teacher fa-2x text-primary"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="fw-bold mb-2">Teacher Training</h5>
                        <p class="text-muted mb-0">
                            Comprehensive programs to become a certified yoga instructor.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-heartbeat fa-2x text-primary"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="fw-bold mb-2">Therapeutic Yoga</h5>
                        <p class="text-muted mb-0">
                            Specialized training in yoga therapy for various health conditions.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-book-reader fa-2x text-primary"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="fw-bold mb-2">Practice Library</h5>
                        <p class="text-muted mb-0">
                            Extensive collection of asanas, pranayama, and meditation techniques.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-file-alt fa-2x text-primary"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="fw-bold mb-2">Exam Preparation</h5>
                        <p class="text-muted mb-0">
                            Previous papers, mock tests, and comprehensive study materials.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="fw-bold mb-2">Community Support</h5>
                        <p class="text-muted mb-0">
                            Connect with fellow practitioners and experienced teachers.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h2 class="display-4 fw-bold mb-2">500+</h2>
                <p class="mb-0">Active Students</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h2 class="display-4 fw-bold mb-2">50+</h2>
                <p class="mb-0">Courses</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h2 class="display-4 fw-bold mb-2">20+</h2>
                <p class="mb-0">Expert Instructors</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h2 class="display-4 fw-bold mb-2">95%</h2>
                <p class="mb-0">Success Rate</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-4">Ready to Begin Your Yoga Journey?</h2>
                <p class="lead text-muted mb-4">Join thousands of students learning authentic yoga online</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="courses.php" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-book-open me-2"></i>Browse Courses
                    </a>
                    <a href="contact.php" class="btn btn-outline-primary btn-lg px-5">
                        <i class="fas fa-envelope me-2"></i>Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
