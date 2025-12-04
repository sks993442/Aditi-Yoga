<?php
$pageTitle = 'Bulk Import Questions - Admin Panel';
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

// Handle CSV upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['import_csv'])) {
    try {
        if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
            $file = fopen($_FILES['csv_file']['tmp_name'], 'r');
            
            // Skip header row
            $header = fgetcsv($file);
            
            $imported = 0;
            $errors = [];
            
            while (($row = fgetcsv($file)) !== false) {
                try {
                    // Expected format: question_text, type, option_a, option_b, option_c, option_d, correct_answer, explanation, marks
                    if (count($row) >= 9) {
                        $stmt = $db->prepare("
                            INSERT INTO exam_questions (
                                exam_paper_id, question_text, question_type,
                                option_a, option_b, option_c, option_d,
                                correct_answer, explanation, marks
                            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                        ");
                        
                        $stmt->execute([
                            $exam_id,
                            trim($row[0]), // question_text
                            trim($row[1]), // question_type
                            trim($row[2]), // option_a
                            trim($row[3]), // option_b
                            trim($row[4]), // option_c
                            trim($row[5]), // option_d
                            trim($row[6]), // correct_answer
                            trim($row[7]), // explanation
                            intval($row[8]) // marks
                        ]);
                        
                        $imported++;
                    }
                } catch (Exception $e) {
                    $errors[] = "Row error: " . $e->getMessage();
                }
            }
            
            fclose($file);
            
            $_SESSION['success_message'] = "Successfully imported {$imported} questions!";
            if (!empty($errors)) {
                $_SESSION['error_message'] = implode('<br>', array_slice($errors, 0, 5));
            }
            redirect('/admin/exam-questions-add.php?exam_id=' . $exam_id);
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Import error: ' . $e->getMessage();
    }
}

// Handle bulk text paste
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['import_text'])) {
    try {
        $text = $_POST['bulk_text'];
        $lines = explode("\n", $text);
        
        $imported = 0;
        $current_question = [];
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            if (empty($line)) continue;
            
            // Detect question (starts with Q or number)
            if (preg_match('/^(Q\d+|^\d+[\.\)])\s*(.+)/', $line, $matches)) {
                // Save previous question if exists
                if (!empty($current_question['text'])) {
                    $stmt = $db->prepare("
                        INSERT INTO exam_questions (
                            exam_paper_id, question_text, question_type,
                            option_a, option_b, option_c, option_d,
                            correct_answer, explanation, marks
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    
                    $stmt->execute([
                        $exam_id,
                        $current_question['text'],
                        'mcq',
                        $current_question['a'] ?? '',
                        $current_question['b'] ?? '',
                        $current_question['c'] ?? '',
                        $current_question['d'] ?? '',
                        $current_question['answer'] ?? 'A',
                        '',
                        1
                    ]);
                    
                    $imported++;
                }
                
                // Start new question
                $current_question = ['text' => $matches[2]];
            }
            // Detect options
            elseif (preg_match('/^([A-D][\.\)])\s*(.+)/', $line, $matches)) {
                $option = strtolower($matches[1][0]);
                $current_question[$option] = $matches[2];
            }
            // Detect answer
            elseif (preg_match('/^(Answer|Ans|Correct)[\s:]+([A-D])/i', $line, $matches)) {
                $current_question['answer'] = strtoupper($matches[2]);
            }
        }
        
        // Save last question
        if (!empty($current_question['text'])) {
            $stmt = $db->prepare("
                INSERT INTO exam_questions (
                    exam_paper_id, question_text, question_type,
                    option_a, option_b, option_c, option_d,
                    correct_answer, explanation, marks
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $exam_id,
                $current_question['text'],
                'mcq',
                $current_question['a'] ?? '',
                $current_question['b'] ?? '',
                $current_question['c'] ?? '',
                $current_question['d'] ?? '',
                $current_question['answer'] ?? 'A',
                '',
                1
            ]);
            
            $imported++;
        }
        
        $_SESSION['success_message'] = "Successfully imported {$imported} questions from text!";
        redirect('/admin/exam-questions-add.php?exam_id=' . $exam_id);
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Import error: ' . $e->getMessage();
    }
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-file-import me-2"></i>Bulk Import Questions</h2>
            <p class="text-muted mb-0"><?= htmlspecialchars($exam['title']) ?></p>
        </div>
        <a href="exam-questions-add.php?exam_id=<?= $exam_id ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Add Questions
        </a>
    </div>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $_SESSION['error_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <div class="row">
        <!-- CSV Import -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-file-csv me-2"></i>Method 1: CSV Import</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Upload a CSV file with questions in the correct format.</p>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Upload CSV File</label>
                            <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                        </div>
                        
                        <button type="submit" name="import_csv" class="btn btn-primary w-100">
                            <i class="fas fa-upload me-2"></i>Import from CSV
                        </button>
                    </form>
                    
                    <hr>
                    
                    <h6 class="fw-bold mb-3">CSV Format Required:</h6>
                    <div class="bg-light p-3 rounded mb-3" style="font-family: monospace; font-size: 12px; overflow-x: auto;">
question_text,question_type,option_a,option_b,option_c,option_d,correct_answer,explanation,marks<br>
"What is Yoga?",mcq,"Union","Exercise","Religion","Sport",A,"Yoga means union",1<br>
"Patanjali wrote Yoga Sutras",true_false,"","","","",True,"Patanjali is the author",1
                    </div>
                    
                    <a href="<?= SITE_URL ?>/downloads/exam_questions_template.csv" class="btn btn-outline-primary btn-sm w-100" download>
                        <i class="fas fa-download me-2"></i>Download CSV Template
                    </a>
                </div>
            </div>
        </div>

        <!-- Text Paste Import -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-paste me-2"></i>Method 2: Copy-Paste Text</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Copy questions directly from PDF and paste here.</p>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Paste Questions Here</label>
                            <textarea name="bulk_text" class="form-control" rows="15" required 
                                      placeholder="Paste your questions here in this format:

Q1. What is Yoga?
A) Union
B) Exercise
C) Religion
D) Sport
Answer: A

Q2. Who wrote Yoga Sutras?
A) Buddha
B) Patanjali
C) Krishna
D) Shiva
Answer: B"></textarea>
                        </div>
                        
                        <button type="submit" name="import_text" class="btn btn-success w-100">
                            <i class="fas fa-magic me-2"></i>Auto-Import from Text
                        </button>
                    </form>
                    
                    <hr>
                    
                    <h6 class="fw-bold mb-3">Supported Format:</h6>
                    <ul class="small">
                        <li>Questions starting with Q1, Q2, etc. or 1., 2., etc.</li>
                        <li>Options as A), B), C), D)</li>
                        <li>Answer line with "Answer: A" or "Ans: A"</li>
                        <li>Blank lines between questions (optional)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Instructions -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Quick Instructions</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="fw-bold">For CSV Import:</h6>
                    <ol class="small">
                        <li>Download the CSV template</li>
                        <li>Open in Excel/Google Sheets</li>
                        <li>Fill in your questions</li>
                        <li>Save as CSV</li>
                        <li>Upload here</li>
                    </ol>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold">For Text Import:</h6>
                    <ol class="small">
                        <li>Open your PDF</li>
                        <li>Copy questions (Ctrl+C)</li>
                        <li>Paste in the text area (Ctrl+V)</li>
                        <li>Click "Auto-Import"</li>
                        <li>System will parse automatically!</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
