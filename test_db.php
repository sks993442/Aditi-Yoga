<?php
require_once 'config/config.php';

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Database connection successful!<br>";
    
    // Check if OTP columns exist
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'otp'");
    if ($stmt->rowCount() > 0) {
        echo "OTP column exists<br>";
    } else {
        echo "Adding OTP columns...<br>";
        $pdo->exec("
            ALTER TABLE users 
            ADD COLUMN otp VARCHAR(10) DEFAULT NULL,
            ADD COLUMN is_verified TINYINT(1) DEFAULT 0,
            ADD COLUMN otp_expires_at DATETIME DEFAULT NULL
        ");
        echo "OTP columns added successfully!<br>";
    }
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
