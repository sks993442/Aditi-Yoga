<?php
require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

$stmt = $db->query("SELECT COUNT(*) FROM exam_vault");
$count = $stmt->fetchColumn();

echo "Exam vault has $count records<br>";

if ($count > 0) {
    $stmt = $db->query("SELECT id, title, type FROM exam_vault");
    $records = $stmt->fetchAll();
    echo "<pre>" . print_r($records, true) . "</pre>";
} else {
    echo "No records found in exam_vault table";
}
?>
