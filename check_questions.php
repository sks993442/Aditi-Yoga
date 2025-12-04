<?php
require_once 'config/config.php';
$db = Database::getInstance()->getConnection();

$stmt = $db->prepare("SELECT COUNT(*) as count FROM exam_questions WHERE exam_paper_id = 3");
$stmt->execute();
$result = $stmt->fetch();
echo "Questions for exam 3: " . $result['count'] . "\n";

if ($result['count'] > 0) {
    $stmt = $db->prepare("SELECT id, question_text, question_type FROM exam_questions WHERE exam_paper_id = 3 LIMIT 5");
    $stmt->execute();
    $questions = $stmt->fetchAll();
    foreach ($questions as $q) {
        echo "ID: {$q['id']}, Type: {$q['question_type']}, Text: " . substr($q['question_text'], 0, 50) . "...\n";
    }
}
?>
