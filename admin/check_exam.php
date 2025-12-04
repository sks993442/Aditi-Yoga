<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    die('Access denied');
}

$db = Database::getInstance()->getConnection();
$exam_id = $_GET['id'] ?? 0;

// Get exam details
$stmt = $db->prepare("SELECT * FROM exam_papers WHERE id = ?");
$stmt->execute([$exam_id]);
$exam = $stmt->fetch();

if (!$exam) {
    die('Exam not found');
}

echo "<pre>";
print_r($exam);
echo "</pre>";

// Check if exam_questions table exists and has questions for this exam
$stmt = $db->prepare("SHOW TABLES LIKE 'exam_questions'");
$has_questions_table = $stmt->rowCount() > 0;

if ($has_questions_table) {
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM exam_questions WHERE exam_paper_id = ?");
    $stmt->execute([$exam_id]);
    $question_count = $stmt->fetch()['count'];
    
    echo "<p>This exam has $question_count questions.</p>";
    
    if ($question_count > 0) {
        echo "<p><a href='exam-questions-add.php?exam_id=$exam_id' class='btn btn-sm btn-primary'>Manage Questions</a></p>";
    } else {
        echo "<p><a href='exam-questions-add.php?exam_id=$exam_id' class='btn btn-sm btn-success'>Add Questions</a></p>";
    }
}
?>
