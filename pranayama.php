<?php
require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

// Get search filter
$search = $_GET['search'] ?? '';

// Build query
$where = "status = 'active'";
$params = [];

if ($search) {
    $where .= " AND (name_english LIKE ? OR name_sanskrit LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// Fetch pranayama techniques
$stmt = $db->prepare("SELECT * FROM pranayama WHERE $where ORDER BY name_english ASC");
$stmt->execute($params);
$pranayamas = $stmt->fetchAll();

$pageTitle = 'Pranayama - ' . SITE_NAME;
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header bg-gradient py-5" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-white">
                <h1 class="display-4 fw-bold mb-3">Pranayama</h1>
                <p class="lead mb-0">Master the art of breath control and energy regulation</p>
            </div>
        </div>
    </div>
</section>

<!-- Search Bar -->
<section class="py-4 bg-light">
    <div class="container">
        <form method="GET" action="pranayama.php" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" 
                       placeholder="Search pranayama techniques..." 
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>Search
                </button>
            </div>
        </form>
        
        <?php if ($search): ?>
            <div class="mt-3">
                <a href="pranayama.php" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-times me-1"></i>Clear Search
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Pranayama Grid -->
<section class="py-5">
    <div class="container">
        <?php if (empty($pranayamas)): ?>
            <div class="text-center py-5">
                <i class="fas fa-wind fa-4x text-muted mb-3"></i>
                <h4>No pranayama techniques found</h4>
                <p class="text-muted">Try adjusting your search terms</p>
            </div>
        <?php else: ?>
            <div class="row mb-4">
                <div class="col-12">
                    <p class="text-muted">Found <?= count($pranayamas) ?> technique<?= count($pranayamas) !== 1 ? 's' : '' ?></p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php foreach ($pranayamas as $pranayama): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 pranayama-card">
                        <div class="card-body p-4">
                            <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 80px; height: 80px;">
                                <i class="fas fa-wind fa-2x text-info"></i>
                            </div>
                            
                            <h5 class="card-title fw-bold mb-2"><?= htmlspecialchars($pranayama['name_english']) ?></h5>
                            
                            <?php if ($pranayama['name_sanskrit']): ?>
                                <p class="text-muted small mb-3">
                                    <em><?= htmlspecialchars($pranayama['name_sanskrit']) ?></em>
                                </p>
                            <?php endif; ?>
                            
                            <?php if ($pranayama['description']): ?>
                                <p class="card-text text-muted">
                                    <?= htmlspecialchars(substr($pranayama['description'], 0, 120)) ?>
                                    <?= strlen($pranayama['description']) > 120 ? '...' : '' ?>
                                </p>
                            <?php endif; ?>
                            
                            <div class="d-flex gap-2 mt-auto">
                                <button class="btn btn-primary btn-sm flex-fill" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#pranayamaModal<?= $pranayama['id'] ?>">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </button>
                                <?php if ($pranayama['audio_url']): ?>
                                    <a href="<?= htmlspecialchars($pranayama['audio_url']) ?>" 
                                       class="btn btn-outline-primary btn-sm" 
                                       target="_blank">
                                        <i class="fas fa-volume-up"></i>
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

<!-- Pranayama Detail Modals -->
<?php foreach ($pranayamas as $pranayama): ?>
<div class="modal fade" id="pranayamaModal<?= $pranayama['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-info bg-opacity-10">
                <div>
                    <h5 class="modal-title fw-bold"><?= htmlspecialchars($pranayama['name_english']) ?></h5>
                    <?php if ($pranayama['name_sanskrit']): ?>
                        <p class="text-muted small mb-0"><em><?= htmlspecialchars($pranayama['name_sanskrit']) ?></em></p>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width: 100px; height: 100px;">
                        <i class="fas fa-wind fa-3x text-info"></i>
                    </div>
                </div>
                
                <?php if ($pranayama['description']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold">Description</h6>
                        <p><?= nl2br(htmlspecialchars($pranayama['description'])) ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if ($pranayama['benefits']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold text-success">
                            <i class="fas fa-check-circle me-2"></i>Benefits
                        </h6>
                        <p><?= nl2br(htmlspecialchars($pranayama['benefits'])) ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if ($pranayama['instructions']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold text-primary">
                            <i class="fas fa-list-ol me-2"></i>How to Practice
                        </h6>
                        <p><?= nl2br(htmlspecialchars($pranayama['instructions'])) ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if ($pranayama['audio_url']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold">Audio Guide</h6>
                        <a href="<?= htmlspecialchars($pranayama['audio_url']) ?>" 
                           class="btn btn-info" 
                           target="_blank">
                            <i class="fas fa-volume-up me-2"></i>Listen to Audio Guide
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Info Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="fw-bold mb-3">The Power of Pranayama</h2>
                <p class="text-muted">Control your breath, control your life</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-brain fa-2x text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Mental Clarity</h5>
                    <p class="text-muted">Enhance focus and concentration</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-lungs fa-2x text-success"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Respiratory Health</h5>
                    <p class="text-muted">Improve lung capacity and function</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-bolt fa-2x text-warning"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Energy Balance</h5>
                    <p class="text-muted">Regulate prana flow in the body</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-heart fa-2x text-info"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Stress Relief</h5>
                    <p class="text-muted">Calm the nervous system naturally</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Practice Tips -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4 text-center">Practice Guidelines</h3>
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>Practice on empty stomach:</strong> Wait at least 3-4 hours after a meal
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>Choose a quiet space:</strong> Find a peaceful environment free from distractions
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>Sit comfortably:</strong> Use a stable seated position with spine erect
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>Start slowly:</strong> Begin with simple techniques and gradually progress
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>Be consistent:</strong> Regular practice yields better results
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                                <strong>Consult a teacher:</strong> Learn proper techniques from a qualified instructor
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.pranayama-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.pranayama-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
</style>

<?php include 'includes/footer.php'; ?>
