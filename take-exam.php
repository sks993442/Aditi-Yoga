<?php
$pageTitle = 'Take Exam - Aditi Yoga';
require_once __DIR__ . '/config/config.php';

if (!isLoggedIn()) {
    redirect('login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
}

$db = Database::getInstance()->getConnection();
$exam_id = $_GET['id'] ?? 0;

// Get exam details
$stmt = $db->prepare("SELECT * FROM exam_papers WHERE id = ? AND is_mock_test = 1");
$stmt->execute([$exam_id]);
$exam = $stmt->fetch();

if (!$exam) {
    $_SESSION['error_message'] = 'Exam not found or not available for online testing.';
    redirect('exam-vault.php');
}

// Check if user already attempted this exam
$stmt = $db->prepare("SELECT * FROM exam_attempts WHERE exam_paper_id = ? AND user_id = ?");
$stmt->execute([$exam_id, $_SESSION['user_id']]);
$existing_attempt = $stmt->fetch();

if ($existing_attempt && $existing_attempt['status'] === 'completed') {
    $_SESSION['error_message'] = 'You have already completed this exam.';
    redirect('exam-vault.php');
}

// Get exam questions
$stmt = $db->prepare("SELECT * FROM exam_questions WHERE exam_paper_id = ? ORDER BY id");
$stmt->execute([$exam_id]);
$questions = $stmt->fetchAll();

if (empty($questions)) {
    $_SESSION['error_message'] = 'This exam has no questions yet.';
    redirect('exam-vault.php');
}

// Get current question index
$q = $_GET['q'] ?? null;
$current_q_index = intval($q ?? 0);
$is_final = ($q === 'final');

if (!$is_final && ($current_q_index < 0 || $current_q_index >= count($questions))) {
    $current_q_index = 0;
}
$current_question = $is_final ? null : $questions[$current_q_index];

// Handle answering a question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer_question'])) {
    $question_id = intval($_POST['question_id']);
    $answer = trim($_POST['answer'] ?? '');
    
    // Save to session
    if (!isset($_SESSION['exam_answers'])) $_SESSION['exam_answers'] = [];
    if (!isset($_SESSION['exam_answers'][$exam_id])) $_SESSION['exam_answers'][$exam_id] = [];
    $_SESSION['exam_answers'][$exam_id][$question_id] = $answer;
    
    // Redirect to next
    $next_index = $current_q_index + 1;
    if ($next_index < count($questions)) {
        header("Location: take-exam.php?id=$exam_id&q=$next_index");
        exit;
    } else {
        header("Location: take-exam.php?id=$exam_id&q=final");
        exit;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_exam'])) {
    $answers = $_SESSION['exam_answers'][$exam_id] ?? [];
    $time_taken = intval($_POST['time_taken'] ?? 0);

    // Calculate score
    $total_score = 0;
    $total_marks = 0;

    foreach ($questions as $question) {
        $total_marks += $question['marks'];
        $user_answer = trim($answers[$question['id']] ?? '');
        if (strtolower($user_answer) === strtolower($question['correct_answer'])) {
            $total_score += $question['marks'];
        }
    }

    $percentage = $total_marks > 0 ? round(($total_score / $total_marks) * 100, 2) : 0;

    // Save or update attempt with error handling
    try {
        if ($existing_attempt) {
            $stmt = $db->prepare("
                UPDATE exam_attempts
                SET score = ?, total_marks = ?, percentage = ?, time_taken_minutes = ?, answers = ?, status = 'completed', completed_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$total_score, $total_marks, $percentage, $time_taken, json_encode($answers), $existing_attempt['id']]);
            $attempt_id = $existing_attempt['id'];
        } else {
            $stmt = $db->prepare("
                INSERT INTO exam_attempts (exam_paper_id, user_id, score, total_marks, percentage, time_taken_minutes, answers, status, completed_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'completed', NOW())
            ");
            $stmt->execute([$exam_id, $_SESSION['user_id'], $total_score, $total_marks, $percentage, $time_taken, json_encode($answers)]);
            $attempt_id = $db->lastInsertId();
        }

        // Verify the operation succeeded
        if (!$attempt_id) {
            throw new Exception('Failed to save exam attempt');
        }

        // Clear session answers
        unset($_SESSION['exam_answers'][$exam_id]);

        // Redirect to results
        redirect("exam-result.php?attempt_id=" . $attempt_id);

    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error submitting exam: ' . $e->getMessage();
        error_log('Exam submission error: ' . $e->getMessage());
        redirect('take-exam.php?id=' . $exam_id . '&q=final');
    }
}

// Start or resume attempt
if (!$existing_attempt) {
    $stmt = $db->prepare("
        INSERT INTO exam_attempts (exam_paper_id, user_id, status, started_at)
        VALUES (?, ?, 'in_progress', NOW())
    ");
    $stmt->execute([$exam_id, $_SESSION['user_id']]);
    $attempt_id = $db->lastInsertId();
} else {
    $attempt_id = $existing_attempt['id'];
}

// Get remaining time (if applicable)
$remaining_time = null;
if ($exam['duration_minutes'] > 0) {
    $elapsed_time = 0;
    if ($existing_attempt) {
        $started_at = strtotime($existing_attempt['started_at']);
        $elapsed_time = time() - $started_at;
    }
    $remaining_time = max(0, ($exam['duration_minutes'] * 60) - $elapsed_time);
}

include __DIR__ . '/includes/header.php';
?>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= $_SESSION['error_message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $_SESSION['success_message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Exam Header -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1"><i class="fas fa-clipboard-check me-2"></i><?= htmlspecialchars($exam['title']) ?></h4>
                            <?php if (!$is_final): ?>
                                <small>Question <?= $current_q_index + 1 ?> of <?= count($questions) ?> | Total Marks: <?= $exam['total_marks'] ?></small>
                            <?php else: ?>
                                <small>All Questions Answered | Total Marks: <?= $exam['total_marks'] ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold">Duration: <?= $exam['duration_minutes'] ?> minutes</div>
                            <?php if ($remaining_time !== null): ?>
                                <div id="timer" class="text-warning fw-bold" data-remaining="<?= $remaining_time ?>"></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Instructions:</strong> Answer the question and click "Next" to proceed to the next question. You cannot go back to previous questions.
                        <?php if ($remaining_time !== null): ?>
                            The timer will auto-submit when time runs out.
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Questions -->
            <?php if (!$is_final): ?>
                <form id="examForm" method="POST">
                    <input type="hidden" name="question_id" value="<?= $current_question['id'] ?>">
                    
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <span class="badge bg-primary me-2">Q<?= $current_q_index + 1 ?></span>
                                <?= htmlspecialchars($current_question['question_text']) ?>
                                <small class="text-muted ms-2">(<?= $current_question['marks'] ?> marks)</small>
                            </h6>
                        </div>
                        <div class="card-body">
                            <?php if ($current_question['question_type'] === 'mcq'): ?>
                                <div class="row">
                                    <?php if ($current_question['option_a']): ?>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="answer"
                                                       value="A" id="q<?= $current_question['id'] ?>_a">
                                                <label class="form-check-label" for="q<?= $current_question['id'] ?>_a">
                                                    <strong>A.</strong> <?= htmlspecialchars($current_question['option_a']) ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($current_question['option_b']): ?>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="answer"
                                                       value="B" id="q<?= $current_question['id'] ?>_b">
                                                <label class="form-check-label" for="q<?= $current_question['id'] ?>_b">
                                                    <strong>B.</strong> <?= htmlspecialchars($current_question['option_b']) ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($current_question['option_c']): ?>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="answer"
                                                       value="C" id="q<?= $current_question['id'] ?>_c">
                                                <label class="form-check-label" for="q<?= $current_question['id'] ?>_c">
                                                    <strong>C.</strong> <?= htmlspecialchars($current_question['option_c']) ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($current_question['option_d']): ?>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="answer"
                                                       value="D" id="q<?= $current_question['id'] ?>_d">
                                                <label class="form-check-label" for="q<?= $current_question['id'] ?>_d">
                                                    <strong>D.</strong> <?= htmlspecialchars($current_question['option_d']) ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php elseif ($current_question['question_type'] === 'true_false'): ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="answer"
                                                   value="True" id="q<?= $current_question['id'] ?>_true">
                                            <label class="form-check-label" for="q<?= $current_question['id'] ?>_true">
                                                <strong>True</strong>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="answer"
                                                   value="False" id="q<?= $current_question['id'] ?>_false">
                                            <label class="form-check-label" for="q<?= $current_question['id'] ?>_false">
                                                <strong>False</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            <?php else: // short_answer ?>
                                <div class="mb-3">
                                    <textarea class="form-control" name="answer"
                                              rows="3" placeholder="Type your answer here..."></textarea>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Next Button -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <button type="submit" name="answer_question" class="btn btn-primary btn-lg">
                                <i class="fas fa-arrow-right me-2"></i>Next Question
                            </button>
                            <p class="text-muted mt-2 mb-0">Answer the question to proceed</p>
                        </div>
                    </div>
                </form>
            <?php else: ?>
                <!-- Final Submit -->
                <form id="examForm" method="POST">
                    <input type="hidden" name="time_taken" id="time_taken" value="0">
                    
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h5 class="mb-3">All Questions Completed</h5>
                            <p class="text-muted mb-4">You have answered all questions. Click "Submit Exam" to finish and see your results.</p>
                            <button type="submit" name="submit_exam" class="btn btn-success btn-lg">
                                <i class="fas fa-check-circle me-2"></i>Submit Exam
                            </button>
                            <p class="text-muted mt-2 mb-0">Make sure all answers are correct before submitting</p>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Timer functionality
<?php if ($remaining_time !== null): ?>
let remainingTime = <?= $remaining_time ?>;
const timerElement = document.getElementById('timer');

function updateTimer() {
    const minutes = Math.floor(remainingTime / 60);
    const seconds = remainingTime % 60;
    timerElement.textContent = `Time Left: ${minutes}:${seconds.toString().padStart(2, '0')}`;

    if (remainingTime <= 300) { // 5 minutes warning
        timerElement.className = 'text-danger fw-bold';
    }

    if (remainingTime <= 0) {
        document.getElementById('examForm').submit();
        return;
    }

    remainingTime--;
    setTimeout(updateTimer, 1000);
}

updateTimer();
<?php endif; ?>

// Track time taken
let startTime = Date.now();
setInterval(() => {
    const elapsed = Math.floor((Date.now() - startTime) / 1000);
    document.getElementById('time_taken').value = elapsed;
}, 1000);

// Question navigation (optional enhancement)
function scrollToQuestion(questionId) {
    document.getElementById('question-' + questionId).scrollIntoView({ behavior: 'smooth' });
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
