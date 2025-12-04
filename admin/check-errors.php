<?php
// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'C:/xampp/htdocs/aditi-yoga/php_errors.log');

// Test basic PHP functionality
echo "<h2>PHP Test Page</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";

// Test database connection
echo "<h3>Database Test</h3>";
try {
    require_once '../config/database.php';
    $db = Database::getInstance()->getConnection();
    echo "✓ Database connection successful!<br>";
    
    // Test a simple query
    $stmt = $db->query("SELECT 1");
    echo "✓ Database query test successful!<br>";
    
} catch (Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "<br>";
}

// Test file permissions
echo "<h3>File Permissions</h3>";
$dirs = [
    '../config' => is_writable('../config'),
    '../admin' => is_writable('../admin'),
    '../uploads' => is_writable('../uploads')
];

foreach ($dirs as $dir => $writable) {
    echo "$dir: " . ($writable ? '✓ Writable' : '✗ Not writable') . "<br>";
}

// Check for common issues
echo "<h3>Common Issues Check</h3>";

// Check if mod_rewrite is enabled
if (function_exists('apache_get_modules')) {
    echo "mod_rewrite: " . (in_array('mod_rewrite', apache_get_modules()) ? '✓ Enabled' : '✗ Disabled') . "<br>";
} else {
    echo "mod_rewrite: Could not determine (not running Apache?)<br>";
}

// Check for required PHP extensions
$extensions = ['pdo_mysql', 'mbstring', 'gd', 'curl'];
foreach ($extensions as $ext) {
    echo "$ext: " . (extension_loaded($ext) ? '✓ Loaded' : '✗ Missing') . "<br>";
}

// Check if .htaccess is being read
if (isset($_GET['test-htaccess'])) {
    echo "<div style='color:red;'>If you can see this, .htaccess is NOT working correctly.</div>";
}

// Create a test error to see if logging works
trigger_error("This is a test error message", E_USER_NOTICE);
?>

<h3>Next Steps</h3>
<ol>
    <li><a href="check-errors.php?test-htaccess=1">Test .htaccess</a> - Should show a 404 if working</li>
    <li>Check <a href="../php_errors.log" target="_blank">error log</a> for any errors</li>
    <li>Verify database credentials in <code>config/database.php</code></li>
</ol>

<pre>
If you see a blank page, check:
1. PHP error log (usually in C:\xampp\php\logs\php_error_log)
2. Web server error log (usually in C:\xampp\apache\logs\error.log)
3. Make sure short_open_tag is On in php.ini
</pre>
