<?php
// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simple test
echo "<h1>Minimal Test</h1>";
echo "<p>If you see this, PHP is working.</p>";

// Test database connection
try {
    require_once '../config/database.php';
    $db = Database::getInstance()->getConnection();
    echo "<p style='color:green;'>✓ Database connection successful!</p>";
    
    // Test a simple query
    $stmt = $db->query("SELECT 1");
    echo "<p style='color:green;'>✓ Database query successful!</p>";
    
} catch (Exception $e) {
    echo "<p style='color:red;'>✗ Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Test session
session_start();
if (!isset($_SESSION['test'])) {
    $_SESSION['test'] = 'Session is working!';
    echo "<p>Session started. Refresh to see the message.</p>";
} else {
    echo "<p>Session test: " . htmlspecialchars($_SESSION['test']) . "</p>";
}

// Test includes
echo "<h3>Testing includes:</h3>";

$files_to_test = [
    '../config/config.php' => 'Config',
    'includes/admin-header.php' => 'Admin Header',
    'includes/admin-footer.php' => 'Admin Footer'
];

foreach ($files_to_test as $file => $name) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        if (is_readable($path)) {
            echo "<p>✓ $name exists and is readable</p>";
        } else {
            echo "<p style='color:orange;'>⚠ $name exists but is not readable (check permissions)</p>";
        }
    } else {
        echo "<p style='color:red;'>✗ $name does not exist at: " . htmlspecialchars($path) . "</p>";
    }
}
?>

<h3>If you still see a blank page:</h3>
<ol>
    <li>Check PHP error log at: C:\xampp\php\logs\php_error_log</li>
    <li>Check Apache error log at: C:\xampp\apache\logs\error.log</li>
    <li>Make sure short_open_tag is On in php.ini</li>
</ol>
