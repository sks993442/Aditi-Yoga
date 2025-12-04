<?php
// Test if GD is loaded
echo "<h2>GD Extension Test</h2>";
if (extension_loaded('gd') && function_exists('gd_info')) {
    echo "<div style='color:green;'>✓ GD is loaded and working!</div>";
    echo "<pre>" . print_r(gd_info(), true) . "</pre>";
} else {
    echo "<div style='color:red;'>✗ GD is NOT loaded</div>";
}

// Check if we need to restart Apache
echo "<h3>Next Steps:</h3>";
echo "<ol>";
if (extension_loaded('gd')) {
    echo "<li>✓ GD is now enabled. Try accessing the admin panel again: ";
    echo "<a href='/aditi-yoga/admin/' target='_blank'>Go to Admin Panel</a></li>";
} else {
    echo "<li>✗ GD is still not loaded. Please restart Apache from XAMPP Control Panel.</li>";
}
echo "<li>If you still see issues, check the <a href='check-errors.php'>full diagnostic</a></li>";
echo "</ol>";
?>
