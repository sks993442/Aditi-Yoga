<?php
require_once 'config/config.php';

if (!isLoggedIn()) {
    redirect('/login.php');
}

$db = Database::getInstance()->getConnection();
$userId = $_SESSION['user_id'];

// Get user details with profile photo
$stmt = $db->prepare("SELECT *, COALESCE(profile_photo, '') as profile_photo FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Set default profile photo if not set
if (empty($user['profile_photo']) || !file_exists($user['profile_photo'])) {
    $user['profile_photo'] = '';
}

// Get enrolled courses
$stmt = $db->prepare("
    SELECT e.*, c.title, c.slug, c.thumbnail, c.total_lessons 
    FROM enrollments e 
    JOIN courses c ON e.course_id = c.id 
    WHERE e.user_id = ? 
    ORDER BY e.enrolled_at DESC 
    LIMIT 6
");
$stmt->execute([$userId]);
$enrolledCourses = $stmt->fetchAll();

// Get recent orders
$stmt = $db->prepare("
    SELECT * FROM orders 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 5
");
$stmt->execute([$userId]);
$recentOrders = $stmt->fetchAll();

// Get statistics
$stmt = $db->prepare("SELECT COUNT(*) FROM enrollments WHERE user_id = ?");
$stmt->execute([$userId]);
$totalCourses = $stmt->fetchColumn();

$stmt = $db->prepare("SELECT COUNT(*) FROM enrollments WHERE user_id = ? AND certificate_issued = 1");
$stmt->execute([$userId]);
$completedCourses = $stmt->fetchColumn();

// Get exam attempts
$stmt = $db->prepare("
    SELECT ea.*, ep.title as exam_title, ep.exam_type
    FROM exam_attempts ea
    JOIN exam_papers ep ON ea.exam_paper_id = ep.id
    WHERE ea.user_id = ? AND ea.status = 'completed'
    ORDER BY ea.completed_at DESC
    LIMIT 5
");
$stmt->execute([$userId]);
$examAttempts = $stmt->fetchAll();

$stmt = $db->prepare("SELECT COUNT(*) FROM exam_attempts WHERE user_id = ? AND status = 'completed'");
$stmt->execute([$userId]);
$totalExams = $stmt->fetchColumn();

$stmt = $db->prepare("SELECT AVG(percentage) FROM exam_attempts WHERE user_id = ? AND status = 'completed'");
$stmt->execute([$userId]);
$avgScore = $stmt->fetchColumn();
$avgScore = $avgScore ? round($avgScore, 1) : 0;
include 'includes/header.php';
?>

<section class="dashboard-section py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <?php 
                    $profilePhoto = !empty($_SESSION['profile_photo']) ? SITE_URL . '/' . ltrim($_SESSION['profile_photo'], '/') : '';
                    $hasPhoto = !empty($profilePhoto) && file_exists(ltrim($profilePhoto, '/'));
                    ?>
                    <div class="me-3">
                        <?php if ($hasPhoto): ?>
                            <img src="<?= $profilePhoto ?>" 
                                 alt="Profile Photo" 
                                 class="rounded-circle" 
                                 style="width: 60px; height: 60px; object-fit: cover; border: 2px solid var(--primary-color);">
                        <?php else: ?>
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                                 style="width: 60px; height: 60px; font-size: 24px;">
                                <?= strtoupper(substr($user['name'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h1 class="display-5 fw-bold mb-0">Welcome back, <?= htmlspecialchars($user['name']) ?>!</h1>
                        <p class="text-muted mb-0">Track your learning progress and manage your account</p>
                    </div>
                </div>
                <div class="d-none d-md-block">
                    <a href="logout.php" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                                    <i class="fas fa-book-reader fa-2x text-primary"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="fw-bold mb-0"><?= $totalCourses ?></h3>
                                <p class="text-muted mb-0">Enrolled Courses</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                                    <i class="fas fa-certificate fa-2x text-success"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="fw-bold mb-0"><?= $completedCourses ?></h3>
                                <p class="text-muted mb-0">Completed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                                    <i class="fas fa-clock fa-2x text-warning"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="fw-bold mb-0"><?= $totalCourses - $completedCourses ?></h3>
                                <p class="text-muted mb-0">In Progress</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-opacity-10 rounded-3 p-3">
                                    <i class="fas fa-clipboard-check fa-2x text-info"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="fw-bold mb-0"><?= $totalExams ?></h3>
                                <p class="text-muted mb-0">Exams Taken</p>
                                <?php if ($avgScore > 0): ?>
                                    <small class="text-info">Avg: <?= $avgScore ?>%</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 mb-4">
                <!-- Continue Learning -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Continue Learning</h5>
                            <a href="my-courses.php" class="text-decoration-none">View All <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                        
                        <?php if (empty($enrolledCourses)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-3">You haven't enrolled in any courses yet</p>
                                <a href="courses.php" class="btn btn-primary">Browse Courses</a>
                            </div>
                        <?php else: ?>
                            <div class="row g-3">
                                <?php foreach (array_slice($enrolledCourses, 0, 3) as $course): ?>
                                <div class="col-md-12">
                                    <div class="course-progress-card d-flex align-items-center p-3 border rounded">
                                        <img src="<?= UPLOAD_URL ?>/courses/<?= $course['thumbnail'] ?? 'default-course.jpg' ?>" 
                                             alt="<?= htmlspecialchars($course['title']) ?>" 
                                             class="rounded me-3" width="100" height="70" style="object-fit: cover;"
                                             onerror="this.src='<?= ASSETS_URL ?>/images/default-course.jpg'">
                                        
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-2">
                                                <a href="my-courses.php?course=<?= $course['course_id'] ?>" class="text-decoration-none text-dark">
                                                    <?= htmlspecialchars($course['title']) ?>
                                                </a>
                                            </h6>
                                            <div class="progress mb-2" style="height: 8px;">
                                                <div class="progress-bar" role="progressbar" 
                                                     style="width: <?= $course['progress'] ?>%;" 
                                                     aria-valuenow="<?= $course['progress'] ?>" 
                                                     aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <?= $course['completed_lessons'] ?> / <?= $course['total_lessons'] ?> lessons
                                                </small>
                                                <small class="text-primary fw-bold"><?= round($course['progress']) ?>% Complete</small>
                                            </div>
                                        </div>
                                        
                                        <a href="my-courses.php?course=<?= $course['course_id'] ?>" class="btn btn-primary btn-sm ms-3">
                                            Continue
                                        </a>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent Orders -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Recent Orders</h5>
                            <a href="orders.php" class="text-decoration-none">View All <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                        
                        <?php if (empty($recentOrders)): ?>
                            <p class="text-muted text-center py-3">No orders yet</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentOrders as $order): ?>
                                        <tr>
                                            <td><strong><?= $order['order_number'] ?></strong></td>
                                            <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                            <td><?= formatPrice($order['final_amount']) ?></td>
                                            <td>
                                                <?php
                                                $statusClass = match($order['payment_status']) {
                                                    'completed' => 'success',
                                                    'pending' => 'warning',
                                                    'failed' => 'danger',
                                                    default => 'secondary'
                                                };
                                                ?>
                                                <span class="badge bg-<?= $statusClass ?>">
                                                    <?= ucfirst($order['payment_status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="order-details.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent Exam Results -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Recent Exam Results</h5>
                            <a href="exam-vault.php" class="text-decoration-none">View All <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                        
                        <?php if (empty($examAttempts)): ?>
                            <p class="text-muted text-center py-3">No exam results yet</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Exam</th>
                                            <th>Type</th>
                                            <th>Score</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($examAttempts as $attempt): ?>
                                        <tr>
                                            <td><strong><?= htmlspecialchars($attempt['exam_title']) ?></strong></td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    <?= htmlspecialchars($attempt['exam_type']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="fw-bold <?= $attempt['percentage'] >= 50 ? 'text-success' : 'text-danger' ?>">
                                                    <?= number_format($attempt['percentage'], 1) ?>%
                                                </span>
                                            </td>
                                            <td><?= date('M d, Y', strtotime($attempt['completed_at'])) ?></td>
                                            <td>
                                                <a href="http://localhost/aditi-yogaexam-result.php?attempt_id=<?= $attempt['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                    View Details
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Profile Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold mb-1"><?= htmlspecialchars($user['name']) ?></h5>
                        <p class="text-muted mb-3"><?= htmlspecialchars($user['email']) ?></p>
                        <span class="badge bg-primary-subtle text-primary mb-3">
                            <?= ucfirst($user['user_type']) ?>
                        </span>
                        <div class="d-grid gap-2">
                            <a href="profile.php" class="btn btn-outline-primary">
                                <i class="fas fa-user-edit me-2"></i>Edit Profile
                            </a>
                            <a href="change-password.php" class="btn btn-outline-secondary">
                                <i class="fas fa-key me-2"></i>Change Password
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">Quick Links</h6>
                        <div class="list-group list-group-flush">
                            <a href="dashboard.php" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-tachometer-alt text-primary me-2"></i>Dashboard
                            </a>
                            <a href="my-courses.php" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-book-reader text-primary me-2"></i>My Courses
                            </a>
                            <a href="orders.php" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-receipt text-primary me-2"></i>Orders
                            </a>
                            <a href="certificates.php" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-certificate text-primary me-2"></i>Certificates
                            </a>
                            <a href="practice-library.php" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-om text-primary me-2"></i>Practice Library
                            </a>
                            <a href="exam-vault.php" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-file-alt text-primary me-2"></i>Exam Vault
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Recommended Courses -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">Recommended for You</h6>
                        <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                            <img src="<?= ASSETS_URL ?>/images/default-course.jpg" 
                                 alt="Course" class="rounded me-3" width="60" height="40" style="object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="mb-1 small">Advanced Pranayama</h6>
                                <p class="mb-0 text-muted small">₹999</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                            <img src="<?= ASSETS_URL ?>/images/default-course.jpg" 
                                 alt="Course" class="rounded me-3" width="60" height="40" style="object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="mb-1 small">Meditation Mastery</h6>
                                <p class="mb-0 text-muted small">₹1,499</p>
                            </div>
                        </div>
                        <a href="courses.php" class="btn btn-outline-primary btn-sm w-100">
                            Browse All Courses
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
