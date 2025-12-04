<?php
// Simple test to check if database viewer will work
require_once '../config/config.php';

echo "<h1>Database Viewer Test</h1>";

// Test 1: Check if logged in
echo "<h3>Test 1: Login Status</h3>";
if (isLoggedIn()) {
    echo "✅ You are logged in<br>";
    echo "User ID: " . $_SESSION['user_id'] . "<br>";
    echo "User Role: " . $_SESSION['role'] . "<br>";
} else {
    echo "❌ You are NOT logged in<br>";
    echo "<a href='login.php'>Go to Login</a><br>";
}

// Test 2: Check if admin
echo "<h3>Test 2: Admin Status</h3>";
if (isAdmin()) {
    echo "✅ You are an admin<br>";
} else {
    echo "❌ You are NOT an admin<br>";
}

// Test 3: Database connection
echo "<h3>Test 3: Database Connection</h3>";
try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connected successfully<br>";
    echo "Database: " . DB_NAME . "<br>";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
}

// Test 4: Get tables
echo "<h3>Test 4: Get Tables</h3>";
try {
    $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "✅ Found " . count($tables) . " tables<br>";
    echo "<ul>";
    foreach ($tables as $table) {
        $count = $db->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
        echo "<li><strong>$table</strong> - $count rows</li>";
    }
    echo "</ul>";
} catch (Exception $e) {
    echo "❌ Error getting tables: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h3>Conclusion</h3>";
if (isLoggedIn() && isAdmin()) {
    echo "✅ Everything looks good! <a href='database-viewer.php'>Go to Database Viewer</a>";
} else {
    echo "❌ Please login as admin first: <a href='login.php'>Login</a>";
}
?>
