<?php
require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

// Get filters
$category = $_GET['category'] ?? '';
$level = $_GET['level'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where = "status = 'active'";
$params = [];

if ($category) {
    $where .= " AND category = ?";
    $params[] = $category;
}

if ($level) {
    $where .= " AND level = ?";
    $params[] = $level;
}

if ($search) {
    $where .= " AND (name_english LIKE ? OR name_sanskrit LIKE ? OR name_hindi LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// Fetch asanas
$stmt = $db->prepare("SELECT * FROM asanas WHERE $where ORDER BY name_english ASC");
$stmt->execute($params);
$asanas = $stmt->fetchAll();

// Get unique categories
$categoriesStmt = $db->query("SELECT DISTINCT category FROM asanas WHERE status = 'active' AND category IS NOT NULL ORDER BY category");
$categories = $categoriesStmt->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Asanas - ' . SITE_NAME;
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header bg-gradient py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-white">
                <h1 class="display-4 fw-bold mb-3">Yoga Asanas</h1>
                <p class="lead mb-0">Explore and master traditional yoga poses</p>
            </div>
        </div>
    </div>
</section>

<!-- Search and Filters -->
<section class="py-4 bg-light">
    <div class="container">
        <form method="GET" action="asanas.php" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search asanas..." 
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>>
                            <?= htmlspecialchars(ucfirst($cat)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="level" class="form-select">
                    <option value="">All Levels</option>
                    <option value="beginner" <?= $level === 'beginner' ? 'selected' : '' ?>>Beginner</option>
                    <option value="intermediate" <?= $level === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                    <option value="advanced" <?= $level === 'advanced' ? 'selected' : '' ?>>Advanced</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>Search
                </button>
            </div>
        </form>
        
        <?php if ($category || $level || $search): ?>
            <div class="mt-3">
                <a href="asanas.php" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-times me-1"></i>Clear Filters
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Asanas Grid -->
<section class="py-5">
    <div class="container">
        <?php if (empty($asanas)): ?>
            <div class="text-center py-5">
                <i class="fas fa-user fa-4x text-muted mb-3"></i>
                <h4>No asanas found</h4>
                <p class="text-muted">Try adjusting your filters or search terms</p>
            </div>
        <?php else: ?>
            <div class="row mb-4">
                <div class="col-12">
                    <p class="text-muted">Found <?= count($asanas) ?> asana<?= count($asanas) !== 1 ? 's' : '' ?></p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php foreach ($asanas as $asana): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 asana-card">
                        <?php if ($asana['image_url']): ?>
                            <img src="<?= htmlspecialchars($asana['image_url']) ?>" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($asana['name_english']) ?>"
                                 style="height: 250px; object-fit: cover;">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                 style="height: 250px;">
                                <i class="fas fa-user fa-4x text-muted"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <?php if ($asana['category']): ?>
                                        <span class="badge bg-primary mb-2"><?= htmlspecialchars(ucfirst($asana['category'])) ?></span>
                                    <?php endif; ?>
                                    <span class="badge bg-<?= $asana['level'] === 'beginner' ? 'success' : ($asana['level'] === 'intermediate' ? 'warning' : 'danger') ?> mb-2">
                                        <?= htmlspecialchars(ucfirst($asana['level'])) ?>
                                    </span>
                                </div>
                            </div>
                            
                            <h5 class="card-title fw-bold mb-2"><?= htmlspecialchars($asana['name_english']) ?></h5>
                            
                            <?php if ($asana['name_sanskrit']): ?>
                                <p class="text-muted small mb-2">
                                    <em><?= htmlspecialchars($asana['name_sanskrit']) ?></em>
                                </p>
                            <?php endif; ?>
                            
                            <?php if ($asana['description']): ?>
                                <p class="card-text text-muted small">
                                    <?= htmlspecialchars(substr($asana['description'], 0, 120)) ?>
                                    <?= strlen($asana['description']) > 120 ? '...' : '' ?>
                                </p>
                            <?php endif; ?>
                            
                            <div class="d-flex gap-2 mt-3">
                                <button class="btn btn-primary btn-sm flex-fill" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#asanaModal<?= $asana['id'] ?>">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </button>
                                <?php if ($asana['video_url']): ?>
                                    <a href="<?= htmlspecialchars($asana['video_url']) ?>" 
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

<!-- Asana Detail Modals -->
<?php foreach ($asanas as $asana): ?>
<div class="modal fade" id="asanaModal<?= $asana['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold"><?= htmlspecialchars($asana['name_english']) ?></h5>
                    <?php if ($asana['name_sanskrit']): ?>
                        <p class="text-muted small mb-0"><em><?= htmlspecialchars($asana['name_sanskrit']) ?></em></p>
                    <?php endif; ?>
                    <?php if ($asana['name_hindi']): ?>
                        <p class="text-muted small mb-0"><?= htmlspecialchars($asana['name_hindi']) ?></p>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php if ($asana['image_url']): ?>
                    <img src="<?= htmlspecialchars($asana['image_url']) ?>" 
                         class="img-fluid rounded mb-4" 
                         alt="<?= htmlspecialchars($asana['name_english']) ?>">
                <?php endif; ?>
                
                <div class="mb-3">
                    <?php if ($asana['category']): ?>
                        <span class="badge bg-primary"><?= htmlspecialchars(ucfirst($asana['category'])) ?></span>
                    <?php endif; ?>
                    <span class="badge bg-<?= $asana['level'] === 'beginner' ? 'success' : ($asana['level'] === 'intermediate' ? 'warning' : 'danger') ?>">
                        <?= htmlspecialchars(ucfirst($asana['level'])) ?>
                    </span>
                </div>
                
                <?php if ($asana['description']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold">Description</h6>
                        <p><?= nl2br(htmlspecialchars($asana['description'])) ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if ($asana['benefits']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold text-success">
                            <i class="fas fa-check-circle me-2"></i>Benefits
                        </h6>
                        <p><?= nl2br(htmlspecialchars($asana['benefits'])) ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if ($asana['instructions']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold text-primary">
                            <i class="fas fa-list-ol me-2"></i>How to Perform
                        </h6>
                        <p><?= nl2br(htmlspecialchars($asana['instructions'])) ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if ($asana['contraindications']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>Contraindications
                        </h6>
                        <p><?= nl2br(htmlspecialchars($asana['contraindications'])) ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if ($asana['video_url']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold">Video Tutorial</h6>
                        <a href="<?= htmlspecialchars($asana['video_url']) ?>" 
                           class="btn btn-primary" 
                           target="_blank">
                            <i class="fas fa-play me-2"></i>Watch Video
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
                <h2 class="fw-bold mb-3">Understanding Asanas</h2>
                <p class="text-muted">The foundation of yoga practice</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-seedling fa-2x text-success"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Beginner Friendly</h5>
                    <p class="text-muted">Start with basic poses and build your foundation</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-heart fa-2x text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Health Benefits</h5>
                    <p class="text-muted">Improve flexibility, strength, and balance</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-book fa-2x text-warning"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Detailed Instructions</h5>
                    <p class="text-muted">Step-by-step guidance for each pose</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-video fa-2x text-info"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Video Tutorials</h5>
                    <p class="text-muted">Visual demonstrations for better learning</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.asana-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.asana-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
</style>

<?php include 'includes/footer.php'; ?>
