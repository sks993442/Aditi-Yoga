<?php
require_once 'config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Check if exam_papers table exists
    $tables = [
        'exam_papers' => false,
        'exam_questions' => false,
        'exam_attempts' => false
    ];
    
    echo "<h2>Exam System Check</h2>";
    
    // Check each required table
    foreach ($tables as $table => &$exists) {
        $stmt = $db->query("SHOW TABLES LIKE '$table'");
        $exists = $stmt->rowCount() > 0;
        $status = $exists ? '✅' : '❌';
        echo "<p>$status Table: <strong>$table</strong> - " . ($exists ? 'Exists' : 'Missing') . "</p>";
        
        // If table exists, show its structure
        if ($exists) {
            $stmt = $db->query("DESCRIBE $table");
            echo "<pre>" . print_r($stmt->fetchAll(PDO::FETCH_COLUMN), true) . "</pre>";
        }
    }
    
    // Check if there are any exams marked as mock tests
    $stmt = $db->query("SELECT id, title, is_mock_test FROM exam_papers");
    $exams = $stmt->fetchAll();
    
    echo "<h3>Available Exams</h3>";
    if (empty($exams)) {
        echo "<p>No exams found in the database.</p>";
    } else {
        echo "<table class='table'>";
        echo "<tr><th>ID</th><th>Title</th><th>Mock Test</th><th>Status</th></tr>";
        foreach ($exams as $exam) {
            $mockStatus = $exam['is_mock_test'] ? '✅ Yes' : '❌ No';
            echo "<tr>";
            echo "<td>{$exam['id']}</td>";
            echo "<td>" . htmlspecialchars($exam['title']) . "</td>";
            echo "<td>$mockStatus</td>";
            echo "<td>" . ($exam['is_mock_test'] ? '✅ Can be taken online' : '❌ Not available for online testing') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'><strong>Error:</strong> " . $e->getMessage() . "</div>";
}
?>
