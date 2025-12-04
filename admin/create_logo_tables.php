<?php
require_once dirname(__DIR__) . '/config/config.php';

try {
    $db = Database::getInstance()->getConnection();

    // Create logos table
    $sql = "
        CREATE TABLE IF NOT EXISTS logos (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            filename VARCHAR(500) NOT NULL,
            original_name VARCHAR(500),
            type ENUM('header', 'footer', 'favicon', 'mobile', 'email', 'other') DEFAULT 'other',
            size INT,
            mime_type VARCHAR(100),
            width INT,
            height INT,
            is_active TINYINT(1) DEFAULT 0,
            uploaded_by INT,
            uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_type_active (type, is_active),
            INDEX idx_uploaded_by (uploaded_by)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $db->exec($sql);
    echo "Logos table created successfully!\n";

    // Create logo_settings table for storing current logo settings
    $sql = "
        CREATE TABLE IF NOT EXISTS logo_settings (
            id INT PRIMARY KEY AUTO_INCREMENT,
            setting_key VARCHAR(100) NOT NULL UNIQUE,
            logo_id INT,
            setting_value TEXT,
            updated_by INT,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (logo_id) REFERENCES logos(id) ON DELETE SET NULL,
            FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_setting_key (setting_key)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $db->exec($sql);
    echo "Logo settings table created successfully!\n";

    // Insert default settings
    $defaultSettings = [
        ['site_logo', null, 'Main site logo for header'],
        ['footer_logo', null, 'Logo for footer section'],
        ['favicon', null, 'Site favicon'],
        ['mobile_logo', null, 'Logo for mobile navigation'],
        ['email_logo', null, 'Logo for email templates']
    ];

    $stmt = $db->prepare("
        INSERT IGNORE INTO logo_settings (setting_key, logo_id, setting_value)
        VALUES (?, ?, ?)
    ");

    foreach ($defaultSettings as $setting) {
        $stmt->execute($setting);
    }

    echo "Default logo settings inserted!\n";

} catch(PDOException $e) {
    echo "Error creating tables: " . $e->getMessage() . "\n";
}
?>
