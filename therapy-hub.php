<?php
require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

// Fetch therapy conditions
$stmt = $db->query("SELECT * FROM therapy_conditions WHERE status = 'active' ORDER BY name");
$conditions = $stmt->fetchAll();

// Group by category
$groupedConditions = [];
foreach ($conditions as $condition) {
    $category = $condition['category'] ?? 'General';
    if (!isset($groupedConditions[$category])) {
        $groupedConditions[$category] = [];
    }
    $groupedConditions[$category][] = $condition;
}

$pageTitle = 'Therapy Hub - ' . SITE_NAME;
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header bg-gradient py-5" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-white">
                <h1 class="display-4 fw-bold mb-3">Yoga Therapy Hub</h1>
                <p class="lead mb-0">Therapeutic yoga practices for various health conditions</p>
            </div>
        </div>
    </div>
</section>

<!-- Important Notice -->
<section class="py-4 bg-warning bg-opacity-10 medical-disclaimer-section">
    <div class="container">
        <div class="alert alert-warning mb-0 border-0">
            <div class="d-flex align-items-start">
                <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                <div>
                    <h6 class="fw-bold mb-2">Medical Disclaimer</h6>
                    <p class="mb-0 small">
                        The information provided here is for educational purposes only and should not replace professional medical advice. 
                        Always consult with a qualified healthcare provider before starting any new exercise program, especially if you have 
                        existing health conditions.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Conditions by Category -->
<section class="py-5">
    <div class="container">
        <?php if (empty($groupedConditions)): ?>
            <div class="text-center py-5">
                <i class="fas fa-heartbeat fa-4x text-muted mb-3"></i>
                <h4>No therapy protocols available yet</h4>
                <p class="text-muted">Check back soon for therapeutic yoga practices</p>
            </div>
        <?php else: ?>
            <?php foreach ($groupedConditions as $category => $categoryConditions): ?>
            <div class="mb-5">
                <h2 class="fw-bold mb-4"><?= htmlspecialchars($category) ?></h2>
                
                <div class="row g-4">
                    <?php foreach ($categoryConditions as $condition): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <?php if ($condition['image_url']): ?>
                                <img src="<?= UPLOAD_URL ?>/therapy/<?= $condition['image_url'] ?>" 
                                     class="card-img-top" alt="<?= htmlspecialchars($condition['name']) ?>"
                                     style="height: 200px; object-fit: cover;"
                                     onerror="this.src='<?= ASSETS_URL ?>/images/default-therapy.jpg'">
                            <?php endif; ?>
                            
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3"><?= htmlspecialchars($condition['name']) ?></h5>
                                
                                <?php if ($condition['description']): ?>
                                    <p class="text-muted mb-3">
                                        <?= htmlspecialchars(substr($condition['description'], 0, 120)) ?>...
                                    </p>
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <h6 class="small fw-bold mb-2">Yoga Benefits:</h6>
                                    <p class="small text-muted mb-0">
                                        <?= htmlspecialchars(substr($condition['yoga_benefits'] ?? '', 0, 100)) ?>...
                                    </p>
                                </div>
                                
                                <a href="therapy-details.php?slug=<?= $condition['slug'] ?>" class="btn btn-outline-success w-100">
                                    View Protocol <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Common Conditions Quick Links -->
<section class="py-5 bg-light common-conditions-section">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-3">Common Conditions</h2>
                <p class="text-muted">Quick access to frequently searched conditions</p>
            </div>
        </div>
        
        <div class="row g-3">
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="therapy-details.php?slug=back-pain" class="btn btn-outline-success w-100 py-3">
                    <i class="fas fa-user-injured me-2"></i>Back Pain
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="therapy-details.php?slug=anxiety" class="btn btn-outline-success w-100 py-3">
                    <i class="fas fa-brain me-2"></i>Anxiety
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="therapy-details.php?slug=diabetes" class="btn btn-outline-success w-100 py-3">
                    <i class="fas fa-heartbeat me-2"></i>Diabetes
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="therapy-details.php?slug=insomnia" class="btn btn-outline-success w-100 py-3">
                    <i class="fas fa-moon me-2"></i>Insomnia
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="therapy-details.php?slug=hypertension" class="btn btn-outline-success w-100 py-3">
                    <i class="fas fa-heart me-2"></i>Hypertension
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="therapy-details.php?slug=arthritis" class="btn btn-outline-success w-100 py-3">
                    <i class="fas fa-bone me-2"></i>Arthritis
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="therapy-details.php?slug=depression" class="btn btn-outline-success w-100 py-3">
                    <i class="fas fa-sad-tear me-2"></i>Depression
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="therapy-details.php?slug=pregnancy" class="btn btn-outline-success w-100 py-3">
                    <i class="fas fa-baby me-2"></i>Pregnancy
                </a>
            </div>
        </div>
    </div>
</section>

<!-- How Yoga Therapy Works -->
<section class="py-5 how-it-works-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-3">How Yoga Therapy Works</h2>
                <p class="text-muted">Understanding the therapeutic benefits of yoga</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4 text-center">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-user-md fa-2x text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Personalized Approach</h5>
                        <p class="text-muted mb-0">
                            Each condition requires specific asanas, pranayama, and meditation techniques tailored to individual needs.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4 text-center">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-shield-alt fa-2x text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Safe Practice</h5>
                        <p class="text-muted mb-0">
                            All protocols include contraindications and safety guidelines to ensure safe practice.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4 text-center">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-chart-line fa-2x text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Progressive Results</h5>
                        <p class="text-muted mb-0">
                            Regular practice leads to gradual improvement in symptoms and overall well-being.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5 bg-success text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <h2 class="fw-bold mb-3">Want Professional Guidance?</h2>
                <p class="lead mb-0">Enroll in our therapeutic yoga courses for comprehensive training</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="courses.php?category=therapy-programs" class="btn btn-light btn-lg px-5">
                    View Courses
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
