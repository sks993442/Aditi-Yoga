<?php
// Diagnostic script to check setup
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 Aditi Yoga - Setup Diagnostic</h2>";
echo "<hr>";

// Test 1: Check if config files exist
echo "<h3>1. Configuration Files</h3>";
if (file_exists('config/config.php')) {
    echo "✅ config/config.php exists<br>";
    require_once 'config/config.php';
} else {
    echo "❌ config/config.php NOT FOUND<br>";
}

if (file_exists('config/database.php')) {
    echo "✅ config/database.php exists<br>";
} else {
    echo "❌ config/database.php NOT FOUND<br>";
}

echo "<hr>";

// Test 2: Check database connection
echo "<h3>2. Database Connection</h3>";
try {
    require_once 'config/database.php';
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connection successful<br>";
    echo "Connected to: " . DB_NAME . "<br>";
} catch (Exception $e) {
    echo "❌ Database connection failed<br>";
    echo "Error: " . $e->getMessage() . "<br>";
    echo "<br><strong>Fix:</strong><br>";
    echo "1. Start MySQL in XAMPP<br>";
    echo "2. Create database 'aditi_yoga' in phpMyAdmin<br>";
    echo "3. Import database/schema.sql<br>";
    die();
}

echo "<hr>";

// Test 3: Check if tables exist
echo "<h3>3. Database Tables</h3>";
try {
    $tables = ['users', 'courses', 'categories', 'orders'];
    foreach ($tables as $table) {
        $stmt = $db->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Table '$table' exists<br>";
        } else {
            echo "❌ Table '$table' NOT FOUND<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ Error checking tables: " . $e->getMessage() . "<br>";
    echo "<br><strong>Fix:</strong> Import database/schema.sql in phpMyAdmin<br>";
}

echo "<hr>";

// Test 4: Check if admin user exists
echo "<h3>4. Admin User</h3>";
try {
    $stmt = $db->prepare("SELECT * FROM users WHERE email = 'admin@aditiyoga.com'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "✅ Admin user exists<br>";
        echo "Email: " . $admin['email'] . "<br>";
        echo "Role: " . $admin['role'] . "<br>";
        echo "Status: " . $admin['status'] . "<br>";
    } else {
        echo "❌ Admin user NOT FOUND<br>";
        echo "<br><strong>Fix:</strong> <a href='create-admin.php'>Click here to create admin user</a><br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// Test 5: Check session
echo "<h3>5. Session Status</h3>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "✅ Session is active<br>";
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
        echo "✅ You are logged in as: " . $_SESSION['user_name'] . "<br>";
        echo "Role: " . $_SESSION['role'] . "<br>";
    } else {
        echo "⚠️ You are not logged in<br>";
    }
} else {
    echo "⚠️ Session not started<br>";
}

echo "<hr>";

// Test 6: Check admin file
echo "<h3>6. Admin Panel Files</h3>";
if (file_exists('admin/index.php')) {
    echo "✅ admin/index.php exists<br>";
} else {
    echo "❌ admin/index.php NOT FOUND<br>";
}

if (file_exists('admin/includes/admin-header.php')) {
    echo "✅ admin/includes/admin-header.php exists<br>";
} else {
    echo "❌ admin/includes/admin-header.php NOT FOUND<br>";
}

echo "<hr>";

// Summary
echo "<h3>📋 Summary</h3>";
echo "<strong>Next Steps:</strong><br>";
echo "1. <a href='create-admin.php' target='_blank'>Create Admin User</a><br>";
echo "2. <a href='login.php' target='_blank'>Login Page</a><br>";
echo "3. <a href='admin/' target='_blank'>Admin Panel</a><br>";
echo "4. <a href='index.php' target='_blank'>Homepage</a><br>";

echo "<hr>";
echo "<p><small>If you see errors above, fix them first before accessing admin panel.</small></p>";
?>
