<?php
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Check if exam_papers table exists
    $stmt = $db->query("SHOW TABLES LIKE 'exam_papers'");
    $tableExists = $stmt->rowCount() > 0;
    
    // Get table structure if it exists
    $structure = [];
    if ($tableExists) {
        $stmt = $db->query("DESCRIBE exam_papers");
        $structure = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    // Get count of records if table exists
    $recordCount = 0;
    if ($tableExists) {
        $stmt = $db->query("SELECT COUNT(*) FROM exam_papers");
        $recordCount = $stmt->fetchColumn();
    }
    
    // Output results
    echo "<h2>Database Connection Test</h2>";
    echo "<p>Database connection successful!</p>";
    
    echo "<h3>Exam Papers Table Status</h3>";
    if ($tableExists) {
        echo "<p style='color:green;'>✅ Table 'exam_papers' exists</p>";
        echo "<p>Number of records: " . $recordCount . "</p>";
        
        echo "<h4>Table Structure:</h4>";
        echo "<pre>";
        print_r($structure);
        echo "</pre>";
    } else {
        echo "<p style='color:red;'>❌ Table 'exam_papers' does not exist</p>";
        
        // Show all tables for debugging
        $stmt = $db->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<h4>Existing Tables:</h4>";
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>" . htmlspecialchars($table) . "</li>";
        }
        echo "</ul>";
    }
    
} catch (Exception $e) {
    echo "<h2>Database Connection Error</h2>";
    echo "<p style='color:red;'>" . htmlspecialchars($e->getMessage()) . "</p>";
    
    // Show database configuration (without password)
    echo "<h3>Database Configuration:</h3>";
    echo "<pre>";
    $config = [
        'DB_HOST' => DB_HOST,
        'DB_NAME' => DB_NAME,
        'DB_USER' => DB_USER,
        'DB_PASS' => '*****', // Don't show actual password
        'DB_CHARSET' => DB_CHARSET,
    ];
    print_r($config);
    echo "</pre>";
}
?>
