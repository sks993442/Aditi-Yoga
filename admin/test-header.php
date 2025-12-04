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

// Test session
session_start();
$_SESSION['test'] = 'Session is working';

// Test database connection
try {
    $db = Database::getInstance()->getConnection();
    echo "<p style='color:green;'>✓ Database connection successful</p>";
} catch (Exception $e) {
    die("<p style='color:red;'>✗ Database error: " . $e->getMessage() . "</p>");
}

// Test including the header
echo "<h2>Testing admin header include:</h2>";
ob_start();
try {
    // Include the header file directly
    include 'includes/admin-header.php';
    $header_content = ob_get_clean();
    echo "<p style='color:green;'>✓ Admin header included successfully</p>";
    echo "<h3>Header Output:</h3>";
    echo "<pre>" . htmlspecialchars($header_content) . "</pre>";
} catch (Error $e) {
    $error = $e;
    $header_content = ob_get_clean();
    echo "<p style='color:red;'>✗ Error including admin header: " . $e->getMessage() . "</p>";
    echo "<p>Error in file: " . $e->getFile() . " on line " . $e->getLine() . "</p>";
    
    // Show the header content up to the error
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
    echo "<h3>Footer Output:</h3>";
    echo "<pre>" . htmlspecialchars($footer_content) . "</pre>";
} catch (Exception $e) {
    $footer_content = ob_get_clean();
    echo "<p style='color:red;'>✗ Error including admin footer: " . $e->getMessage() . "</p>";
    if (!empty($footer_content)) {
        echo "<h3>Footer Output Before Error:</h3>";
        echo "<pre>" . htmlspecialchars($footer_content) . "</pre>";
    }
}

// Show all defined constants
echo "<h2>Defined Constants:</h2>";
$constants = get_defined_constants(true)['user'];
echo "<pre>" . print_r($constants, true) . "</pre>";

// Show all defined variables
echo "<h2>Session Variables:</h2>";
echo "<pre>" . print_r($_SESSION, true) . "</pre>";

// Show all loaded extensions
echo "<h2>Loaded Extensions:</h2>";
echo "<pre>" . print_r(get_loaded_extensions(), true) . "</pre>";

// Show PHP info
echo "<h2>PHP Info:</h2>";
ob_start();
phpinfo();
$phpinfo = ob_get_clean();
// Only show the first part to avoid overwhelming output
$phpinfo = substr($phpinfo, 0, 2000);
echo $phpinfo . "... (truncated)";
?>
