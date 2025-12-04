<?php
require_once '../config/config.php';

$db = Database::getInstance()->getConnection();

echo "<h2>Exam Vault Debug</h2>";

// Test the exact query from exam-vault.php
$typeFilter = isset($_GET['type']) ? $_GET['type'] : '';
$where = $typeFilter ? "WHERE type = ?" : '';
$params = $typeFilter ? [$typeFilter] : [];

$query = "SELECT * FROM exam_vault $where ORDER BY year DESC, id DESC";

echo "<h3>Query: $query</h3>";
echo "<h3>Params: " . json_encode($params) . "</h3>";

try {
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $exams = $stmt->fetchAll();

    echo "<h3>Results: " . count($exams) . " rows</h3>";

    if (count($exams) > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Title</th><th>Type</th><th>Year</th></tr>";
        foreach ($exams as $exam) {
            echo "<tr>";
            echo "<td>{$exam['id']}</td>";
            echo "<td>{$exam['title']}</td>";
            echo "<td>{$exam['type']}</td>";
            echo "<td>{$exam['year']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No exams found. Checking raw table...</p>";

        // Check raw table
        $stmt = $db->query("SELECT * FROM exam_vault");
        $raw = $stmt->fetchAll();
        echo "<p>Raw table has " . count($raw) . " rows</p>";
        if (count($raw) > 0) {
            echo "<pre>" . print_r($raw, true) . "</pre>";
        }
    }

    // Test stats query
    echo "<h3>Stats Query Test</h3>";
    $stats = [
        'total' => $db->query("SELECT COUNT(*) FROM exam_vault")->fetchColumn(),
        'previous' => $db->query("SELECT COUNT(*) FROM exam_vault WHERE type = 'previous'")->fetchColumn(),
        'mock' => $db->query("SELECT COUNT(*) FROM exam_vault WHERE type = 'mock'")->fetchColumn(),
    ];

    echo "<pre>" . print_r($stats, true) . "</pre>";

} catch (Exception $e) {
    echo "<h3>Error: " . $e->getMessage() . "</h3>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
