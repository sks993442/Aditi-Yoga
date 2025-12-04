<?php
// Database configuration
$host = 'localhost';
$dbname = 'aditi_yoga';
$username = 'root';
$password = '';

try {
    // Create connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if the column already exists
    $stmt = $pdo->query("SHOW COLUMNS FROM `users` LIKE 'profile_pic'");
    $columnExists = $stmt->rowCount() > 0;
    
    if (!$columnExists) {
        // Add the column
        $sql = "ALTER TABLE `users` ADD COLUMN `profile_pic` VARCHAR(255) DEFAULT NULL AFTER `status`";
        $pdo->exec($sql);
        echo "Successfully added 'profile_pic' column to 'users' table.\n";
    } else {
        echo "The 'profile_pic' column already exists in the 'users' table.\n";
    }
    
    // Check if the column was added successfully
    $stmt = $pdo->query("SHOW COLUMNS FROM `users` LIKE 'profile_pic'");
    if ($stmt->rowCount() > 0) {
        echo "The 'profile_pic' column is now available. You can now access the course details page.\n";
    } else {
        echo "Failed to add the 'profile_pic' column. Please check your database permissions.\n";
    }
    
} catch(PDOException $e) {
    die("Error: " . $e->getMessage() . "\n");
}

echo "Script completed. You can now close this window.\n";
