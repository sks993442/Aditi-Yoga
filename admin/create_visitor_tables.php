<?php
require_once '../config/config.php';

try {
    $db = Database::getInstance()->getConnection();

    // Create visitors table
    $sql = "
        CREATE TABLE IF NOT EXISTS visitors (
            id INT PRIMARY KEY AUTO_INCREMENT,
            ip_address VARCHAR(45) NOT NULL,
            user_agent TEXT,
            page_url VARCHAR(500),
            referrer VARCHAR(500),
            session_id VARCHAR(255),
            visit_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            is_unique TINYINT(1) DEFAULT 1,
            country VARCHAR(100),
            city VARCHAR(100),
            browser VARCHAR(100),
            os VARCHAR(100),
            device_type VARCHAR(50),
            INDEX idx_ip_date (ip_address, DATE(visit_date)),
            INDEX idx_session (session_id),
            INDEX idx_date (visit_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $db->exec($sql);
    echo "Visitors table created successfully!\n";

    // Create daily_stats table for aggregated data
    $sql = "
        CREATE TABLE IF NOT EXISTS visitor_stats (
            id INT PRIMARY KEY AUTO_INCREMENT,
            date DATE NOT NULL,
            total_visits INT DEFAULT 0,
            unique_visitors INT DEFAULT 0,
            page_views INT DEFAULT 0,
            top_pages TEXT,
            top_referrers TEXT,
            browsers TEXT,
            os TEXT,
            devices TEXT,
            UNIQUE KEY unique_date (date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $db->exec($sql);
    echo "Visitor stats table created successfully!\n";

} catch(PDOException $e) {
    echo "Error creating tables: " . $e->getMessage() . "\n";
}
?>
