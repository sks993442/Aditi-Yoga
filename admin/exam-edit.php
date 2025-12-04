<?php
$pageTitle = 'Edit Exam - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();
$exam_id = $_GET['id'] ?? 0;

// Get exam details
$stmt = $db->prepare("SELECT * FROM exam_papers WHERE id = ?");
$stmt->execute([$exam_id]);
$exam = $stmt->fetch();

if (!$exam) {
    $_SESSION['error_message'] = 'Exam not found';
    redirect('exam-vault.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_exam'])) {
    try {
        $title = trim($_POST['title']);
        $exam_type = $_POST['exam_type'];
        $year = intval($_POST['year']);
        $duration_minutes = intval($_POST['duration_minutes']);
        $total_marks = intval($_POST['total_marks']);
        $is_mock_test = isset($_POST['is_mock_test']) ? 1 : 0;
        $status = $_POST['status'] ?? 'active';
        
        // Handle file uploads
        $paper_file = $exam['paper_file'];
        $solution_file = $exam['solution_file'];
        
        if (isset($_FILES['paper_file']) && $_FILES['paper_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/exams/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['paper_file']['name'], PATHINFO_EXTENSION));
            if ($fileExtension === 'pdf') {
                // Delete old file if exists
                if ($paper_file && file_exists($uploadDir . $paper_file)) {
                    unlink($uploadDir . $paper_file);
                }
                
                $paper_file = 'paper_' . uniqid() . '_' . time() . '.pdf';
                move_uploaded_file($_FILES['paper_file']['tmp_name'], $uploadDir . $paper_file);
            }
        }
        
        if (isset($_FILES['solution_file']) && $_FILES['solution_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/exams/';
            $fileExtension = strtolower(pathinfo($_FILES['solution_file']['name'], PATHINFO_EXTENSION));
            if ($fileExtension === 'pdf') {
                // Delete old file if exists
                if ($solution_file && file_exists($uploadDir . $solution_file)) {
                    unlink($uploadDir . $solution_file);
                }
                
                $solution_file = 'solution_' . uniqid() . '_' . time() . '.pdf';
                move_uploaded_file($_FILES['solution_file']['tmp_name'], $uploadDir . $solution_file);
            }
        }
        
        // Update exam paper
        $stmt = $db->prepare("
            UPDATE exam_papers 
            SET title = ?, exam_type = ?, year = ?, duration_minutes = ?, 
                total_marks = ?, paper_file = ?, solution_file = ?, 
                is_mock_test = ?, status = ?
            WHERE id = ?
        ");
        
        $stmt->execute([
            $title, $exam_type, $year, $duration_minutes, 
            $total_marks, $paper_file, $solution_file, 
            $is_mock_test, $status, $exam_id
        ]);
        
        $_SESSION['success_message'] = 'Exam updated successfully!';
        redirect('exam-vault.php');
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error updating exam: ' . $e->getMessage();
    }
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-edit me-2"></i>Edit Exam</h2>
            <p class="text-muted mb-0">Update exam details and files</p>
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
                                   value="<?= htmlspecialchars($exam['title']) ?>" 
                                   placeholder="e.g., UGC NET Yoga - June 2025 Morning Shift">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Exam Type <span class="text-danger">*</span></label>
                                <select name="exam_type" class="form-select" required>
                                    <option value="YCB" <?= $exam['exam_type'] === 'YCB' ? 'selected' : '' ?>>YCB (Yoga Certification Board)</option>
                                    <option value="UGC-NET" <?= $exam['exam_type'] === 'UGC-NET' ? 'selected' : '' ?>>UGC-NET Yoga</option>
                                    <option value="NIOS" <?= $exam['exam_type'] === 'NIOS' ? 'selected' : '' ?>>NIOS</option>
                                    <option value="University" <?= $exam['exam_type'] === 'University' ? 'selected' : '' ?>>University Exam</option>
                                    <option value="Other" <?= $exam['exam_type'] === 'Other' ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Year <span class="text-danger">*</span></label>
                                <input type="number" name="year" class="form-control" required 
                                       min="2000" max="2030" value="<?= $exam['year'] ?>" placeholder="2025">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Duration (minutes) <span class="text-danger">*</span></label>
                                <input type="number" name="duration_minutes" class="form-control" required 
                                       min="30" value="<?= $exam['duration_minutes'] ?>" placeholder="180">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Total Marks <span class="text-danger">*</span></label>
                                <input type="number" name="total_marks" class="form-control" required 
                                       min="1" value="<?= $exam['total_marks'] ?>" placeholder="100">
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_mock_test" id="is_mock_test" 
                                           value="1" <?= $exam['is_mock_test'] ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="is_mock_test">
                                        This is a mock test (students can attempt online)
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" <?= ($exam['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= ($exam['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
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
                            <?php if ($exam['paper_file']): ?>
                                <div class="mt-2">
                                    <small class="text-muted">Current file: </small>
                                    <a href="../uploads/exams/<?= $exam['paper_file'] ?>" target="_blank" class="text-primary">
                                        <i class="fas fa-file-pdf me-1"></i>View Current File
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Solution/Answer Key (PDF)</label>
                            <input type="file" name="solution_file" class="form-control" accept=".pdf">
                            <?php if ($exam['solution_file']): ?>
                                <div class="mt-2">
                                    <small class="text-muted">Current file: </small>
                                    <a href="../uploads/exams/<?= $exam['solution_file'] ?>" target="_blank" class="text-primary">
                                        <i class="fas fa-file-pdf me-1"></i>View Current File
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm bg-info bg-opacity-10">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="fas fa-info-circle text-info me-2"></i>About Mock Tests</h6>
                        <ul class="small mb-0 ps-3">
                            <li class="mb-2">Enable "This is a mock test" to allow students to take the exam online</li>
                            <li class="mb-2">Make sure to add questions after enabling mock test</li>
                            <li>PDF files will be available for download to students</li>
                        </ul>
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
                    <button type="submit" name="update_exam" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Update Exam
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/admin-footer.php'; ?>
