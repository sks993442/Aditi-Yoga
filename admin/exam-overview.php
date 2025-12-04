<?php
require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

echo "<h2>Exam System Overview</h2><hr>";

// Check exam_papers (online exams)
$stmt = $db->query("SELECT COUNT(*) FROM exam_papers");
$paperCount = $stmt->fetchColumn();

echo "<h3>📚 Exam Papers (Online Exams)</h3>";
echo "<p><strong>$paperCount</strong> exam papers in database</p>";

if ($paperCount > 0) {
    $stmt = $db->query("SELECT id, title, is_mock_test FROM exam_papers ORDER BY id DESC");
    $papers = $stmt->fetchAll();

    echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Title</th><th>Type</th><th>Actions</th></tr>";
    foreach ($papers as $paper) {
        $type = $paper['is_mock_test'] ? 'Online Mock Test' : 'Download Only';
        echo "<tr>";
        echo "<td>{$paper['id']}</td>";
        echo "<td>{$paper['title']}</td>";
        echo "<td>$type</td>";
        echo "<td>";
        echo "<a href='exam-edit.php?id={$paper['id']}'>Edit</a>";
        if ($paper['is_mock_test']) {
            echo " | <a href='exam-questions-add.php?exam_id={$paper['id']}'>Add Questions</a>";
        }
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Check exam_vault (downloadable papers)
$stmt = $db->query("SELECT COUNT(*) FROM exam_vault");
$vaultCount = $stmt->fetchColumn();

echo "<h3>📁 Exam Vault (Downloadable Papers)</h3>";
echo "<p><strong>$vaultCount</strong> papers in exam vault</p>";

if ($vaultCount > 0) {
    $stmt = $db->query("SELECT id, title, type FROM exam_vault ORDER BY id DESC");
    $vault = $stmt->fetchAll();

    echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Title</th><th>Type</th><th>Actions</th></tr>";
    foreach ($vault as $item) {
        echo "<tr>";
        echo "<td>{$item['id']}</td>";
        echo "<td>{$item['title']}</td>";
        echo "<td>{$item['type']}</td>";
        echo "<td><a href='exam-edit.php?id={$item['id']}'>Edit</a></td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<hr>";
echo "<h3>💡 Quick Actions</h3>";
echo "<ul>";
echo "<li><a href='exam-add.php'>➕ Add Online Exam</a> (goes to Exam Papers)</li>";
echo "<li><a href='exam-vault.php'>📂 View Exam Vault</a> (downloadable papers)</li>";
echo "<li><a href='exam-results.php'>📊 View Exam Results</a></li>";
echo "</ul>";
?>
