<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    die("Access denied. Admin login required.");
}

$db = Database::getInstance()->getConnection();

echo "<h2>🗑️ Delete All Exam Results</h2>";
echo "<p><strong>WARNING:</strong> This will permanently delete ALL exam results from the database!</p>";

// Check current count
$stmt = $db->query("SELECT COUNT(*) FROM exam_attempts");
$currentCount = $stmt->fetchColumn();

echo "<div style='background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
echo "<h4>Current Status:</h4>";
echo "<p><strong>$currentCount</strong> exam results found in database</p>";
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    try {
        // Delete all exam attempts
        $stmt = $db->prepare("DELETE FROM exam_attempts");
        $stmt->execute();

        $deletedCount = $stmt->rowCount();

        echo "<div style='background: #d1ecf1; border: 1px solid #bee5eb; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h4>✅ Success!</h4>";
        echo "<p><strong>$deletedCount</strong> exam results have been deleted successfully.</p>";
        echo "<p>The database is now clean and ready for fresh exam attempts.</p>";
        echo "</div>";

        // Reset auto-increment if needed
        $db->exec("ALTER TABLE exam_attempts AUTO_INCREMENT = 1");

    } catch (Exception $e) {
        echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h4>❌ Error!</h4>";
        echo "<p>Failed to delete exam results: " . $e->getMessage() . "</p>";
        echo "</div>";
    }
} else {
    if ($currentCount > 0) {
        echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h4>⚠️ Confirmation Required</h4>";
        echo "<p>Are you sure you want to delete all <strong>$currentCount</strong> exam results?</p>";
        echo "<p><strong>This action cannot be undone!</strong></p>";
        echo "<form method='POST' style='margin-top: 15px;'>";
        echo "<button type='submit' name='confirm_delete' value='1' class='btn btn-danger' onclick='return confirm(\"Are you absolutely sure? This will delete ALL exam results!\")'>";
        echo "<i class='fas fa-trash'></i> Yes, Delete All Exam Results";
        echo "</button>";
        echo "<a href='exam-results.php' class='btn btn-secondary ms-2'><i class='fas fa-times'></i> Cancel</a>";
        echo "</form>";
        echo "</div>";
    } else {
        echo "<div style='background: #d1ecf1; border: 1px solid #bee5eb; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h4>ℹ️ No Action Needed</h4>";
        echo "<p>The database is already clean - no exam results to delete.</p>";
        echo "<a href='exam-results.php' class='btn btn-primary'><i class='fas fa-arrow-left'></i> Back to Exam Results</a>";
        echo "</div>";
    }
}
?>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 20px;
    background: #f8f9fa;
    max-width: 800px;
    margin: 0 auto;
}

.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    font-weight: 500;
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-danger:hover {
    background: #c82333;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
}

.btn-primary {
    background: #007bff;
    color: white;
}

.btn-primary:hover {
    background: #0056b3;
}
</style>
