<?php
require_once '../config/config.php';

echo "<h2>Database Connection Test</h2>";

try {
    // Test database connection
    $db = Database::getInstance()->getConnection();
    echo "<div style='color: green;'>✓ Database connection successful!</div>";
    
    // Check if users table exists
    $tables = $db->query("SHOW TABLES LIKE 'users'")->fetchAll();
    
    if (empty($tables)) {
        echo "<div style='color: red;'>✗ 'users' table is missing. This is required for the admin panel.</div>";
        echo "<p>You may need to import the database schema. Check the 'database' folder for SQL files.</p>";
    } else {
        echo "<div style='color: green;'>✓ 'users' table exists.</div>";
        
        // Check if there are any admin users
        $adminCount = $db->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
        
        if ($adminCount == 0) {
            echo "<div style='color: orange;'>⚠ No admin users found in the database.</div>";
        } else {
            echo "<div style='color: green;'>✓ Found $adminCount admin user(s).</div>";
        }
    }
    
    // List all tables
    echo "<h3>Database Tables:</h3><ul>";
    $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<div style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</div>";
    
    // Show connection details for debugging
    echo "<h3>Connection Details:</h3>";
    echo "<ul>";
    echo "<li>Host: " . DB_HOST . "</li>";
    echo "<li>Database: " . DB_NAME . "</li>";
    echo "<li>User: " . DB_USER . "</li>";
    echo "<li>Password: " . (DB_PASS ? '*****' : '[empty]') . "</li>";
    echo "</ul>";
    
    echo "<h3>Troubleshooting:</h3>";
    echo "<ol>";
    echo "<li>Make sure MySQL server is running</li>";
    echo "<li>Verify the database credentials in config/database.php</li>";
    echo "<li>Check if the database 'aditi_yoga' exists</li>";
    echo "<li>Make sure the database user has proper permissions</li>";
    echo "</ol>";
}

// Check PHP error log
$errorLog = ini_get('error_log');
echo "<h3>Error Log:</h3>";
if (file_exists($errorLog)) {
    echo "<pre>" . htmlspecialchars(file_get_contents($errorLog)) . "</pre>";
} else {
    echo "Error log not found at: $errorLog<br>";
    echo "Check your php.ini for 'error_log' setting.";
}
?>
