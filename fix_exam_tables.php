<?php
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connected<br><br>";

    // Create exam_questions table
    $sql = "
    CREATE TABLE IF NOT EXISTS exam_questions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        exam_paper_id INT NOT NULL,
        question_text TEXT NOT NULL,
        question_type ENUM('mcq', 'true_false', 'short_answer', 'essay') DEFAULT 'mcq',
        option_a VARCHAR(500),
        option_b VARCHAR(500),
        option_c VARCHAR(500),
        option_d VARCHAR(500),
        correct_answer VARCHAR(500),
        marks INT DEFAULT 1,
        explanation TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (exam_paper_id) REFERENCES exam_papers(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;
    ";

    $db->exec($sql);
    echo "✅ Created exam_questions table<br>";

    // Add missing columns to exam_attempts
    $alterSql = "ALTER TABLE exam_attempts ADD COLUMN IF NOT EXISTS total_marks INT AFTER user_id";
    $db->exec($alterSql);
    echo "✅ Added total_marks column to exam_attempts<br>";

    $alterSql2 = "ALTER TABLE exam_attempts ADD COLUMN IF NOT EXISTS answers TEXT AFTER time_taken_minutes";
    $db->exec($alterSql2);
    echo "✅ Added answers column to exam_attempts<br>";

    echo "<br>✅ All exam tables are now ready!";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
