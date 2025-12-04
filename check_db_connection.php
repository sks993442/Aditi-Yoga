<?php
require_once 'config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "<h2>✅ Database Connection Successful!</h2>";
    
    // Check if exam_papers table exists
    $stmt = $db->query("SHOW TABLES LIKE 'exam_papers'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ 'exam_papers' table exists.</p>";
        
        // Show table structure
        $stmt = $db->query("DESCRIBE exam_papers");
        echo "<h3>Table Structure:</h3>";
        echo "<pre>";
        print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
        echo "</pre>";
    } else {
        echo "<p style='color: red;'>❌ 'exam_papers' table does not exist.</p>";
        
        // Show all tables for debugging
        $stmt = $db->query("SHOW TABLES");
        echo "<h3>Existing Tables:</h3>";
        echo "<ul>";
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            echo "<li>" . htmlspecialchars($row[0]) . "</li>";
        }
        echo "</ul>";
    }
    
} catch (PDOException $e) {
    echo "<h2 style='color: red;'>❌ Database Connection Failed!</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    
    // Show database configuration (without password)
    echo "<h3>Current Database Configuration:</h3>
    <pre>
    DB_HOST: " . DB_HOST . "
    DB_NAME: " . DB_NAME . "
    DB_USER: " . DB_USER . "
    </pre>";
}
