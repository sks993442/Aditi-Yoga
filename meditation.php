<?php
require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

// Get filters
$search = $_GET['search'] ?? '';
$duration = $_GET['duration'] ?? '';

// Build query
$where = "status = 'active'";
$params = [];

if ($search) {
    $where .= " AND (title LIKE ? OR description LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

if ($duration) {
    if ($duration === 'short') {
        $where .= " AND duration_minutes <= 10";
    } elseif ($duration === 'medium') {
        $where .= " AND duration_minutes > 10 AND duration_minutes <= 20";
    } elseif ($duration === 'long') {
        $where .= " AND duration_minutes > 20";
    }
}

// Fetch meditation sessions
$stmt = $db->prepare("SELECT * FROM meditation WHERE $where ORDER BY title ASC");
$stmt->execute($params);
$meditations = $stmt->fetchAll();

$pageTitle = 'Meditation - ' . SITE_NAME;
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header bg-gradient py-5" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-white">
                <h1 class="display-4 fw-bold mb-3">Meditation</h1>
                <p class="lead mb-0">Find inner peace through guided meditation practices</p>
            </div>
        </div>
    </div>
</section>

<!-- Search and Filters -->
<section class="py-4 bg-light">
    <div class="container">
        <form method="GET" action="meditation.php" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" 
                       placeholder="Search meditation sessions..." 
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-4">
                <select name="duration" class="form-select">
                    <option value="">All Durations</option>
                    <option value="short" <?= $duration === 'short' ? 'selected' : '' ?>>Short (≤10 min)</option>
                    <option value="medium" <?= $duration === 'medium' ? 'selected' : '' ?>>Medium (10-20 min)</option>
                    <option value="long" <?= $duration === 'long' ? 'selected' : '' ?>>Long (>20 min)</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>Search
                </button>
            </div>
        </form>
        
        <?php if ($search || $duration): ?>
            <div class="mt-3">
                <a href="meditation.php" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-times me-1"></i>Clear Filters
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Meditation Grid -->
<section class="py-5">
    <div class="container">
        <?php if (empty($meditations)): ?>
            <div class="text-center py-5">
                <i class="fas fa-spa fa-4x text-muted mb-3"></i>
                <h4>No meditation sessions found</h4>
                <p class="text-muted">Try adjusting your filters or search terms</p>
            </div>
        <?php else: ?>
            <div class="row mb-4">
                <div class="col-12">
                    <p class="text-muted">Found <?= count($meditations) ?> session<?= count($meditations) !== 1 ? 's' : '' ?></p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php foreach ($meditations as $meditation): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 meditation-card">
                        <div class="card-body p-4">
                            <div class="bg-purple bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 80px; height: 80px; background-color: rgba(138, 43, 226, 0.1) !important;">
                                <i class="fas fa-spa fa-2x" style="color: #8a2be2;"></i>
                            </div>
                            
                            <h5 class="card-title fw-bold mb-3"><?= htmlspecialchars($meditation['title']) ?></h5>
                            
                            <?php if ($meditation['duration_minutes']): ?>
                                <div class="mb-3">
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-clock me-1"></i><?= $meditation['duration_minutes'] ?> minutes
                                    </span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($meditation['description']): ?>
                                <p class="card-text text-muted">
                                    <?= htmlspecialchars(substr($meditation['description'], 0, 120)) ?>
                                    <?= strlen($meditation['description']) > 120 ? '...' : '' ?>
                                </p>
                            <?php endif; ?>
                            
                            <div class="d-flex gap-2 mt-auto">
                                <button class="btn btn-primary btn-sm flex-fill" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#meditationModal<?= $meditation['id'] ?>">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </button>
                                <?php if ($meditation['audio_url']): ?>
                                    <a href="<?= htmlspecialchars($meditation['audio_url']) ?>" 
                                       class="btn btn-outline-primary btn-sm" 
                                       target="_blank">
                                        <i class="fas fa-play"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Meditation Detail Modals -->
<?php foreach ($meditations as $meditation): ?>
<div class="modal fade" id="meditationModal<?= $meditation['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background-color: rgba(138, 43, 226, 0.1);">
                <div>
                    <h5 class="modal-title fw-bold"><?= htmlspecialchars($meditation['title']) ?></h5>
                    <?php if ($meditation['duration_minutes']): ?>
                        <p class="text-muted small mb-0">
                            <i class="fas fa-clock me-1"></i><?= $meditation['duration_minutes'] ?> minutes
                        </p>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width: 100px; height: 100px; background-color: rgba(138, 43, 226, 0.1);">
                        <i class="fas fa-spa fa-3x" style="color: #8a2be2;"></i>
                    </div>
                </div>
                
                <?php if ($meditation['description']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold">About This Meditation</h6>
                        <p><?= nl2br(htmlspecialchars($meditation['description'])) ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if ($meditation['script']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold text-primary">
                            <i class="fas fa-book-open me-2"></i>Meditation Script
                        </h6>
                        <div class="bg-light p-3 rounded">
                            <p class="mb-0" style="white-space: pre-line;"><?= htmlspecialchars($meditation['script']) ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if ($meditation['audio_url']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold">Guided Audio</h6>
                        <a href="<?= htmlspecialchars($meditation['audio_url']) ?>" 
                           class="btn btn-success" 
                           target="_blank">
                            <i class="fas fa-play me-2"></i>Play Guided Meditation
                        </a>
                    </div>
                <?php endif; ?>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Tip:</strong> Find a quiet, comfortable space where you won't be disturbed. 
                    Sit or lie down in a relaxed position and follow the guidance.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Benefits Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="fw-bold mb-3">Benefits of Meditation</h2>
                <p class="text-muted">Transform your mind, body, and spirit</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-brain fa-2x text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Mental Peace</h5>
                    <p class="text-muted">Reduce stress and anxiety naturally</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-smile fa-2x text-success"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Emotional Balance</h5>
                    <p class="text-muted">Cultivate positive emotions and resilience</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-lightbulb fa-2x text-warning"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Enhanced Focus</h5>
                    <p class="text-muted">Improve concentration and awareness</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-moon fa-2x text-info"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Better Sleep</h5>
                    <p class="text-muted">Achieve deeper, more restful sleep</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Getting Started -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4 text-center">Getting Started with Meditation</h3>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <strong>1</strong>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="fw-bold">Choose Your Time</h6>
                                        <p class="text-muted small mb-0">Early morning or evening works best for most people</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <strong>2</strong>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="fw-bold">Find Your Space</h6>
                                        <p class="text-muted small mb-0">A quiet, comfortable area free from distractions</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <strong>3</strong>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="fw-bold">Start Small</h6>
                                        <p class="text-muted small mb-0">Begin with 5-10 minutes and gradually increase</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <strong>4</strong>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="fw-bold">Be Consistent</h6>
                                        <p class="text-muted small mb-0">Daily practice brings the best results</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-4 mb-lg-0 text-white">
                <h2 class="fw-bold mb-3">Want to Deepen Your Practice?</h2>
                <p class="lead mb-0">Explore our meditation courses and workshops</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="courses.php" class="btn btn-light btn-lg px-5">
                    View Courses
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.meditation-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.meditation-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
</style>

<?php include 'includes/footer.php'; ?>
