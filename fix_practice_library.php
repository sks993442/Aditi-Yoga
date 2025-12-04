<?php
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();

    echo "Current tables in database:<br>";
    $stmt = $db->query('SHOW TABLES');
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach($tables as $table) {
        echo "- $table<br>";
    }

    echo "<br>Missing practice_library table. Creating it...<br>";

    // Create practice_library table
    $sql = "
    CREATE TABLE IF NOT EXISTS practice_library (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        sanskrit_name VARCHAR(255),
        type ENUM('asana', 'pranayama', 'meditation', 'sequence') NOT NULL,
        description TEXT,
        benefits TEXT,
        contraindications TEXT,
        instructions TEXT,
        level ENUM('beginner', 'intermediate', 'advanced', 'all') DEFAULT 'beginner',
        duration INT DEFAULT 0 COMMENT 'Duration in minutes',
        image VARCHAR(255),
        video_url VARCHAR(255),
        view_count INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;
    ";

    $db->exec($sql);
    echo "✅ Created practice_library table<br>";

    // Insert some default data
    $insertSql = "
    INSERT INTO practice_library (title, sanskrit_name, type, description, level, duration) VALUES
    ('Mountain Pose', 'Tadasana', 'asana', 'Foundation standing pose that improves posture and balance', 'beginner', 5),
    ('Downward Facing Dog', 'Adho Mukha Svanasana', 'asana', 'Energizing pose that stretches the entire body', 'beginner', 10),
    ('Alternate Nostril Breathing', 'Nadi Shodhana', 'pranayama', 'Balancing breath technique that calms the mind', 'beginner', 10),
    ('Breath Awareness', 'Anapanasati', 'meditation', 'Simple meditation focusing on natural breath', 'beginner', 15),
    ('Sun Salutation', 'Surya Namaskar', 'sequence', 'Complete sequence of 12 poses', 'intermediate', 20);
    ";

    $db->exec($insertSql);
    echo "✅ Added sample practice library items<br>";

    echo "<br>✅ Practice library setup complete!";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
