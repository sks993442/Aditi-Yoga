<?php
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();

    echo "Creating therapy_hub table...<br>";

    // Create therapy_hub table
    $sql = "
    CREATE TABLE IF NOT EXISTS therapy_hub (
        id INT AUTO_INCREMENT PRIMARY KEY,
        condition_name VARCHAR(255) NOT NULL,
        category ENUM('physical', 'mental', 'chronic', 'lifestyle') NOT NULL,
        description TEXT,
        symptoms TEXT,
        yoga_protocol TEXT,
        recommended_asanas TEXT,
        recommended_pranayama TEXT,
        precautions TEXT,
        duration VARCHAR(100) COMMENT 'Recommended duration in weeks',
        difficulty_level ENUM('beginner', 'intermediate', 'advanced') DEFAULT 'beginner',
        image VARCHAR(255),
        video_url VARCHAR(255),
        view_count INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;
    ";

    $db->exec($sql);
    echo "✅ Created therapy_hub table<br>";

    // Insert some default data
    $insertSql = "
    INSERT INTO therapy_hub (condition_name, category, description, difficulty_level, duration) VALUES
    ('Back Pain Relief', 'physical', 'Gentle yoga protocol for chronic back pain management', 'beginner', '4-6 weeks'),
    ('Stress & Anxiety', 'mental', 'Calming practices to reduce stress and anxiety', 'beginner', '2-4 weeks'),
    ('Diabetes Management', 'chronic', 'Yoga practices to help manage blood sugar levels', 'intermediate', '8-12 weeks'),
    ('Better Sleep', 'lifestyle', 'Evening routine for improved sleep quality', 'beginner', '2-3 weeks');
    ";

    $db->exec($insertSql);
    echo "✅ Added sample therapy protocols<br>";

    echo "<br>✅ Therapy hub setup complete!";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
