<?php
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "Connected to database\n";
    
    $createSQL = "
        CREATE TABLE IF NOT EXISTS teacher_profiles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            specialization VARCHAR(255),
            experience TEXT,
            bio TEXT,
            certifications TEXT,
            social_links TEXT,
            profile_image VARCHAR(255),
            resume_file VARCHAR(255),
            status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
            approved_at DATETIME NULL,
            approved_by INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB
    ";
    
    $db->exec($createSQL);
    echo "Table created\n";
    
    // Check
    $stmt = $db->query("SHOW TABLES LIKE 'teacher_profiles'");
    if ($stmt->rowCount() > 0) {
        echo "Verification: Table exists\n";
    } else {
        echo "Verification failed\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
