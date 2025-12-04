<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isTeacher()) {
    redirect('/teacher/login.php');
}

$db = Database::getInstance()->getConnection();
$teacher_id = $_SESSION['user_id'];

// Get teacher statistics
$stats = [];

// Total courses created by teacher
$stmt = $db->prepare("SELECT COUNT(*) FROM courses WHERE instructor_id = ?");
$stmt->execute([$teacher_id]);
$stats['total_courses'] = $stmt->fetchColumn();

// Total students enrolled in teacher's courses
$stmt = $db->prepare("
    SELECT COUNT(DISTINCT e.user_id)
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE c.instructor_id = ?
");
$stmt->execute([$teacher_id]);
$stats['total_students'] = $stmt->fetchColumn();

// Total earnings from courses
$stmt = $db->prepare("
    SELECT COALESCE(SUM(oi.price), 0) as total_earnings
    FROM order_items oi
    JOIN courses c ON oi.course_id = c.id
    JOIN orders o ON oi.order_id = o.id
    WHERE c.instructor_id = ? AND o.payment_status = 'completed'
");
$stmt->execute([$teacher_id]);
$stats['total_earnings'] = $stmt->fetch()['total_earnings'];

// Recent enrollments
$stmt = $db->prepare("
    SELECT e.*, c.title as course_title, u.name as student_name, u.email as student_email
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    JOIN users u ON e.user_id = u.id
    WHERE c.instructor_id = ?
    ORDER BY e.enrolled_at DESC
    LIMIT 10
");
$stmt->execute([$teacher_id]);
$recentEnrollments = $stmt->fetchAll();

// Recent reviews
$stmt = $db->prepare("
    SELECT r.*, c.title as course_title, u.name as student_name
    FROM reviews r
    JOIN courses c ON r.course_id = c.id
    JOIN users u ON r.user_id = u.id
    WHERE c.instructor_id = ?
    ORDER BY r.created_at DESC
    LIMIT 5
");
$stmt->execute([$teacher_id]);
$recentReviews = $stmt->fetchAll();

$pageTitle = 'Teacher Dashboard - ' . SITE_NAME;
include 'includes/teacher-header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5 fw-bold">Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>
        <p class="text-muted">Manage your courses and track your teaching progress</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-5">
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-book fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h3 class="fw-bold mb-0"><?= number_format($stats['total_courses']) ?></h3>
                        <p class="text-muted mb-0">Total Courses</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-users fa-2x text-success"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h3 class="fw-bold mb-0"><?= number_format($stats['total_students']) ?></h3>
                        <p class="text-muted mb-0">Total Students</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-star fa-2x text-warning"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h3 class="fw-bold mb-0">
                            <?php
                            // Average rating across all courses
                            $stmt = $db->prepare("SELECT AVG(rating) as avg_rating FROM courses WHERE instructor_id = ? AND rating > 0");
                            $stmt->execute([$teacher_id]);
                            $avgRating = $stmt->fetch()['avg_rating'];
                            echo $avgRating ? number_format($avgRating, 1) : '0.0';
                            ?>
                        </h3>
                        <p class="text-muted mb-0">Avg Rating</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-dollar-sign fa-2x text-info"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h3 class="fw-bold mb-0">₹<?= number_format($stats['total_earnings'], 0) ?></h3>
                        <p class="text-muted mb-0">Total Earnings</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Enrollments -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2 text-primary"></i>Recent Enrollments
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($recentEnrollments)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentEnrollments as $enrollment): ?>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1"><?= htmlspecialchars($enrollment['student_name']) ?></h6>
                                        <p class="mb-1 text-muted small">
                                            <i class="fas fa-book me-1"></i>
                                            <?= htmlspecialchars($enrollment['course_title']) ?>
                                        </p>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?= date('M d, Y', strtotime($enrollment['enrolled_at'])) ?>
                                        </small>
                                    </div>
                                    <span class="badge bg-success">
                                        Enrolled
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No enrollments yet</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Reviews -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-star me-2 text-warning"></i>Recent Reviews
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($recentReviews)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentReviews as $review): ?>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center mb-1">
                                            <h6 class="mb-0 me-2"><?= htmlspecialchars($review['student_name']) ?></h6>
                                            <div class="rating">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star <?= $i <= $review['rating'] ? 'text-warning' : 'text-muted' ?> small"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <p class="mb-1 text-muted small">
                                            <i class="fas fa-book me-1"></i>
                                            <?= htmlspecialchars($review['course_title']) ?>
                                        </p>
                                        <?php if ($review['review']): ?>
                                            <p class="mb-1 small">"<?= htmlspecialchars(substr($review['review'], 0, 100)) ?>..."</p>
                                        <?php endif; ?>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?= date('M d, Y', strtotime($review['created_at'])) ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-star fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No reviews yet</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-bolt me-2 text-success"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="courses.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-plus me-2"></i>Create Course
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="students.php" class="btn btn-outline-success w-100">
                            <i class="fas fa-users me-2"></i>View Students
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="reviews.php" class="btn btn-outline-warning w-100">
                            <i class="fas fa-star me-2"></i>Manage Reviews
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="earnings.php" class="btn btn-outline-info w-100">
                            <i class="fas fa-dollar-sign me-2"></i>View Earnings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/teacher-footer.php'; ?>
