<?php
echo "<h1>Cache Clearing Utility</h1>";
echo "<hr>";

// Clear OPcache if available
if (function_exists('opcache_reset')) {
    if (opcache_reset()) {
        echo "<p style='color: green;'>✅ OPcache cleared successfully</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to clear OPcache</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ️ OPcache not available or not enabled</p>";
}

// Clear session
session_start();
session_unset();
echo "<p style='color: green;'>✅ Session data cleared</p>";

// Set headers to prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
echo "<p style='color: green;'>✅ Cache headers set</p>";

echo "<hr>";
echo "<h2>Next Steps:</h2>";
echo "<ol>";
echo "<li>Hard refresh your browser (Ctrl+Shift+R or Cmd+Shift+R)</li>";
echo "<li>Restart XAMPP Apache if needed</li>";
echo "<li>Try accessing your pages again</li>";
echo "</ol>";

echo "<hr>";
echo "<p><a href='test-data-sync.php'>Run Data Sync Test</a> | <a href='index.php'>Go to Homepage</a></p>";
?>
