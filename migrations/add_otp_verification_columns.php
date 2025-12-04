<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Database.php';

$db = Database::getInstance()->getConnection();

try {
    // Add OTP column if it doesn't exist
    $db->exec("ALTER TABLE users 
              ADD COLUMN IF NOT EXISTS otp VARCHAR(10) NULL,
              ADD COLUMN IF NOT EXISTS is_verified TINYINT(1) DEFAULT 0,
              ADD COLUMN IF NOT EXISTS otp_expires_at DATETIME NULL");
    
    echo "Successfully added OTP verification columns to users table\n";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage() . "\n");
}
