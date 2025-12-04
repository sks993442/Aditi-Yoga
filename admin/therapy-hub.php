<?php
$pageTitle = 'Therapy Hub Management - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete') {
        $stmt = $db->prepare("DELETE FROM therapy_hub WHERE id = ?");
        $stmt->execute([$_POST['therapy_id']]);
        $_SESSION['success_message'] = 'Therapy protocol deleted successfully';
        redirect('/admin/therapy-hub.php');
    }
}

$categoryFilter = $_GET['category'] ?? '';
$where = $categoryFilter ? "WHERE category = ?" : '';
$params = $categoryFilter ? [$categoryFilter] : [];

$stmt = $db->prepare("SELECT * FROM therapy_hub $where ORDER BY created_at DESC");
$stmt->execute($params);
$therapies = $stmt->fetchAll();

$stats = [
    'total' => $db->query("SELECT COUNT(*) FROM therapy_hub")->fetchColumn(),
    'physical' => $db->query("SELECT COUNT(*) FROM therapy_hub WHERE category = 'physical'")->fetchColumn(),
    'mental' => $db->query("SELECT COUNT(*) FROM therapy_hub WHERE category = 'mental'")->fetchColumn(),
    'chronic' => $db->query("SELECT COUNT(*) FROM therapy_hub WHERE category = 'chronic'")->fetchColumn(),
];

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-heartbeat me-2"></i>Therapy Hub Management</h2>
            <p class="text-muted mb-0">Manage therapeutic yoga protocols</p>
        </div>
        <a href="therapy-add.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Protocol
        </a>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $_SESSION['success_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Protocols</p>
                            <h4 class="mb-0"><?= number_format($stats['total']) ?></h4>
                        </div>
                        <div class="text-primary"><i class="fas fa-heartbeat fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Physical</p>
                            <h4 class="mb-0"><?= number_format($stats['physical']) ?></h4>
                        </div>
                        <div class="text-success"><i class="fas fa-running fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Mental</p>
                            <h4 class="mb-0"><?= number_format($stats['mental']) ?></h4>
                        </div>
                        <div class="text-info"><i class="fas fa-brain fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Chronic</p>
                            <h4 class="mb-0"><?= number_format($stats['chronic']) ?></h4>
                        </div>
                        <div class="text-warning"><i class="fas fa-procedures fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <option value="physical" <?= $categoryFilter === 'physical' ? 'selected' : '' ?>>Physical</option>
                        <option value="mental" <?= $categoryFilter === 'mental' ? 'selected' : '' ?>>Mental</option>
                        <option value="chronic" <?= $categoryFilter === 'chronic' ? 'selected' : '' ?>>Chronic</option>
                        <option value="lifestyle" <?= $categoryFilter === 'lifestyle' ? 'selected' : '' ?>>Lifestyle</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Therapies Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Condition</th>
                            <th>Category</th>
                            <th>Duration</th>
                            <th>Difficulty</th>
                            <th>Views</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($therapies as $therapy): ?>
                        <tr>
                            <td><?= $therapy['id'] ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($therapy['condition_name']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars(substr($therapy['description'], 0, 50)) ?>...</small>
                            </td>
                            <td><span class="badge bg-primary"><?= ucfirst($therapy['category']) ?></span></td>
                            <td><?= $therapy['duration'] ?> weeks</td>
                            <td><?= ucfirst($therapy['difficulty_level']) ?></td>
                            <td><?= $therapy['view_count'] ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="therapy-edit.php?id=<?= $therapy['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="therapy_id" value="<?= $therapy['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Delete this protocol?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
