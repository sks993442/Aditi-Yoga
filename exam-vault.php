<?php
require_once __DIR__ . '/config/config.php';

$db = Database::getInstance()->getConnection();

// Get exam type filter
$examType = $_GET['type'] ?? '';

// Build query
$where = "status = 'active'";
$params = [];

if ($examType) {
    $where .= " AND exam_type = ?";
    $params[] = $examType;
}

// Fetch exam papers
$stmt = $db->prepare("SELECT * FROM exam_papers WHERE $where ORDER BY year DESC, id DESC");
$stmt->execute($params);
$examPapers = $stmt->fetchAll();

// Get user's exam attempts if logged in
$userAttempts = [];
if (isLoggedIn()) {
    $stmt = $db->prepare("
        SELECT exam_paper_id, MAX(percentage) as best_score, COUNT(*) as attempts 
        FROM exam_attempts 
        WHERE user_id = ? AND status = 'completed' 
        GROUP BY exam_paper_id
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $attempts = $stmt->fetchAll();
    foreach ($attempts as $attempt) {
        $userAttempts[$attempt['exam_paper_id']] = $attempt;
    }
}

$pageTitle = 'Exam Vault - ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="page-header bg-gradient py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-white">
                <h1 class="display-4 fw-bold mb-3">Exam Vault</h1>
                <p class="lead mb-0">Previous year papers, mock tests, and solved keys</p>
            </div>
        </div>
    </div>
</section>

<!-- Exam Types Filter -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="d-flex gap-2 flex-wrap justify-content-center">
            <a href="aditi-yogaexam-vault.php" class="btn <?= empty($examType) ? 'btn-primary' : 'btn-outline-primary' ?>">
                All Exams
            </a>
            <a href="aditi-yogaexam-vault.php?type=YCB" class="btn <?= $examType === 'YCB' ? 'btn-primary' : 'btn-outline-primary' ?>">
                YCB
            </a>
            <a href="aditi-yogaexam-vault.php?type=UGC-NET" class="btn <?= $examType === 'UGC-NET' ? 'btn-primary' : 'btn-outline-primary' ?>">
                UGC-NET
            </a>
            <a href="aditi-yogaexam-vault.php?type=NIOS" class="btn <?= $examType === 'NIOS' ? 'btn-primary' : 'btn-outline-primary' ?>">
                NIOS
            </a>
            <a href="aditi-yogaexam-vault.php?type=University" class="btn <?= $examType === 'University' ? 'btn-primary' : 'btn-outline-primary' ?>">
                University
            </a>
        </div>
    </div>
</section>

<!-- Exam Papers -->
<section class="py-5">
    <div class="container">
        <?php if (empty($examPapers)): ?>
            <div class="text-center py-5">
                <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                <h4>No exam papers available</h4>
                <p class="text-muted">Check back soon for new papers</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($examPapers as $paper): ?>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge bg-primary mb-2"><?= $paper['exam_type'] ?></span>
                                    <?php if ($paper['is_mock_test']): ?>
                                        <span class="badge bg-success mb-2">Mock Test</span>
                                    <?php endif; ?>
                                    <?php if ($paper['solution_file']): ?>
                                        <span class="badge bg-info mb-2">Solutions Available</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-end">
                                    <?php if ($paper['year']): ?>
                                        <h6 class="mb-0 fw-bold"><?= $paper['year'] ?></h6>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <h5 class="fw-bold mb-3"><?= htmlspecialchars($paper['title']) ?></h5>
                            
                            <div class="d-flex gap-3 mb-3 text-muted small">
                                <?php if ($paper['duration_minutes']): ?>
                                    <span><i class="fas fa-clock me-1"></i><?= $paper['duration_minutes'] ?> mins</span>
                                <?php endif; ?>
                                <?php if ($paper['total_marks']): ?>
                                    <span><i class="fas fa-star me-1"></i><?= $paper['total_marks'] ?> marks</span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (isset($userAttempts[$paper['id']])): ?>
                                <div class="alert alert-success mb-3">
                                    <small>
                                        <i class="fas fa-check-circle me-1"></i>
                                        Best Score: <strong><?= number_format($userAttempts[$paper['id']]['best_score'], 1) ?>%</strong>
                                        (<?= $userAttempts[$paper['id']]['attempts'] ?> attempts)
                                    </small>
                                </div>
                            <?php endif; ?>
                            
                            <div class="d-flex gap-2">
                                <?php if ($paper['is_mock_test']): ?>
                                    <?php if (isLoggedIn()): ?>
                                        <a href="aditi-yogatake-exam.php?id=<?= $paper['id'] ?>" class="btn btn-primary flex-fill">
                                            <i class="fas fa-play me-2"></i>Start Test
                                        </a>
                                    <?php else: ?>
                                        <a href="login.php?redirect=<?= urlencode('aditi-yogatake-exam.php?id=' . $paper['id']) ?>" class="btn btn-primary flex-fill">
                                            <i class="fas fa-sign-in-alt me-2"></i>Login to Start
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <?php if ($paper['paper_file']): ?>
                                    <a href="<?= UPLOAD_URL ?>/exams/<?= $paper['paper_file'] ?>" 
                                       class="btn btn-outline-primary flex-fill" download>
                                        <i class="fas fa-download me-2"></i>Download Paper
                                    </a>
                                <?php endif; ?>
                                
                                <?php if ($paper['solution_file']): ?>
                                    <a href="<?= UPLOAD_URL ?>/exams/<?= $paper['solution_file'] ?>" 
                                       class="btn btn-outline-success flex-fill" download>
                                        <i class="fas fa-check me-2"></i>Solutions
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

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="fw-bold mb-3">Exam Preparation Features</h2>
                <p class="text-muted">Everything you need to ace your yoga certification exams</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-file-alt fa-2x text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Previous Papers</h5>
                    <p class="text-muted">Access years of past exam papers</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-clock fa-2x text-success"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Timed Tests</h5>
                    <p class="text-muted">Practice with real exam conditions</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-check-circle fa-2x text-warning"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Solved Keys</h5>
                    <p class="text-muted">Detailed solutions and explanations</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="text-center">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-chart-line fa-2x text-info"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Performance Tracking</h5>
                    <p class="text-muted">Monitor your progress over time</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <h2 class="fw-bold mb-3">Need Structured Exam Preparation?</h2>
                <p class="lead mb-0">Check out our comprehensive exam preparation courses</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="courses.php?category=exam-preparation" class="btn btn-light btn-lg px-5">
                    View Courses
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
