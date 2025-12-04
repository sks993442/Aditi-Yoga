<?php
$pageTitle = 'Courses Management - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle course actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $courseId = $_POST['course_id'] ?? 0;
    
    switch ($_POST['action']) {
        case 'toggle_status':
            $stmt = $db->prepare("UPDATE courses SET status = IF(status = 'active', 'inactive', 'active') WHERE id = ?");
            $stmt->execute([$courseId]);
            $_SESSION['success_message'] = 'Course status updated';
            break;
            
        case 'delete':
            $stmt = $db->prepare("DELETE FROM courses WHERE id = ?");
            $stmt->execute([$courseId]);
            $_SESSION['success_message'] = 'Course deleted successfully';
            break;
    }
    redirect('/admin/courses.php');
}

// Pagination and filters
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$categoryFilter = $_GET['category'] ?? '';
$statusFilter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

$where = [];
$params = [];

if ($categoryFilter) {
    $where[] = "c.category_id = ?";
    $params[] = $categoryFilter;
}

if ($statusFilter) {
    $where[] = "c.status = ?";
    $params[] = $statusFilter;
}

if ($search) {
    $where[] = "(c.title LIKE ? OR c.description LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Get courses
$stmt = $db->prepare("
    SELECT c.*, cat.name as category_name,
           (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as enrollment_count
    FROM courses c
    LEFT JOIN categories cat ON c.category_id = cat.id
    $whereClause
    ORDER BY c.created_at DESC
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$courses = $stmt->fetchAll();

// Get categories for filter
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Statistics
$stats = [
    'total' => $db->query("SELECT COUNT(*) FROM courses")->fetchColumn(),
    'active' => $db->query("SELECT COUNT(*) FROM courses WHERE status = 'active'")->fetchColumn(),
    'inactive' => $db->query("SELECT COUNT(*) FROM courses WHERE status = 'inactive'")->fetchColumn(),
];

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-book me-2"></i>Courses Management</h2>
            <p class="text-muted mb-0">Manage all yoga courses</p>
        </div>
        <div>
            <a href="course-quick-add.php" class="btn btn-outline-primary me-2">
                <i class="fas fa-magic me-2"></i>Quick Add Samples
            </a>
            <a href="course-add.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add New Course
            </a>
        </div>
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
                            <p class="text-muted mb-1 small">Total Courses</p>
                            <h4 class="mb-0"><?= number_format($stats['total']) ?></h4>
                        </div>
                        <div class="text-primary"><i class="fas fa-book fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Active</p>
                            <h4 class="mb-0"><?= number_format($stats['active']) ?></h4>
                        </div>
                        <div class="text-success"><i class="fas fa-check-circle fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Inactive</p>
                            <h4 class="mb-0"><?= number_format($stats['inactive']) ?></h4>
                        </div>
                        <div class="text-warning"><i class="fas fa-pause-circle fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Search courses..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $categoryFilter == $cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-1"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Courses Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Course</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Enrollments</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($courses)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-book fa-3x mb-3 d-block"></i>
                                    <h5>No Courses Yet</h5>
                                    <p class="mb-3">Get started by adding your first course!</p>
                                    <a href="course-quick-add.php" class="btn btn-primary me-2">
                                        <i class="fas fa-magic me-2"></i>Quick Add Sample Courses
                                    </a>
                                    <a href="course-add.php" class="btn btn-outline-primary">
                                        <i class="fas fa-plus me-2"></i>Create New Course
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($courses as $course): ?>
                            <tr>
                                <td><?= $course['id'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if ($course['thumbnail']): ?>
                                            <img src="<?= SITE_URL ?>/uploads/courses/<?= $course['thumbnail'] ?>" 
                                                 alt="" class="rounded me-2" style="width: 50px; height: 50px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                                 style="width: 50px; height: 50px;">
                                                <i class="fas fa-book text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-semibold"><?= htmlspecialchars($course['title']) ?></div>
                                            <small class="text-muted"><?= ucfirst($course['level']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($course['category_name'] ?? 'Uncategorized') ?></td>
                                <td>
                                    <?php if ($course['price'] > 0): ?>
                                        ₹<?= number_format($course['price'], 2) ?>
                                    <?php else: ?>
                                        <span class="badge bg-success">Free</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $course['duration'] ?> hours</td>
                                <td><?= $course['enrollment_count'] ?></td>
                                <td>
                                    <span class="badge bg-<?= $course['status'] === 'active' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($course['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="course-edit.php?id=<?= $course['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="toggleStatus(<?= $course['id'] ?>)" class="btn btn-sm btn-outline-warning" title="Toggle Status">
                                            <i class="fas fa-toggle-on"></i>
                                        </button>
                                        <button onclick="deleteCourse(<?= $course['id'] ?>)" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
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

<script>
function toggleStatus(id) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="action" value="toggle_status">
        <input type="hidden" name="course_id" value="${id}">
    `;
    document.body.appendChild(form);
    form.submit();
}

function deleteCourse(id) {
    if (confirm('Delete this course?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="course_id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include 'includes/admin-footer.php'; ?>
