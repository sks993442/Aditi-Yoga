<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include the configuration
try {
    require_once '../config/database.php';
    $db = Database::getInstance()->getConnection();
    
    // Check if table already exists
    $tableExists = $db->query("SHOW TABLES LIKE 'admin_requests'")->rowCount() > 0;
    
    if ($tableExists) {
        echo "<p style='color:green;'>✓ admin_requests table already exists.</p>";
    } else {
        // Create the table
        $sql = "
        CREATE TABLE `admin_requests` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(255) NOT NULL,
            `email` varchar(255) NOT NULL,
            `phone` varchar(20) DEFAULT NULL,
            `password` varchar(255) NOT NULL,
            `status` enum('pending','approved','rejected') DEFAULT 'pending',
            `requested_at` timestamp DEFAULT CURRENT_TIMESTAMP,
            `reviewed_by` int(11) DEFAULT NULL,
            `reviewed_at` timestamp NULL DEFAULT NULL,
            `notes` text,
            PRIMARY KEY (`id`),
            UNIQUE KEY `email` (`email`),
            KEY `reviewed_by` (`reviewed_by`),
            CONSTRAINT `admin_requests_ibfk_1` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        
        $db->exec($sql);
        echo "<p style='color:green;'>✓ admin_requests table created successfully.</p>";
    }
    
    // Test the admin panel
    echo "<p>Now try accessing the <a href='index.php'>Admin Panel</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    
    // If foreign key constraint fails, try creating without it
    if ($e->getCode() == '42S02') {
        echo "<p>Attempting to create table without foreign key constraint...</p>";
        try {
            $sql = "
            CREATE TABLE IF NOT EXISTS `admin_requests` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `name` varchar(255) NOT NULL,
                `email` varchar(255) NOT NULL,
                `phone` varchar(20) DEFAULT NULL,
                `password` varchar(255) NOT NULL,
                `status` enum('pending','approved','rejected') DEFAULT 'pending',
                `requested_at` timestamp DEFAULT CURRENT_TIMESTAMP,
                `reviewed_by` int(11) DEFAULT NULL,
                `reviewed_at` timestamp NULL DEFAULT NULL,
                `notes` text,
                PRIMARY KEY (`id`),
                UNIQUE KEY `email` (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            
            $db->exec($sql);
            echo "<p style='color:green;'>✓ admin_requests table created successfully (without foreign key).</p>";
            echo "<p>Now try accessing the <a href='index.php'>Admin Panel</a></p>";
        } catch (PDOException $e2) {
            echo "<p style='color:red;'>Error creating table: " . $e2->getMessage() . "</p>";
        }
    }
}
?>
