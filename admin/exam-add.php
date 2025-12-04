<?php
$pageTitle = 'Add Exam Paper - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_exam'])) {
    try {
        $title = trim($_POST['title']);
        $exam_type = $_POST['exam_type'];
        $year = intval($_POST['year']);
        $duration_minutes = intval($_POST['duration_minutes']);
        $total_marks = intval($_POST['total_marks']);
        $is_mock_test = isset($_POST['is_mock_test']) ? 1 : 0;
        
        // Handle file uploads
        $paper_file = '';
        $solution_file = '';
        
        if (isset($_FILES['paper_file']) && $_FILES['paper_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/exams/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['paper_file']['name'], PATHINFO_EXTENSION));
            if ($fileExtension === 'pdf') {
                $paper_file = 'paper_' . uniqid() . '_' . time() . '.pdf';
                move_uploaded_file($_FILES['paper_file']['tmp_name'], $uploadDir . $paper_file);
            }
        }
        
        if (isset($_FILES['solution_file']) && $_FILES['solution_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/exams/';
            $fileExtension = strtolower(pathinfo($_FILES['solution_file']['name'], PATHINFO_EXTENSION));
            if ($fileExtension === 'pdf') {
                $solution_file = 'solution_' . uniqid() . '_' . time() . '.pdf';
                move_uploaded_file($_FILES['solution_file']['tmp_name'], $uploadDir . $solution_file);
            }
        }
        
        // Insert exam paper
        $stmt = $db->prepare("
            INSERT INTO exam_papers (
                title, exam_type, year, duration_minutes, total_marks,
                paper_file, solution_file, is_mock_test, status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')
        ");
        
        $stmt->execute([
            $title, $exam_type, $year, $duration_minutes, $total_marks,
            $paper_file, $solution_file, $is_mock_test
        ]);
        
        $exam_id = $db->lastInsertId();
        
        $_SESSION['success_message'] = 'Exam paper added successfully! Now add questions.';
        redirect('/admin/exam-questions-add.php?exam_id=' . $exam_id);
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error adding exam: ' . $e->getMessage();
    }
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-file-alt me-2"></i>Add New Exam Paper</h2>
            <p class="text-muted mb-0">Add exam paper details and upload PDF files</p>
        </div>
        <a href="exam-vault.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Exam Vault
        </a>
    </div>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $_SESSION['error_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Exam Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Exam Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required 
                                   placeholder="e.g., UGC NET Yoga - June 2025 Morning Shift">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Exam Type <span class="text-danger">*</span></label>
                                <select name="exam_type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option value="YCB">YCB (Yoga Certification Board)</option>
                                    <option value="UGC-NET">UGC-NET Yoga</option>
                                    <option value="NIOS">NIOS</option>
                                    <option value="University">University Exam</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Year <span class="text-danger">*</span></label>
                                <input type="number" name="year" class="form-control" required 
                                       min="2000" max="2030" value="2025" placeholder="2025">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Duration (minutes) <span class="text-danger">*</span></label>
                                <input type="number" name="duration_minutes" class="form-control" required 
                                       min="30" placeholder="180">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Total Marks <span class="text-danger">*</span></label>
                                <input type="number" name="total_marks" class="form-control" required 
                                       min="1" placeholder="100">
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_mock_test" id="is_mock_test">
                                <label class="form-check-label" for="is_mock_test">
                                    This is a mock test (students can attempt online)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-file-pdf me-2"></i>Upload Files</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Question Paper (PDF)</label>
                            <input type="file" name="paper_file" class="form-control" accept=".pdf">
                            <small class="text-muted">Upload the question paper PDF</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Solution/Answer Key (PDF)</label>
                            <input type="file" name="solution_file" class="form-control" accept=".pdf">
                            <small class="text-muted">Upload the solution PDF (optional)</small>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm bg-info bg-opacity-10">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="fas fa-info-circle text-info me-2"></i>Next Steps</h6>
                        <ol class="small mb-0 ps-3">
                            <li class="mb-2">Fill in exam details</li>
                            <li class="mb-2">Upload PDF files (optional)</li>
                            <li class="mb-2">Click "Add Exam Paper"</li>
                            <li>Add individual questions (if mock test)</li>
                        </ol>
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
                    <button type="submit" name="add_exam" class="btn btn-primary btn-lg">
                        <i class="fas fa-check me-2"></i>Add Exam Paper
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/admin-footer.php'; ?>
