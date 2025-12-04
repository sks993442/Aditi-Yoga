<?php
$pageTitle = 'Exam Results - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Get filter parameters
$exam_id = isset($_GET['exam_id']) ? (int)$_GET['exam_id'] : 0;
$user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
$status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
$query = "
    SELECT
        ea.*,
        ep.title as exam_title,
        ep.exam_type,
        ep.total_marks as exam_total_marks,
        u.name as student_name,
        u.email as student_email
    FROM exam_attempts ea
    JOIN exam_papers ep ON ea.exam_paper_id = ep.id
    JOIN users u ON ea.user_id = u.id
    WHERE 1=1
";

$params = [];

if ($exam_id > 0) {
    $query .= " AND ea.exam_paper_id = ?";
    $params[] = $exam_id;
}

if ($user_id > 0) {
    $query .= " AND ea.user_id = ?";
    $params[] = $user_id;
}

if (!empty($status)) {
    $query .= " AND ea.status = ?";
    $params[] = $status;
}

if (!empty($search)) {
    $query .= " AND (u.name LIKE ? OR u.email LIKE ? OR ep.title LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
}

$query .= " ORDER BY ea.completed_at DESC, ea.started_at DESC";

// Get results
$stmt = $db->prepare($query);
$stmt->execute($params);
$results = $stmt->fetchAll();

// Get filter options
$exams = $db->query("SELECT id, title, exam_type FROM exam_papers ORDER BY title")->fetchAll();
$users = $db->query("SELECT id, name, email FROM users WHERE role != 'admin' ORDER BY name")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5 fw-bold">Exam Results</h1>
        <p class="text-muted">View and manage student exam results</p>
    </div>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Exam</label>
                <select name="exam_id" class="form-select">
                    <option value="">All Exams</option>
                    <?php foreach ($exams as $exam): ?>
                        <option value="<?= $exam['id'] ?>" <?= $exam_id == $exam['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($exam['title']) ?> (<?= $exam['exam_type'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Student</label>
                <select name="user_id" class="form-select">
                    <option value="">All Students</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= $user['id'] ?>" <?= $user_id == $user['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user['name']) ?> (<?= $user['email'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="completed" <?= $status == 'completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="in_progress" <?= $status == 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="abandoned" <?= $status == 'abandoned' ? 'selected' : '' ?>>Abandoned</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Student name, email, or exam title" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="exam-results.php" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Results Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Exam Results (<?= count($results) ?> results)</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($results)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Exam</th>
                            <th>Score</th>
                            <th>Percentage</th>
                            <th>Time Taken</th>
                            <th>Status</th>
                            <th>Started</th>
                            <th>Completed</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $result): ?>
                            <tr>
                                <td>
                                    <div>
                                        <strong><?= htmlspecialchars($result['student_name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($result['student_email']) ?></small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong><?= htmlspecialchars($result['exam_title']) ?></strong><br>
                                        <small class="text-muted badge bg-secondary"><?= $result['exam_type'] ?></small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info fs-6">
                                        <?= ($result['score'] ?? 0) ?>/<?= ($result['exam_total_marks'] ?? $result['total_marks'] ?? 0) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($result['percentage'] !== null): ?>
                                        <span class="badge bg-<?= $result['percentage'] >= 60 ? 'success' : ($result['percentage'] >= 40 ? 'warning' : 'danger') ?> fs-6">
                                            <?= number_format($result['percentage'], 1) ?>%
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (isset($result['time_taken']) && $result['time_taken']): ?>
                                        <?= floor($result['time_taken'] / 60) ?>m <?= $result['time_taken'] % 60 ?>s
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $result['status'] == 'completed' ? 'success' : ($result['status'] == 'in_progress' ? 'warning' : 'secondary') ?>">
                                        <?= ucfirst(str_replace('_', ' ', $result['status'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= $result['started_at'] ? date('M d, H:i', strtotime($result['started_at'])) : '-' ?>
                                    </small>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= $result['completed_at'] ? date('M d, H:i', strtotime($result['completed_at'])) : '-' ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <?php if ($result['status'] == 'completed'): ?>
                                            <button class="btn btn-sm btn-outline-primary" onclick="viewResult(<?= $result['id'] ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteResult(<?= $result['id'] ?>, '<?= htmlspecialchars($result['student_name']) ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No exam results found</h5>
                <p class="text-muted">Try adjusting your filters or check if students have taken any exams.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Result Details Modal -->
<div class="modal fade" id="resultModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Exam Result Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="resultDetails">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function viewResult(attemptId) {
    // Load result details via AJAX
    fetch(`api/get-exam-result.php?id=${attemptId}`)
        .then(response => response.text())
        .then(data => {
            document.getElementById('resultDetails').innerHTML = data;
            new bootstrap.Modal(document.getElementById('resultModal')).show();
        })
        .catch(error => {
            alert('Error loading result details');
        });
}

function deleteResult(attemptId, studentName) {
    if (confirm(`Are you sure you want to delete the exam result for ${studentName}?`)) {
        fetch(`api/delete-exam-result.php?id=${attemptId}`, {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Error deleting result');
            }
        })
        .catch(error => {
            alert('Error deleting result');
        });
    }
}
</script>

<?php include 'includes/admin-footer.php'; ?>
