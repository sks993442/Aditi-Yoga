<?php
// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start output buffering
ob_start();

// Include the configuration
try {
    require_once '../config/config.php';
    echo "<p style='color:green;'>✓ Config loaded successfully</p>";
} catch (Exception $e) {
    die("<p style='color:red;'>✗ Failed to load config: " . $e->getMessage() . "</p>");
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['test'] = 'Session is working';

echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session Status: " . session_status() . " (2 = active)</p>";

// Test database connection
try {
    $db = Database::getInstance()->getConnection();
    echo "<p style='color:green;'>✓ Database connection successful</p>";
} catch (Exception $e) {
    die("<p style='color:red;'>✗ Database error: " . $e->getMessage() . "</p>");
}

// Test including the header with output buffering
echo "<h2>Testing admin header include:</h2>";
ob_start();
try {
    // Temporarily disable error reporting for the include
    $old_error_level = error_reporting(0);
    
    // Include the header file
    include 'includes/admin-header.php';
    
    // Restore error reporting
    error_reporting($old_error_level);
    
    $header_content = ob_get_clean();
    
    if (empty($header_content)) {
        throw new Exception("Header include returned empty content");
    }
    
    echo "<p style='color:green;'>✓ Admin header included successfully</p>";
    echo "<h3>Header Output (first 500 chars):</h3>";
    echo "<pre>" . htmlspecialchars(substr($header_content, 0, 500)) . "</pre>";
    
} catch (Throwable $e) {
    $header_content = ob_get_clean();
    echo "<p style='color:red;'>✗ Error including admin header: " . $e->getMessage() . "</p>";
    echo "<p>Error in file: " . $e->getFile() . " on line " . $e->getLine() . "</p>";
    
    if (!empty($header_content)) {
        echo "<h3>Header Output Before Error:</h3>";
        echo "<pre>" . htmlspecialchars($header_content) . "</pre>";
    }
    
    // Show the error trace
    echo "<h3>Error Trace:</h3>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// Test if we can still output after the header
echo "<h2>Testing output after header include:</h2>";
echo "<p>If you see this, the script continued executing after the header include.</p>";

// Simple test of admin footer
echo "<h2>Testing admin footer include:</h2>";
ob_start();
try {
    include 'includes/admin-footer.php';
    $footer_content = ob_get_clean();
    echo "<p style='color:green;'>✓ Admin footer included successfully</p>";
    echo "<h3>Footer Output (first 200 chars):</h3>";
    echo "<pre>" . htmlspecialchars(substr($footer_content, 0, 200)) . "</pre>";
} catch (Exception $e) {
    $footer_content = ob_get_clean();
    echo "<p style='color:red;'>✗ Error including admin footer: " . $e->getMessage() . "</p>";
    if (!empty($footer_content)) {
        echo "<h3>Footer Output Before Error:</h3>";
        echo "<pre>" . htmlspecialchars($footer_content) . "</pre>";
    }
}

// Show all defined constants
echo "<h2>Defined Constants (first 20):</h2>";
$constants = get_defined_constants(true)['user'];
$constants = array_slice($constants, 0, 20, true);
echo "<pre>" . print_r($constants, true) . "</pre>";

// Show all session variables
echo "<h2>Session Variables:</h2>";
echo "<pre>" . print_r($_SESSION, true) . "</pre>";
?>
