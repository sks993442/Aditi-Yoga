<?php
require_once 'config/config.php';

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    redirect('/courses.php');
}

$db = Database::getInstance()->getConnection();

// Fetch course details
$stmt = $db->prepare("
    SELECT c.*, cat.name as category_name, u.name as instructor_name, 
        (SELECT COUNT(*) FROM reviews WHERE course_id = c.id AND status = 'approved') as total_reviews 
    FROM courses c 
    LEFT JOIN categories cat ON c.category_id = cat.id 
    LEFT JOIN users u ON c.instructor_id = u.id 
    WHERE c.slug = ? AND c.status = 'active'
");
$stmt->execute([$slug]);
$course = $stmt->fetch();

if (!$course) {
    redirect('/courses.php');
}

// Update view count
$db->prepare("UPDATE courses SET views = views + 1 WHERE id = ?")->execute([$course['id']]);

// Check if user is enrolled
$isEnrolled = false;
if (isLoggedIn()) {
    $stmt = $db->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$_SESSION['user_id'], $course['id']]);
    $isEnrolled = $stmt->rowCount() > 0;
}

// Fetch reviews
$reviewsStmt = $db->prepare("
    SELECT r.*, u.name as user_name, u.profile_pic 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.course_id = ? AND r.status = 'approved' 
    ORDER BY r.created_at DESC 
    LIMIT 5
");
$reviewsStmt->execute([$course['id']]);
$reviews = $reviewsStmt->fetchAll();

// Fetch related courses
$relatedStmt = $db->prepare("
    SELECT * FROM courses 
    WHERE category_id = ? AND id != ? AND status = 'active' 
    ORDER BY enrollments DESC 
    LIMIT 3
");
$relatedStmt->execute([$course['category_id'], $course['id']]);
$relatedCourses = $relatedStmt->fetchAll();

$pageTitle = htmlspecialchars($course['title']) . ' - ' . SITE_NAME;
include 'includes/header.php';
?>

<!-- Course Header -->
<section class="course-detail-header py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= SITE_URL ?>" class="text-white">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/courses.php" class="text-white">Courses</a></li>
                        <li class="breadcrumb-item active text-white"><?= htmlspecialchars($course['title']) ?></li>
                    </ol>
                </nav>
                
                <div class="mb-3">
                    <span class="badge bg-white text-primary me-2"><?= htmlspecialchars($course['category_name']) ?></span>
                    <span class="badge bg-white text-primary"><?= ucfirst($course['level']) ?></span>
                </div>
                
                <h1 class="display-4 fw-bold mb-3"><?= htmlspecialchars($course['title']) ?></h1>
                <p class="lead mb-4"><?= htmlspecialchars($course['short_description'] ?? '') ?></p>
                
                <div class="d-flex align-items-center gap-4 flex-wrap text-white">
                    <div>
                        <i class="fas fa-star text-warning"></i>
                        <strong><?= number_format($course['rating'], 1) ?></strong>
                        <span class="ms-1">(<?= $course['total_reviews'] ?> reviews)</span>
                    </div>
                    <div>
                        <i class="fas fa-users"></i>
                        <span class="ms-1"><?= $course['enrollments'] ?> students</span>
                    </div>
                    <div>
                        <i class="fas fa-clock"></i>
                        <span class="ms-1"><?= $course['duration'] ?? 'Self-paced' ?></span>
                    </div>
                    <div>
                        <i class="fas fa-globe"></i>
                        <span class="ms-1"><?= ucfirst($course['language']) ?></span>
                    </div>
                </div>
                
                <?php if ($course['instructor_name']): ?>
                <div class="mt-4">
                    <p class="mb-0">
                        <i class="fas fa-chalkboard-teacher me-2"></i>
                        Instructor: <strong><?= htmlspecialchars($course['instructor_name']) ?></strong>
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Course Content -->
<section class="course-content py-5">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 mb-4">
                <!-- Preview Video -->
                <?php if ($course['preview_video']): ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-0">
                        <div class="video-player">
                            <video controls poster="<?= UPLOAD_URL ?>/courses/<?= $course['thumbnail'] ?>">
                                <source src="<?= UPLOAD_URL ?>/courses/<?= $course['preview_video'] ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Course Description -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-3">About This Course</h3>
                        <div class="course-description">
                            <?= nl2br(htmlspecialchars($course['description'])) ?>
                        </div>
                    </div>
                </div>
                
                <!-- What You'll Learn -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-3">What You'll Learn</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Fundamental yoga principles</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Proper asana techniques</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Breathing exercises</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Meditation practices</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Philosophy and history</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Practical applications</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Reviews -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4">Student Reviews</h3>
                        
                        <?php if (empty($reviews)): ?>
                            <p class="text-muted">No reviews yet. Be the first to review this course!</p>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                            <div class="review-item mb-4 pb-4 border-bottom">
                                <div class="d-flex align-items-start">
                                    <img src="<?= UPLOAD_URL ?>/profiles/<?= $review['profile_pic'] ?? 'default-avatar.png' ?>" 
                                         alt="<?= htmlspecialchars($review['user_name']) ?>" 
                                         class="rounded-circle me-3" width="50" height="50"
                                         onerror="this.src='<?= ASSETS_URL ?>/images/default-avatar.png'">
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-0 fw-bold"><?= htmlspecialchars($review['user_name']) ?></h6>
                                                <div class="rating">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fas fa-star <?= $i <= $review['rating'] ? 'text-warning' : 'text-muted' ?> small"></i>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            <small class="text-muted"><?= timeAgo($review['created_at']) ?></small>
                                        </div>
                                        <p class="mb-0"><?= htmlspecialchars($review['review']) ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="course-sidebar sticky-top" style="top: 100px;">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-4">
                            <!-- Price -->
                            <div class="text-center mb-4">
                                <?php if ($course['is_free']): ?>
                                    <h2 class="fw-bold text-success mb-0">FREE</h2>
                                <?php else: ?>
                                    <?php if ($course['discount_price']): ?>
                                        <h2 class="fw-bold mb-0"><?= formatPrice($course['discount_price']) ?></h2>
                                        <p class="text-muted text-decoration-line-through mb-0"><?= formatPrice($course['price']) ?></p>
                                        <span class="badge bg-danger">
                                            Save <?= round((($course['price'] - $course['discount_price']) / $course['price']) * 100) ?>%
                                        </span>
                                    <?php else: ?>
                                        <h2 class="fw-bold mb-0"><?= formatPrice($course['price']) ?></h2>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Action Buttons -->
                            <?php if ($isEnrolled): ?>
                                <a href="my-courses.php?course=<?= $course['id'] ?>" class="btn btn-success w-100 py-3 mb-3">
                                    <i class="fas fa-play-circle me-2"></i>Continue Learning
                                </a>
                            <?php else: ?>
                                <?php if (isLoggedIn()): ?>
                                    <button class="btn btn-primary w-100 py-3 mb-2 add-to-cart-btn" data-course-id="<?= $course['id'] ?>">
                                        <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                    </button>
                                    <a href="checkout.php?course=<?= $course['id'] ?>" class="btn btn-outline-primary w-100 py-3 mb-3">
                                        <i class="fas fa-bolt me-2"></i>Buy Now
                                    </a>
                                <?php else: ?>
                                    <a href="login.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" class="btn btn-primary w-100 py-3 mb-3">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login to Enroll
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <!-- Course Includes -->
                            <div class="course-includes">
                                <h6 class="fw-bold mb-3">This course includes:</h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="fas fa-video text-primary me-2"></i>
                                        <?= $course['total_lessons'] ?? 10 ?> video lessons
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-infinity text-primary me-2"></i>
                                        Lifetime access
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-mobile-alt text-primary me-2"></i>
                                        Mobile & desktop access
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-certificate text-primary me-2"></i>
                                        Certificate of completion
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-download text-primary me-2"></i>
                                        Downloadable resources
                                    </li>
                                </ul>
                            </div>
                            
                            <!-- Share -->
                            <div class="mt-4 pt-4 border-top">
                                <h6 class="fw-bold mb-3">Share this course:</h6>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-outline-primary btn-sm flex-fill" onclick="shareContent('<?= htmlspecialchars($course['title']) ?>', '', window.location.href)">
                                        <i class="fas fa-share-alt"></i>
                                    </button>
                                    <button class="btn btn-outline-primary btn-sm flex-fill" onclick="copyToClipboard(window.location.href)">
                                        <i class="fas fa-link"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Courses -->
        <?php if (!empty($relatedCourses)): ?>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="fw-bold mb-4">Related Courses</h3>
            </div>
            <?php foreach ($relatedCourses as $related): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="course-card card h-100 shadow-sm border-0">
                    <div class="course-thumbnail">
                        <img src="<?= UPLOAD_URL ?>/courses/<?= $related['thumbnail'] ?? 'default-course.jpg' ?>" 
                             class="card-img-top" alt="<?= htmlspecialchars($related['title']) ?>"
                             onerror="this.src='<?= ASSETS_URL ?>/images/default-course.jpg'">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-2">
                            <a href="course-details.php?slug=<?= $related['slug'] ?>" class="text-decoration-none text-dark">
                                <?= htmlspecialchars($related['title']) ?>
                            </a>
                        </h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="price">
                                <span class="h6 mb-0 fw-bold"><?= formatPrice($related['price']) ?></span>
                            </div>
                            <a href="course-details.php?slug=<?= $related['slug'] ?>" class="btn btn-primary btn-sm">
                                View Details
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
