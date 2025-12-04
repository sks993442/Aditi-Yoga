<?php
$pageTitle = 'Add Multiple Questions - Admin Panel';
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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_multiple'])) {
    try {
        $added = 0;
        
        for ($i = 1; $i <= 10; $i++) {
            $question_text = trim($_POST["question_text_$i"] ?? '');
            
            // Skip empty questions
            if (empty($question_text)) continue;
            
            $question_type = $_POST["question_type_$i"] ?? 'mcq';
            $option_a = trim($_POST["option_a_$i"] ?? '');
            $option_b = trim($_POST["option_b_$i"] ?? '');
            $option_c = trim($_POST["option_c_$i"] ?? '');
            $option_d = trim($_POST["option_d_$i"] ?? '');
            $correct_answer = trim($_POST["correct_answer_$i"] ?? '');
            $marks = intval($_POST["marks_$i"] ?? 1);
            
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
                $correct_answer, '', $marks
            ]);
            
            $added++;
        }
        
        $_SESSION['success_message'] = "Successfully added {$added} questions!";
        redirect('/admin/exam-multi-add.php?exam_id=' . $exam_id);
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error adding questions: ' . $e->getMessage();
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
            <h2 class="mb-1"><i class="fas fa-layer-group me-2"></i>Add 10 Questions at Once</h2>
            <p class="text-muted mb-0"><?= htmlspecialchars($exam['title']) ?> | Questions: <?= $question_count ?></p>
        </div>
        <div>
            <a href="exam-bulk-import.php?exam_id=<?= $exam_id ?>" class="btn btn-info me-2">
                <i class="fas fa-file-import me-2"></i>Bulk Import
            </a>
            <a href="exam-questions-add.php?exam_id=<?= $exam_id ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Single Question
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

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $_SESSION['error_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <form method="POST" id="multiQuestionForm">
        <?php for ($i = 1; $i <= 10; $i++): ?>
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Question <?= $i ?></h6>
                    <select name="question_type_<?= $i ?>" class="form-select form-select-sm w-auto question-type" data-index="<?= $i ?>">
                        <option value="mcq">MCQ</option>
                        <option value="true_false">True/False</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-8 mb-3">
                        <textarea name="question_text_<?= $i ?>" class="form-control" rows="2" 
                                  placeholder="Enter question text..."></textarea>
                    </div>
                    <div class="col-lg-4">
                        <div class="row">
                            <div class="col-6 mb-2">
                                <input type="text" name="correct_answer_<?= $i ?>" class="form-control form-control-sm" 
                                       placeholder="Answer (A/B/C/D)">
                            </div>
                            <div class="col-6 mb-2">
                                <input type="number" name="marks_<?= $i ?>" class="form-control form-control-sm" 
                                       value="1" min="1" placeholder="Marks">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mcq-options-<?= $i ?>">
                    <div class="col-md-3">
                        <input type="text" name="option_a_<?= $i ?>" class="form-control form-control-sm" 
                               placeholder="Option A">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="option_b_<?= $i ?>" class="form-control form-control-sm" 
                               placeholder="Option B">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="option_c_<?= $i ?>" class="form-control form-control-sm" 
                               placeholder="Option C">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="option_d_<?= $i ?>" class="form-control form-control-sm" 
                               placeholder="Option D">
                    </div>
                </div>
            </div>
        </div>
        <?php endfor; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Leave questions blank to skip. Only filled questions will be saved.
                        </small>
                    </div>
                    <div>
                        <a href="exam-vault.php" class="btn btn-secondary me-2">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                        <button type="submit" name="add_multiple" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i>Save All Questions
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// Show/hide MCQ options based on question type
document.querySelectorAll('.question-type').forEach(select => {
    select.addEventListener('change', function() {
        const index = this.dataset.index;
        const mcqOptions = document.querySelector(`.mcq-options-${index}`);
        
        if (this.value === 'mcq') {
            mcqOptions.style.display = 'flex';
        } else {
            mcqOptions.style.display = 'none';
        }
    });
});

// Auto-save to localStorage on input
let saveTimeout;
document.querySelectorAll('input, textarea, select').forEach(element => {
    element.addEventListener('input', function() {
        clearTimeout(saveTimeout);
        saveTimeout = setTimeout(() => {
            localStorage.setItem('exam_draft_' + <?= $exam_id ?>, 
                new FormData(document.getElementById('multiQuestionForm')));
        }, 1000);
    });
});
</script>

<style>
.card {
    transition: box-shadow 0.2s;
}
.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15) !important;
}
</style>

<?php include 'includes/admin-footer.php'; ?>
