<?php
// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Simple test output
echo "<h1>Database & Session Test</h1>";
echo "<p>If you see this, PHP is working.</p>";

// Test database connection
try {
    require_once '../config/database.php';
    $db = Database::getInstance()->getConnection();
    echo "<p style='color:green;'>✓ Database connection successful!</p>";
    
    // Test a simple query
    $stmt = $db->query("SELECT COUNT(*) FROM users");
    $userCount = $stmt->fetchColumn();
    echo "<p>Found $userCount users in the database.</p>";
    
} catch (Exception $e) {
    echo "<p style='color:red;'>✗ Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Test session
if (!isset($_SESSION['test_counter'])) {
    $_SESSION['test_counter'] = 1;
    echo "<p>Session started. Counter set to 1.</p>";
} else {
    $_SESSION['test_counter']++;
    echo "<p>Session counter: " . $_SESSION['test_counter'] . " (refresh to increment)</p>";
}

// Test including the header
echo "<h3>Testing admin header include:</h3>";
ob_start();
try {
    include 'includes/admin-header.php';
    $header_content = ob_get_clean();
    echo "<p style='color:green;'>✓ Admin header included successfully!</p>";
} catch (Exception $e) {
    $header_content = ob_get_clean();
    echo "<p style='color:red;'>✗ Error including admin header: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($header_content) . "</pre>";
}

// Test including the footer
echo "<h3>Testing admin footer include:</h3>";
ob_start();
try {
    include 'includes/admin-footer.php';
    $footer_content = ob_get_clean();
    echo "<p style='color:green;'>✓ Admin footer included successfully!</p>";
} catch (Exception $e) {
    $footer_content = ob_get_clean();
    echo "<p style='color:red;'>✗ Error including admin footer: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($footer_content) . "</pre>";
}

// Test if user is logged in
echo "<h3>Session Information:</h3>";
echo "<pre>" . print_r($_SESSION, true) . "</pre>";

// Test database tables
try {
    echo "<h3>Database Tables:</h3>";
    $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>" . htmlspecialchars($table) . "</li>";
    }
    echo "</ul>";
} catch (Exception $e) {
    echo "<p style='color:red;'>Error listing tables: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>

<h3>Next Steps:</h3>
<ol>
    <li>If you see database errors, check your database credentials in <code>config/database.php</code></li>
    <li>If you see session errors, check PHP's session configuration</li>
    <li>If you see include errors, check file permissions and paths</li>
</ol>
