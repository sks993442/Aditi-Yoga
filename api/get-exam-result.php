<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    http_response_code(403);
    echo 'Unauthorized';
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    http_response_code(400);
    echo 'Invalid attempt ID';
    exit;
}

$db = Database::getInstance()->getConnection();

// Get exam attempt with details
$stmt = $db->prepare("
    SELECT
        ea.*,
        ep.title as exam_title,
        ep.exam_type,
        ep.total_marks as exam_total_marks,
        ep.duration_minutes,
        u.name as student_name,
        u.email as student_email,
        u.profile_pic
    FROM exam_attempts ea
    JOIN exam_papers ep ON ea.exam_paper_id = ep.id
    JOIN users u ON ea.user_id = u.id
    WHERE ea.id = ?
");
$stmt->execute([$id]);
$attempt = $stmt->fetch();

if (!$attempt) {
    http_response_code(404);
    echo 'Exam attempt not found';
    exit;
}

// Get exam questions and answers if completed
$answers = null;
if ($attempt['status'] == 'completed' && !empty($attempt['answers'])) {
    $answers = json_decode($attempt['answers'], true);
}

// Display result details
?>
<div class="result-details">
    <div class="row mb-4">
        <div class="col-md-6">
            <h6>Student Information</h6>
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?= UPLOAD_URL ?>/profiles/<?= $attempt['profile_pic'] ?: 'default-avatar.png' ?>"
                             alt="Profile" class="rounded-circle me-3" width="50" height="50"
                             onerror="this.src='<?= ASSETS_URL ?>/images/default-avatar.png'">
                        <div>
                            <h6 class="mb-0"><?= htmlspecialchars($attempt['student_name']) ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($attempt['student_email']) ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <h6>Exam Information</h6>
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title"><?= htmlspecialchars($attempt['exam_title']) ?></h6>
                    <p class="card-text">
                        <small class="text-muted">
                            Type: <strong><?= $attempt['exam_type'] ?></strong><br>
                            Duration: <strong><?= $attempt['duration_minutes'] ?> minutes</strong><br>
                            Total Marks: <strong><?= $attempt['exam_total_marks'] ?></strong>
                        </small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h6>Exam Results</h6>
            <div class="card">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <h3 class="text-primary"><?= ($attempt['score'] ?? 0) ?></h3>
                            <small class="text-muted">Score</small>
                        </div>
                        <div class="col-md-3">
                            <h3 class="text-success">
                                <?= $attempt['percentage'] ? number_format($attempt['percentage'], 1) . '%' : '-' ?>
                            </h3>
                            <small class="text-muted">Percentage</small>
                        </div>
                        <div class="col-md-3">
                            <h3 class="text-info">
                                <?= (isset($attempt['time_taken']) && $attempt['time_taken']) ? floor($attempt['time_taken'] / 60) . 'm ' . ($attempt['time_taken'] % 60) . 's' : '-' ?>
                            </h3>
                            <small class="text-muted">Time Taken</small>
                        </div>
                        <div class="col-md-3">
                            <h3 class="text-<?= $attempt['status'] == 'completed' ? 'success' : 'warning' ?>">
                                <?= ucfirst(str_replace('_', ' ', $attempt['status'])) ?>
                            </h3>
                            <small class="text-muted">Status</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($attempt['status'] == 'completed' && $answers): ?>
        <div class="row">
            <div class="col-12">
                <h6>Question Details</h6>
                <div class="accordion" id="questionsAccordion">
                    <?php
                    // Get questions for this exam
                    $stmt = $db->prepare("
                        SELECT * FROM exam_questions
                        WHERE exam_paper_id = ?
                        ORDER BY id
                    ");
                    $stmt->execute([$attempt['exam_paper_id']]);
                    $questions = $stmt->fetchAll();

                    foreach ($questions as $index => $question):
                        $qid = $question['id'];
                        $userAnswer = $answers[$qid] ?? null;
                        $isCorrect = $userAnswer == $question['correct_answer'];
                    ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button <?= $index > 0 ? 'collapsed' : '' ?>"
                                        type="button" data-bs-toggle="collapse"
                                        data-bs-target="#question<?= $qid ?>">
                                    <strong>Question <?= $index + 1 ?>:</strong>
                                    <span class="ms-2 badge bg-<?= $isCorrect ? 'success' : 'danger' ?>">
                                        <?= $isCorrect ? 'Correct' : 'Incorrect' ?>
                                    </span>
                                </button>
                            </h2>
                            <div id="question<?= $qid ?>" class="accordion-collapse collapse <?= $index == 0 ? 'show' : '' ?>">
                                <div class="accordion-body">
                                    <p class="mb-3"><strong><?= htmlspecialchars($question['question_text']) ?></strong></p>

                                    <?php if ($question['question_type'] == 'mcq'): ?>
                                        <div class="mb-3">
                                            <strong>Your Answer:</strong>
                                            <span class="badge bg-<?= $isCorrect ? 'success' : 'danger' ?> ms-2">
                                                <?= htmlspecialchars($userAnswer ?: 'Not answered') ?>
                                            </span>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Correct Answer:</strong>
                                            <span class="badge bg-success ms-2">
                                                <?= htmlspecialchars($question['correct_answer']) ?>
                                            </span>
                                        </div>
                                        <?php if (!empty($question['option_a'])): ?>
                                            <div class="options">
                                                <strong>Options:</strong>
                                                <ul class="list-unstyled ms-3">
                                                    <li>A. <?= htmlspecialchars($question['option_a']) ?></li>
                                                    <li>B. <?= htmlspecialchars($question['option_b']) ?></li>
                                                    <li>C. <?= htmlspecialchars($question['option_c']) ?></li>
                                                    <li>D. <?= htmlspecialchars($question['option_d']) ?></li>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="mb-3">
                                            <strong>Your Answer:</strong>
                                            <div class="border p-2 rounded bg-light">
                                                <?= nl2br(htmlspecialchars($userAnswer ?: 'Not answered')) ?>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Correct Answer:</strong>
                                            <div class="border p-2 rounded bg-success bg-opacity-10">
                                                <?= nl2br(htmlspecialchars($question['correct_answer'])) ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($question['explanation'])): ?>
                                        <div class="mb-3">
                                            <strong>Explanation:</strong>
                                            <div class="border p-2 rounded bg-info bg-opacity-10">
                                                <?= nl2br(htmlspecialchars($question['explanation'])) ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row mt-3">
        <div class="col-12">
            <div class="d-flex justify-content-between text-muted small">
                <span>Started: <?= $attempt['started_at'] ? date('M d, Y H:i', strtotime($attempt['started_at'])) : '-' ?></span>
                <span>Completed: <?= $attempt['completed_at'] ? date('M d, Y H:i', strtotime($attempt['completed_at'])) : '-' ?></span>
            </div>
        </div>
    </div>
</div>
