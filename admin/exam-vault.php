<?php
$pageTitle = 'Exam Vault Management - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete') {
        $stmt = $db->prepare("DELETE FROM exam_papers WHERE id = ?");
        $stmt->execute([$_POST['exam_id']]);
        $_SESSION['success_message'] = 'Exam deleted successfully';
        redirect('/admin/exam-vault.php');
    }
}

$typeFilter = $_GET['type'] ?? '';
$where = '';
$params = [];
if ($typeFilter) {
    $where = "WHERE is_mock_test = ?";
    $params[] = ($typeFilter === 'mock') ? 1 : 0;
}

try {
    $stmt = $db->prepare("SELECT * FROM exam_papers $where ORDER BY year DESC, id DESC");
    $stmt->execute($params);
    $exams = $stmt->fetchAll();
} catch (PDOException $e) {
    // Log error or display a user-friendly message
    error_log("Exam Vault Error: " . $e->getMessage());
    // It's better to have a proper error page, but for now, we'll just die.
    die("Error fetching exams. Please check the logs or contact support.");
}

$stats = [
    'total' => $db->query("SELECT COUNT(*) FROM exam_papers")->fetchColumn(),
    'previous' => $db->query("SELECT COUNT(*) FROM exam_papers WHERE is_mock_test = 0")->fetchColumn(),
    'mock' => $db->query("SELECT COUNT(*) FROM exam_papers WHERE is_mock_test = 1")->fetchColumn(),
];

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-file-alt me-2"></i>Exam Vault Management</h2>
            <p class="text-muted mb-0">Manage previous papers and mock tests</p>
        </div>
        <a href="exam-add.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Exam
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
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Exams</p>
                            <h4 class="mb-0"><?= number_format($stats['total']) ?></h4>
                        </div>
                        <div class="text-primary"><i class="fas fa-file-alt fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Previous Papers</p>
                            <h4 class="mb-0"><?= number_format($stats['previous']) ?></h4>
                        </div>
                        <div class="text-success"><i class="fas fa-history fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Mock Tests</p>
                            <h4 class="mb-0"><?= number_format($stats['mock']) ?></h4>
                        </div>
                        <div class="text-info"><i class="fas fa-clipboard-check fa-2x"></i></div>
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
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="previous" <?= $typeFilter === 'previous' ? 'selected' : '' ?>>Previous Papers</option>
                        <option value="mock" <?= $typeFilter === 'mock' ? 'selected' : '' ?>>Mock Tests</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Exams Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Exam Type</th>
                            <th>Type</th>
                            <th>Year</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($exams)): ?>
                            <tr>
                                <td colspan="9" class="text-center">No exams found. <a href="exam-add.php">Add one now</a>.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($exams as $exam): ?>
                            <tr>
                                <td><?= $exam['id'] ?></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($exam['title']) ?></div>
                                    <small class="text-muted">
                                        <?= isset($exam['description']) && $exam['description'] ? htmlspecialchars(substr($exam['description'], 0, 50)) . '...' : 'No description' ?>
                                    </small>
                                </td>
                                <td><span class="badge bg-primary"><?= strtoupper($exam['exam_type']) ?></span></td>
                                <td><span class="badge bg-info"><?= $exam['is_mock_test'] ? 'Mock Test' : 'Previous Paper' ?></span></td>
                                <td><?= $exam['year'] ?? 'N/A' ?></td>
                                <td><?= ($exam['duration_minutes'] ?? 0) ?> min</td>
                                <td><span class="badge bg-<?= ($exam['status'] ?? 'active') === 'active' ? 'success' : 'secondary' ?>"><?= ucfirst($exam['status'] ?? 'active') ?></span></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="exam-edit.php?id=<?= $exam['id'] ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="exam_id" value="<?= $exam['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Delete this exam?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
