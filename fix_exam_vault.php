<?php
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();

    echo "Creating exam_vault table...<br>";

    // Create exam_vault table (for downloadable exam papers)
    $sql = "
    CREATE TABLE IF NOT EXISTS exam_vault (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        exam_type ENUM('yttc-200', 'yttc-300', 'yttc-500', 'therapy', 'other') NOT NULL,
        type ENUM('previous', 'mock') NOT NULL COMMENT 'Previous paper or Mock test',
        year INT,
        description TEXT,
        duration INT DEFAULT 0 COMMENT 'Duration in minutes',
        total_marks INT DEFAULT 100,
        file_path VARCHAR(255),
        download_count INT DEFAULT 0,
        created_by INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB;
    ";

    $db->exec($sql);
    echo "✅ Created exam_vault table<br>";

    // Insert some sample exam papers
    $insertSql = "
    INSERT INTO exam_vault (title, exam_type, type, year, description, duration, total_marks) VALUES
    ('YTTC 200 Hour - Sample Paper 1', 'yttc-200', 'mock', 2024, 'Comprehensive mock test for 200-hour certification', 180, 100),
    ('YTTC 200 Hour - 2023 Paper', 'yttc-200', 'previous', 2023, 'Previous year question paper', 180, 100),
    ('Yoga Therapy Basics - Mock Test', 'therapy', 'mock', 2024, 'Basic yoga therapy assessment', 120, 50);
    ";

    $db->exec($insertSql);
    echo "✅ Added sample exam papers<br>";

    echo "<br>✅ Exam vault setup complete!";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
