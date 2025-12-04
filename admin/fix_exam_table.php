<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    die('Access denied');
}

$db = Database::getInstance()->getConnection();

echo "<h2>Fixing Exam Papers Table</h2>";

// Check if description column exists
$stmt = $db->query("SHOW COLUMNS FROM exam_papers LIKE 'description'");
if ($stmt->rowCount() == 0) {
    echo "<p>Adding 'description' column to exam_papers table...</p>";
    try {
        $db->exec("ALTER TABLE exam_papers ADD COLUMN description TEXT AFTER total_marks");
        echo "<p>✅ Successfully added 'description' column to exam_papers table.</p>";
    } catch (Exception $e) {
        echo "<p>❌ Error adding column: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p>✅ 'description' column already exists in exam_papers table.</p>";
}

// Check if status column exists
$stmt = $db->query("SHOW COLUMNS FROM exam_papers LIKE 'status'");
if ($stmt->rowCount() == 0) {
    echo "<p>Adding 'status' column to exam_papers table...</p>";
    try {
        $db->exec("ALTER TABLE exam_papers ADD COLUMN status ENUM('active', 'inactive') DEFAULT 'active' AFTER is_mock_test");
        echo "<p>✅ Successfully added 'status' column to exam_papers table.</p>";
    } catch (Exception $e) {
        echo "<p>❌ Error adding status column: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p>✅ 'status' column already exists in exam_papers table.</p>";
}

echo "<p><a href='exam-edit.php?id=6' class='btn btn-primary'>Go Back to Edit Exam</a></p>";
?>
