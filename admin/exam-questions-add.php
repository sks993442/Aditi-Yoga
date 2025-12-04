<?php
$pageTitle = 'Add Exam Questions - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();
$exam_id = $_GET['exam_id'] ?? 0;

// Get exam details
$stmt = $db->prepare("SELECT * FROM exam_papers WHERE id = ?");
$stmt->execute([$exam_id]);
$exam = $stmt->fetch();

if (!$exam) {
    $_SESSION['error_message'] = 'Exam not found';
    redirect('/admin/exam-vault.php');
}

// Handle single question addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
    try {
        $question_text = trim($_POST['question_text']);
        $question_type = $_POST['question_type'];
        $option_a = trim($_POST['option_a'] ?? '');
        $option_b = trim($_POST['option_b'] ?? '');
        $option_c = trim($_POST['option_c'] ?? '');
        $option_d = trim($_POST['option_d'] ?? '');
        $correct_answer = trim($_POST['correct_answer']);
        $explanation = trim($_POST['explanation'] ?? '');
        $marks = intval($_POST['marks']);
        
        $stmt = $db->prepare("
            INSERT INTO exam_questions (
                exam_paper_id, question_text, question_type,
                option_a, option_b, option_c, option_d,
                correct_answer, explanation, marks
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $exam_id, $question_text, $question_type,
            $option_a, $option_b, $option_c, $option_d,
            $correct_answer, $explanation, $marks
        ]);
        
        $_SESSION['success_message'] = 'Question added successfully!';
        // Redirect to same page to add more questions
        redirect('/admin/exam-questions-add.php?exam_id=' . $exam_id);
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error adding question: ' . $e->getMessage();
    }
}

// Get existing questions count
$stmt = $db->prepare("SELECT COUNT(*) FROM exam_questions WHERE exam_paper_id = ?");
$stmt->execute([$exam_id]);
$question_count = $stmt->fetchColumn();

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-question-circle me-2"></i>Add Questions</h2>
            <p class="text-muted mb-0"><?= htmlspecialchars($exam['title']) ?></p>
        </div>
        <div>
            <a href="exam-bulk-import.php?exam_id=<?= $exam_id ?>" class="btn btn-info me-2">
                <i class="fas fa-file-import me-2"></i>Bulk Import
            </a>
            <a href="exam-multi-add.php?exam_id=<?= $exam_id ?>" class="btn btn-warning me-2">
                <i class="fas fa-layer-group me-2"></i>Add 10 at Once
            </a>
            <a href="exam-vault.php" class="btn btn-success me-2">
                <i class="fas fa-check me-2"></i>Done
            </a>
            <a href="exam-vault.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
        </div>
    </div>

    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Questions Added: <?= $question_count ?></strong> | 
        Total Marks: <?= $exam['total_marks'] ?> | 
        Duration: <?= $exam['duration_minutes'] ?> minutes
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $_SESSION['success_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $_SESSION['error_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <form method="POST" id="questionForm">
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Question Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Question Type <span class="text-danger">*</span></label>
                            <select name="question_type" id="question_type" class="form-select" required>
                                <option value="mcq">Multiple Choice (MCQ)</option>
                                <option value="true_false">True/False</option>
                                <option value="short_answer">Short Answer</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Question Text <span class="text-danger">*</span></label>
                            <textarea name="question_text" class="form-control" rows="4" required 
                                      placeholder="Enter the question here..."></textarea>
                        </div>

                        <div id="mcqOptions">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Option A</label>
                                    <input type="text" name="option_a" class="form-control" 
                                           placeholder="Option A">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Option B</label>
                                    <input type="text" name="option_b" class="form-control" 
                                           placeholder="Option B">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Option C</label>
                                    <input type="text" name="option_c" class="form-control" 
                                           placeholder="Option C">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Option D</label>
                                    <input type="text" name="option_d" class="form-control" 
                                           placeholder="Option D">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Correct Answer <span class="text-danger">*</span></label>
                                <input type="text" name="correct_answer" class="form-control" required 
                                       placeholder="e.g., A or True or Short answer text">
                                <small class="text-muted">For MCQ: A, B, C, or D | For True/False: True or False</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Marks <span class="text-danger">*</span></label>
                                <input type="number" name="marks" class="form-control" required 
                                       min="1" value="1">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Explanation (Optional)</label>
                            <textarea name="explanation" class="form-control" rows="3" 
                                      placeholder="Explain why this is the correct answer..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Quick Tips</h5>
                    </div>
                    <div class="card-body">
                        <ul class="small mb-0">
                            <li class="mb-2">Write clear, concise questions</li>
                            <li class="mb-2">For MCQ, provide 4 options (A, B, C, D)</li>
                            <li class="mb-2">Specify correct answer precisely</li>
                            <li class="mb-2">Add explanations to help students learn</li>
                            <li class="mb-2">Assign appropriate marks</li>
                            <li>Click "Add Question" to save and add more</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm bg-success bg-opacity-10">
                    <div class="card-body text-center">
                        <h3 class="fw-bold mb-2"><?= $question_count ?></h3>
                        <p class="text-muted mb-0">Questions Added</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="exam-vault.php" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" name="add_question" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i>Add Question & Continue
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// Show/hide options based on question type
document.getElementById('question_type').addEventListener('change', function() {
    const mcqOptions = document.getElementById('mcqOptions');
    if (this.value === 'mcq') {
        mcqOptions.style.display = 'block';
    } else {
        mcqOptions.style.display = 'none';
    }
});
</script>

<?php include 'includes/admin-footer.php'; ?>
