<?php
require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

// Fetch asanas
$asanasStmt = $db->query("SELECT * FROM asanas WHERE status = 'active' ORDER BY name_english LIMIT 12");
$asanas = $asanasStmt->fetchAll();

// Fetch pranayama
$pranayamaStmt = $db->query("SELECT * FROM pranayama WHERE status = 'active' ORDER BY name_english LIMIT 8");
$pranayamas = $pranayamaStmt->fetchAll();

// Fetch meditation
$meditationStmt = $db->query("SELECT * FROM meditation WHERE status = 'active' ORDER BY title LIMIT 8");
$meditations = $meditationStmt->fetchAll();

$pageTitle = 'Practice Library - ' . SITE_NAME;
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header bg-gradient py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-white">
                <h1 class="display-4 fw-bold mb-3">Practice Library</h1>
                <p class="lead mb-0">Explore asanas, pranayama, and meditation techniques</p>
            </div>
        </div>
    </div>
</section>

<!-- Navigation Tabs -->
<section class="py-4 bg-light">
    <div class="container">
        <ul class="nav nav-pills justify-content-center" id="practiceTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="asanas-tab" data-bs-toggle="pill" data-bs-target="#asanas" type="button">
                    <i class="fas fa-user me-2"></i>Asanas
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pranayama-tab" data-bs-toggle="pill" data-bs-target="#pranayama" type="button">
                    <i class="fas fa-wind me-2"></i>Pranayama
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="meditation-tab" data-bs-toggle="pill" data-bs-target="#meditation" type="button">
                    <i class="fas fa-spa me-2"></i>Meditation
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="sequences-tab" data-bs-toggle="pill" data-bs-target="#sequences" type="button">
                    <i class="fas fa-list me-2"></i>Sequences
                </button>
            </li>
        </ul>
    </div>
</section>

<!-- Tab Content -->
<section class="py-5">
    <div class="container">
        <div class="tab-content" id="practiceTabContent">
            <!-- Asanas Tab -->
            <div class="tab-pane fade show active" id="asanas" role="tabpanel">
                <div class="row mb-4">
                    <div class="col-12">
                        <h2 class="fw-bold mb-3">Yoga Asanas</h2>
                        <p class="text-muted">Learn proper techniques for various yoga poses</p>
                    </div>
                </div>
                
                <div class="row g-4">
                    <?php if (empty($asanas)): ?>
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-user fa-4x text-muted mb-3"></i>
                            <p class="text-muted">No asanas available yet</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($asanas as $asana): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="position-relative">
                                    <img src="<?= UPLOAD_URL ?>/asanas/<?= $asana['image_url'] ?? 'default-asana.jpg' ?>" 
                                         class="card-img-top" alt="<?= htmlspecialchars($asana['name_english']) ?>"
                                         style="height: 200px; object-fit: cover;"
                                         onerror="this.src='<?= ASSETS_URL ?>/images/default-asana.jpg'">
                                    <span class="badge bg-primary position-absolute top-0 end-0 m-2">
                                        <?= ucfirst($asana['level']) ?>
                                    </span>
                                </div>
                                <div class="card-body">
                                    <h6 class="fw-bold mb-1"><?= htmlspecialchars($asana['name_english']) ?></h6>
                                    <p class="text-muted small mb-2"><?= htmlspecialchars($asana['name_sanskrit'] ?? '') ?></p>
                                    <p class="card-text small text-muted">
                                        <?= htmlspecialchars(substr($asana['description'] ?? '', 0, 80)) ?>...
                                    </p>
                                    <a href="asana-details.php?slug=<?= $asana['slug'] ?>" class="btn btn-outline-primary btn-sm w-100">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($asanas)): ?>
                <div class="text-center mt-5">
                    <a href="asanas.php" class="btn btn-primary btn-lg">
                        View All Asanas <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Pranayama Tab -->
            <div class="tab-pane fade" id="pranayama" role="tabpanel">
                <div class="row mb-4">
                    <div class="col-12">
                        <h2 class="fw-bold mb-3">Pranayama Techniques</h2>
                        <p class="text-muted">Master the art of breath control</p>
                    </div>
                </div>
                
                <div class="row g-4">
                    <?php if (empty($pranayamas)): ?>
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-wind fa-4x text-muted mb-3"></i>
                            <p class="text-muted">No pranayama techniques available yet</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($pranayamas as $prana): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-start mb-3">
                                        <div class="bg-primary bg-opacity-10 rounded-3 p-3 me-3">
                                            <i class="fas fa-wind fa-2x text-primary"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($prana['name_english']) ?></h5>
                                            <p class="text-muted small mb-0"><?= htmlspecialchars($prana['name_sanskrit'] ?? '') ?></p>
                                        </div>
                                    </div>
                                    <p class="card-text text-muted mb-3">
                                        <?= htmlspecialchars(substr($prana['description'] ?? '', 0, 120)) ?>...
                                    </p>
                                    <div class="text-end">
                                        <a href="pranayama-details.php?slug=<?= $prana['slug'] ?>" class="btn btn-outline-primary btn-sm">
                                            Learn More
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($pranayamas)): ?>
                <div class="text-center mt-5">
                    <a href="pranayama.php" class="btn btn-primary btn-lg">
                        View All Techniques <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Meditation Tab -->
            <div class="tab-pane fade" id="meditation" role="tabpanel">
                <div class="row mb-4">
                    <div class="col-12">
                        <h2 class="fw-bold mb-3">Meditation Practices</h2>
                        <p class="text-muted">Guided meditations for inner peace</p>
                    </div>
                </div>
                
                <div class="row g-4">
                    <?php if (empty($meditations)): ?>
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-spa fa-4x text-muted mb-3"></i>
                            <p class="text-muted">No meditation practices available yet</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($meditations as $meditation): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-start mb-3">
                                        <div class="bg-success bg-opacity-10 rounded-3 p-3 me-3">
                                            <i class="fas fa-spa fa-2x text-success"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($meditation['title']) ?></h5>
                                            <p class="text-muted small mb-0">
                                                <i class="fas fa-clock"></i> <?= $meditation['duration_minutes'] ?? 10 ?> minutes
                                            </p>
                                        </div>
                                    </div>
                                    <p class="card-text text-muted mb-3">
                                        <?= htmlspecialchars(substr($meditation['description'] ?? '', 0, 120)) ?>...
                                    </p>
                                    <div class="text-end">
                                        <a href="meditation-details.php?slug=<?= $meditation['slug'] ?>" class="btn btn-outline-success btn-sm">
                                            Start Practice
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($meditations)): ?>
                <div class="text-center mt-5">
                    <a href="meditation.php" class="btn btn-success btn-lg">
                        View All Meditations <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Sequences Tab -->
            <div class="tab-pane fade" id="sequences" role="tabpanel">
                <div class="row mb-4">
                    <div class="col-12">
                        <h2 class="fw-bold mb-3">Yoga Sequences</h2>
                        <p class="text-muted">Complete practice sequences for specific goals</p>
                    </div>
                </div>
                
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3">Morning Energizer</h5>
                                <p class="text-muted mb-3">Start your day with this energizing sequence</p>
                                <div class="mb-3">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>20 minutes
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-signal me-1"></i>Beginner
                                    </small>
                                </div>
                                <a href="sequence-details.php?id=1" class="btn btn-outline-primary btn-sm w-100">
                                    View Sequence
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3">Stress Relief</h5>
                                <p class="text-muted mb-3">Calm your mind and release tension</p>
                                <div class="mb-3">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>30 minutes
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-signal me-1"></i>All Levels
                                    </small>
                                </div>
                                <a href="sequence-details.php?id=2" class="btn btn-outline-primary btn-sm w-100">
                                    View Sequence
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3">Back Care</h5>
                                <p class="text-muted mb-3">Strengthen and stretch your back</p>
                                <div class="mb-3">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>25 minutes
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-signal me-1"></i>Intermediate
                                    </small>
                                </div>
                                <a href="sequence-details.php?id=3" class="btn btn-outline-primary btn-sm w-100">
                                    View Sequence
                                </a>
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
            <div class="col-lg-8 mb-4 mb-lg-0">
                <h2 class="fw-bold mb-3">Want to Learn More?</h2>
                <p class="lead mb-0">Enroll in our comprehensive courses for detailed instruction</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="courses.php" class="btn btn-light btn-lg px-5">
                    Browse Courses
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
