<?php
require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

echo "Adding sample data to exam_vault...<br>";

try {
    $stmt = $db->prepare("INSERT INTO exam_vault (title, exam_type, type, year, description, duration, total_marks) VALUES (?, ?, ?, ?, ?, ?, ?)");

    $stmt->execute(['YTTC 200 Hour Sample Paper', 'yttc-200', 'mock', 2024, 'Practice paper for 200-hour certification', 180, 100]);
    echo "✅ Added YTC 200 Hour mock test<br>";

    $stmt->execute(['UGC NET Yoga Previous Paper', 'UGC-NET', 'previous', 2023, 'Previous year question paper', 180, 100]);
    echo "✅ Added UGC NET previous paper<br>";

    $stmt->execute(['Yoga Therapy Basics Exam', 'therapy', 'mock', 2024, 'Basic yoga therapy assessment', 120, 50]);
    echo "✅ Added Yoga Therapy mock test<br>";

    echo "<br>✅ Sample exam papers added successfully!<br>";
    echo "<a href='exam-vault.php'>Go to Exam Vault</a>";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
