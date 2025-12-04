<?php
echo "Starting check...\n";
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Show MySQL version
    $stmt = $db->query("SELECT VERSION() as version");
    $version = $stmt->fetch()['version'];
    echo "MySQL Version: $version\n\n";
    
    // Check if teacher_profiles table exists
    $stmt = $db->query("SHOW TABLES LIKE 'teacher_profiles'");
    $tableExists = $stmt->rowCount() > 0;
    
    if ($tableExists) {
        echo "✅ Table 'teacher_profiles' exists\n";
        
        // Get count
        $stmt = $db->query("SELECT COUNT(*) FROM teacher_profiles");
        $count = $stmt->fetchColumn();
        echo "Records: $count\n";
    } else {
        echo "❌ Table 'teacher_profiles' does not exist\n";
        
        // Create the table
        echo "Creating table...\n";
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
        
        try {
            $db->exec($createSQL);
            echo "✅ Table created successfully\n";
            
            // Check again
            $stmt = $db->query("SHOW TABLES LIKE 'teacher_profiles'");
            if ($stmt->rowCount() > 0) {
                echo "✅ Verification: Table exists\n";
            }
        } catch (PDOException $e) {
            echo "❌ Error creating table: " . $e->getMessage() . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
