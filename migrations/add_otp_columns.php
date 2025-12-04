<?php
require_once __DIR__ . '/config/config.php';

// Database connection
function getDbConnection() {
    static $pdo;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    return $pdo;
}

try {
    $db = getDbConnection();
    
    // Add is_verified column if it doesn't exist
    // Add columns if they don't exist
    $db->exec("ALTER TABLE users 
        ADD COLUMN IF NOT EXISTS is_verified TINYINT(1) DEFAULT 0,
        ADD COLUMN IF NOT EXISTS otp VARCHAR(10) DEFAULT NULL,
        ADD COLUMN IF NOT EXISTS otp_expires_at DATETIME DEFAULT NULL");
    
    echo "Successfully added OTP verification columns to users table\n";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage() . "\n");
}
