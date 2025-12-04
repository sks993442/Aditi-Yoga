<?php
require_once '../config/config.php';

// Only allow this to be run from command line or localhost for security
if (php_sapi_name() !== 'cli' && $_SERVER['REMOTE_ADDR'] !== '127.0.0.1' && $_SERVER['REMOTE_ADDR'] !== '::1') {
    die('Access denied');
}

$filesToRemove = [
    'admin/request-admin.php',
    'admin/admin-requests.php',
    'admin/create-admin-requests-table.php',
    'database/add_admin_requests_table.sql'
];

// Remove the navigation link from admin-header.php
$headerFile = 'admin/includes/admin-header.php';
if (file_exists($headerFile)) {
    $content = file_get_contents($headerFile);
    $pattern = '/<a class="nav-link .*?admin-requests\.php.*?<\/a>\s*/s';
    $content = preg_replace($pattern, '', $content);
    file_put_contents($headerFile, $content);
}

// Drop the admin_requests table if it exists
try {
    $db = Database::getInstance()->getConnection();
    $db->exec("DROP TABLE IF EXISTS admin_requests");
    echo "Dropped 'admin_requests' table\n";
} catch (PDOException $e) {
    echo "Error dropping table: " . $e->getMessage() . "\n";
}

// Remove created files
foreach ($filesToRemove as $file) {
    if (file_exists($file)) {
        if (unlink($file)) {
            echo "Removed: $file\n";
        } else {
            echo "Failed to remove: $file\n";
        }
    } else {
        echo "File not found: $file\n";
    }
}

echo "Rollback completed. The admin requests functionality has been removed.\n";
?>
