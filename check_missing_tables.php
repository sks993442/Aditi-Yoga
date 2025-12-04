<?php
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();

    echo "Checking for missing tables...<br>";

    $tables = [
        'blog_posts' => false,
        'blog_comments' => false,
        'settings' => false
    ];

    foreach ($tables as $table => &$exists) {
        $stmt = $db->query("SHOW TABLES LIKE '$table'");
        $exists = $stmt->rowCount() > 0;
    }

    $missing = [];
    foreach ($tables as $table => $exists) {
        if (!$exists) {
            $missing[] = $table;
            echo "❌ Missing: $table<br>";
        } else {
            echo "✅ Exists: $table<br>";
        }
    }

    if (!empty($missing)) {
        echo "<br>Creating missing tables...<br>";

        // Create blog_posts table
        if (in_array('blog_posts', $missing)) {
            $sql = "
            CREATE TABLE IF NOT EXISTS blog_posts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                slug VARCHAR(255) UNIQUE NOT NULL,
                content TEXT NOT NULL,
                excerpt TEXT,
                featured_image VARCHAR(255),
                category VARCHAR(100),
                tags VARCHAR(500),
                author_id INT NOT NULL,
                status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
                view_count INT DEFAULT 0,
                published_at TIMESTAMP NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB;
            ";
            $db->exec($sql);
            echo "✅ Created blog_posts table<br>";
        }

        // Create blog_comments table
        if (in_array('blog_comments', $missing)) {
            $sql = "
            CREATE TABLE IF NOT EXISTS blog_comments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                post_id INT NOT NULL,
                user_id INT NOT NULL,
                comment TEXT NOT NULL,
                status ENUM('pending', 'approved', 'spam') DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (post_id) REFERENCES blog_posts(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB;
            ";
            $db->exec($sql);
            echo "✅ Created blog_comments table<br>";
        }

        // Create settings table
        if (in_array('settings', $missing)) {
            $sql = "
            CREATE TABLE IF NOT EXISTS settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) UNIQUE NOT NULL,
                setting_value TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB;
            ";
            $db->exec($sql);
            echo "✅ Created settings table<br>";
        }

        echo "<br>✅ All missing tables created!";
    } else {
        echo "<br>✅ All required tables exist!";
    }

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
