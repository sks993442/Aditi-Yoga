<?php
require_once 'config/config.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect('login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
}

$pageTitle = 'My Courses';
include 'includes/header.php';

// Get current user's enrolled courses
$stmt = $db->prepare("
    SELECT c.*, e.enrolled_at, e.completed_lessons, e.progress, 
           (SELECT COUNT(*) FROM lessons WHERE course_id = c.id) as total_lessons
    FROM courses c
    JOIN enrollments e ON c.id = e.course_id
    WHERE e.user_id = ? AND e.status = 'enrolled'
    ORDER BY e.enrolled_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$enrolledCourses = $stmt->fetchAll();
?>

<div class="page-header py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="fw-bold mb-3">My Learning</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">My Courses</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <?php if (empty($enrolledCourses)): ?>
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-book-open fa-4x text-muted mb-4"></i>
                    <h3>You haven't enrolled in any courses yet</h3>
                    <p class="text-muted mb-4">Browse our courses and start learning today!</p>
                    <a href="courses.php" class="btn btn-primary btn-lg px-4">Browse Courses</a>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($enrolledCourses as $course): 
                    $progress = min(100, max(0, (int)$course['progress']));
                    $completedLessons = (int)$course['completed_lessons'];
                    $totalLessons = (int)$course['total_lessons'];
                    $progressPercentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
                ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm hover-shadow">
                            <a href="course-details.php?slug=<?= $course['slug'] ?>">
                                <img src="<?= !empty($course['image']) ? UPLOAD_URL . '/courses/' . $course['image'] : 'assets/images/course-placeholder.jpg' ?>" 
                                     class="card-img-top" alt="<?= htmlspecialchars($course['title']) ?>">
                            </a>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary"><?= $course['level'] ?></span>
                                    <span class="text-muted small">
                                        <i class="far fa-calendar-alt me-1"></i> 
                                        <?= date('M d, Y', strtotime($course['enrolled_at'])) ?>
                                    </span>
                                </div>
                                <h5 class="card-title mb-2">
                                    <a href="course-details.php?slug=<?= $course['slug'] ?>" class="text-dark">
                                        <?= htmlspecialchars($course['title']) ?>
                                    </a>
                                </h5>
                                <p class="card-text text-muted small mb-3">
                                    <?= substr(strip_tags($course['short_description']), 0, 100) ?><?= strlen(strip_tags($course['short_description'])) > 100 ? '...' : '' ?>
                                </p>
                                
                                <!-- Progress -->
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between mb-1">
                                        <small class="text-muted">Progress</small>
                                        <small class="fw-bold"><?= $progressPercentage ?>%</small>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: <?= $progressPercentage ?>%" 
                                             aria-valuenow="<?= $progressPercentage ?>" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small class="text-muted">
                                            <?= $completedLessons ?> of <?= $totalLessons ?> lessons
                                        </small>
                                    </div>
                                </div>
                                
                                <div class="d-grid gap-2 mt-3">
                                    <a href="course-player.php?course=<?= $course['slug'] ?>" class="btn btn-outline-primary">
                                        <?= $progressPercentage > 0 ? 'Continue Learning' : 'Start Learning' ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
