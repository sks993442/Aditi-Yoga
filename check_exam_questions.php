<?php
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();

    // Check questions for exam ID 9
    $stmt = $db->prepare('SELECT COUNT(*) as count FROM exam_questions WHERE exam_paper_id = ?');
    $stmt->execute([9]);
    $result = $stmt->fetch();
    echo 'Questions for exam ID 9: ' . $result['count'] . "<br>";

    // If no questions, show a message
    if ($result['count'] == 0) {
        echo "<br>This exam has no questions set up. You need to add questions before students can take it.<br>";
        echo "<a href='admin/exam-questions.php?id=9'>Go to Admin Panel to Add Questions</a>";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
