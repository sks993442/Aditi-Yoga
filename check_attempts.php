<?php
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();

    $stmt = $db->query('SELECT COUNT(*) FROM exam_attempts');
    $count = $stmt->fetchColumn();

    echo "Exam attempts in database: $count<br>";

    if ($count > 0) {
        $stmt = $db->query('SELECT id, user_id, exam_paper_id, score, status FROM exam_attempts LIMIT 5');
        $attempts = $stmt->fetchAll();

        echo "<br>Sample attempts:<br>";
        foreach ($attempts as $attempt) {
            echo "- ID {$attempt['id']}: User {$attempt['user_id']}, Exam {$attempt['exam_paper_id']}, Score {$attempt['score']}, Status {$attempt['status']}<br>";
        }
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
