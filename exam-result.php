<?php
$pageTitle = 'Exam Results - Aditi Yoga';
require_once __DIR__ . '/config/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$db = Database::getInstance()->getConnection();
$attempt_id = $_GET['attempt_id'] ?? 0;

// Get attempt details
$stmt = $db->prepare("
    SELECT ea.*, ep.title as exam_title, ep.total_marks as exam_total_marks
    FROM exam_attempts ea
    JOIN exam_papers ep ON ea.exam_paper_id = ep.id
    WHERE ea.id = ? AND ea.user_id = ?
");
$stmt->execute([$attempt_id, $_SESSION['user_id']]);
$attempt = $stmt->fetch();

if (!$attempt) {
    $_SESSION['error_message'] = 'Exam attempt not found.';
    redirect('dashboard.php');
}

// Get exam questions and user's answers (if stored)
$stmt = $db->prepare("SELECT * FROM exam_questions WHERE exam_paper_id = ? ORDER BY id");
$stmt->execute([$attempt['exam_paper_id']]);
$questions = $stmt->fetchAll();

// Calculate performance metrics
$score_percentage = $attempt['percentage'];
$grade = '';
$grade_color = '';

if ($score_percentage >= 90) {
    $grade = 'A+';
    $grade_color = 'success';
} elseif ($score_percentage >= 80) {
    $grade = 'A';
    $grade_color = 'success';
} elseif ($score_percentage >= 70) {
    $grade = 'B';
    $grade_color = 'info';
} elseif ($score_percentage >= 60) {
    $grade = 'C';
    $grade_color = 'warning';
} elseif ($score_percentage >= 50) {
    $grade = 'D';
    $grade_color = 'warning';
} else {
    $grade = 'F';
    $grade_color = 'danger';
}

include __DIR__ . '/includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <!-- Results Header -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-<?= $grade_color ?> text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1"><i class="fas fa-trophy me-2"></i>Exam Results</h3>
                            <h5 class="mb-0"><?= htmlspecialchars($attempt['exam_title']) ?></h5>
                        </div>
                        <div class="text-end">
                            <div class="display-4 fw-bold mb-0"><?= $score_percentage ?>%</div>
                            <div class="h5 mb-0">Grade: <?= $grade ?></div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="border-end">
                                <h4 class="text-primary mb-1"><?= $attempt['score'] ?>/<?= $attempt['exam_total_marks'] ?></h4>
                                <small class="text-muted">Score</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border-end">
                                <h4 class="text-success mb-1"><?= count($questions) ?></h4>
                                <small class="text-muted">Total Questions</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border-end">
                                <h4 class="text-info mb-1"><?= round($attempt['time_taken_minutes'] / 60, 1) ?> min</h4>
                                <small class="text-muted">Time Taken</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <h4 class="text-warning mb-1">
                                <?= date('M d, Y', strtotime($attempt['completed_at'])) ?>
                            </h4>
                            <small class="text-muted">Completed On</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Analysis -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Performance Breakdown</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="performanceChart" width="200" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-star me-2"></i>Grade Information</h6>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-<?= $grade_color ?>">
                                <h5 class="alert-heading">Grade: <?= $grade ?> (<?= $score_percentage ?>%)</h5>
                                <p class="mb-0">
                                    <?php if ($score_percentage >= 90): ?>
                                        Excellent! Outstanding performance. You've mastered this material.
                                    <?php elseif ($score_percentage >= 80): ?>
                                        Great job! Very good understanding of the concepts.
                                    <?php elseif ($score_percentage >= 70): ?>
                                        Good work! Solid performance with room for improvement.
                                    <?php elseif ($score_percentage >= 60): ?>
                                        Satisfactory. Review the material and try again.
                                    <?php elseif ($score_percentage >= 50): ?>
                                        Needs improvement. Consider additional study.
                                    <?php else: ?>
                                        Below passing. Please review the material thoroughly.
                                    <?php endif; ?>
                                </p>
                            </div>

                            <div class="mt-3">
                                <h6>Study Recommendations:</h6>
                                <ul class="small">
                                    <li>Review incorrect answers below</li>
                                    <li>Practice with similar questions</li>
                                    <li>Focus on weak areas</li>
                                    <li>Take practice tests regularly</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Question Review -->
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-list-check me-2"></i>Question Review</h6>
                </div>
                <div class="card-body">
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="question-review mb-4 p-3 border rounded">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="mb-0">
                                    <span class="badge bg-primary me-2">Q<?= $index + 1 ?></span>
                                    <?= htmlspecialchars($question['question_text']) ?>
                                </h6>
                                <span class="badge bg-secondary"><?= $question['marks'] ?> marks</span>
                            </div>

                            <div class="ms-4">
                                <?php if ($question['question_type'] === 'mcq'): ?>
                                    <div class="row">
                                        <?php if ($question['option_a']): ?>
                                            <div class="col-md-6 mb-1">
                                                <span class="fw-bold">A.</span> <?= htmlspecialchars($question['option_a']) ?>
                                                <?php if ($question['correct_answer'] === 'A'): ?>
                                                    <i class="fas fa-check text-success ms-2"></i>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($question['option_b']): ?>
                                            <div class="col-md-6 mb-1">
                                                <span class="fw-bold">B.</span> <?= htmlspecialchars($question['option_b']) ?>
                                                <?php if ($question['correct_answer'] === 'B'): ?>
                                                    <i class="fas fa-check text-success ms-2"></i>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($question['option_c']): ?>
                                            <div class="col-md-6 mb-1">
                                                <span class="fw-bold">C.</span> <?= htmlspecialchars($question['option_c']) ?>
                                                <?php if ($question['correct_answer'] === 'C'): ?>
                                                    <i class="fas fa-check text-success ms-2"></i>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($question['option_d']): ?>
                                            <div class="col-md-6 mb-1">
                                                <span class="fw-bold">D.</span> <?= htmlspecialchars($question['option_d']) ?>
                                                <?php if ($question['correct_answer'] === 'D'): ?>
                                                    <i class="fas fa-check text-success ms-2"></i>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php elseif ($question['question_type'] === 'true_false'): ?>
                                    <div class="mb-2">
                                        <strong>Correct Answer:</strong>
                                        <span class="text-success"><?= htmlspecialchars($question['correct_answer']) ?></span>
                                    </div>
                                <?php endif; ?>

                                <?php if ($question['explanation']): ?>
                                    <div class="mt-2 p-2 bg-light rounded">
                                        <strong>Explanation:</strong><br>
                                        <?= nl2br(htmlspecialchars($question['explanation'])) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Actions -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body text-center">
                    <a href="aditi-yogaexam-vault.php" class="btn btn-primary me-2">
                        <i class="fas fa-arrow-left me-2"></i>Back to Exam Vault
                    </a>
                    <a href="aditi-yogatake-exam.php?id=<?= $attempt['exam_paper_id'] ?>" class="btn btn-warning me-2">
                        <i class="fas fa-redo me-2"></i>Retake Exam
                    </a>
                    <a href="dashboard.php" class="btn btn-success">
                        <i class="fas fa-home me-2"></i>Go to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Performance Chart
const ctx = document.getElementById('performanceChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Correct', 'Incorrect'],
        datasets: [{
            data: [<?= $attempt['score'] ?>, <?= $attempt['exam_total_marks'] - $attempt['score'] ?>],
            backgroundColor: ['#28a745', '#dc3545'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
