<?php
require_once '../config/config.php';

// Only allow this to be run from command line or localhost for security
if (php_sapi_name() !== 'cli' && $_SERVER['REMOTE_ADDR'] !== '127.0.0.1' && $_SERVER['REMOTE_ADDR'] !== '::1') {
    die('Access denied');
}

try {
    $db = Database::getInstance()->getConnection();
    
    // SQL to create the admin_requests table
    $sql = "
    CREATE TABLE IF NOT EXISTS admin_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        phone VARCHAR(20),
        password VARCHAR(255) NOT NULL,
        status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
        requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        reviewed_by INT NULL,
        reviewed_at TIMESTAMP NULL,
        notes TEXT,
        FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    // Execute the query
    $db->exec($sql);
    
    echo "Table 'admin_requests' created successfully!\n";
    
} catch (PDOException $e) {
    die("Error creating table: " . $e->getMessage() . "\n");
}

echo "Admin requests system is now ready to use. You can access it at: \n";
echo "- Request form: http://localhost/aditi-yoga/admin/request-admin.php\n";
echo "- Admin panel: http://localhost/aditi-yoga/admin/admin-requests.php\n";
?>
