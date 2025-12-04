<?php
// Database configuration
$db_host = 'localhost';
$db_name = 'aditi_yoga';
$db_user = 'root';
$db_pass = '';

header('Content-Type: text/plain');
echo "=== Database Structure Check ===\n\n";

try {
    // Connect to database
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Connected to database successfully\n\n";
    
    // Check if users table exists
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        die("❌ No tables found in the database. Please import your database schema first.\n");
    }
    
    echo "📋 Found tables: " . implode(', ', $tables) . "\n\n";
    
    // Check users table structure
    if (in_array('users', $tables)) {
        echo "🔍 Checking 'users' table structure...\n";
        $columns = $pdo->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN);
        echo "   Columns: " . implode(', ', $columns) . "\n\n";
        
        // Check for admin user
        $stmt = $pdo->query("SELECT * FROM users WHERE role = 'admin' OR email LIKE '%admin%'");
        $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($admins)) {
            echo "👥 Found " . count($admins) . " admin user(s):\n";
            foreach ($admins as $admin) {
                echo "   - ID: {$admin['id']}, Email: {$admin['email']}, Role: {$admin['role']}, Status: {$admin['status']}\n";
            }
        } else {
            echo "ℹ️ No admin users found in the database.\n";
        }
    } else {
        echo "❌ 'users' table not found. This is required for the application to work.\n";
    }
    
    echo "\n=== Database Check Complete ===\n";
    
} catch (PDOException $e) {
    echo "❌ Database Error: " . $e->getMessage() . "\n\n";
    
    if ($e->getCode() == 1045) {
        echo "🔑 Authentication failed. Please check your database credentials.\n";
        echo "   Current settings:\n";
        echo "   - Host: $db_host\n";
        echo "   - Database: $db_name\n";
        echo "   - Username: $db_user\n";
        echo "   - Password: " . (empty($db_pass) ? '[empty]' : '[set]') . "\n";
    } elseif ($e->getCode() == 1049) {
        echo "❌ Database '$db_name' does not exist.\n";
        echo "   Please create the database first.\n";
    } elseif ($e->getCode() == 2002) {
        echo "❌ Cannot connect to the database server.\n";
        echo "   Make sure MySQL is running and the host is correct.\n";
    }
    
    echo "\n=== Troubleshooting Steps ===\n";
    echo "1. Make sure MySQL is running in XAMPP\n";
    echo "2. Check if the database 'aditi_yoga' exists\n";
    echo "3. Verify the database user has proper permissions\n";
    echo "4. Check if the 'users' table exists with the correct structure\n";
}

echo "\n=== End of Check ===\n";
