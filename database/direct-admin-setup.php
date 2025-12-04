<?php
// Database configuration - Update these if different in your config
$db_host = 'localhost';
$db_name = 'aditi_yoga';
$db_user = 'root';
$db_pass = '';

header('Content-Type: text/plain');
echo "=== Direct Admin Setup ===\n\n";

try {
    // Connect to database
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Connected to database successfully\n\n";
    
    // Check if users table exists
    $tableExists = $pdo->query("SHOW TABLES LIKE 'users'")->rowCount() > 0;
    
    if (!$tableExists) {
        die("❌ Error: The 'users' table doesn't exist. Please import your database first.\n");
    }
    
    // Check for existing admin
    $stmt = $pdo->query("SELECT * FROM users WHERE email = 'admin@aditiyoga.com' OR role = 'admin' LIMIT 1");
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "ℹ️ Found existing admin user:\n";
        echo "   ID: " . ($admin['id'] ?? 'N/A') . "\n";
        echo "   Name: " . ($admin['name'] ?? 'N/A') . "\n";
        echo "   Email: " . $admin['email'] . "\n";
        echo "   Role: " . ($admin['role'] ?? 'N/A') . "\n";
        echo "   Status: " . ($admin['status'] ?? 'N/A') . "\n\n";
        
        // Reset password to 'admin123'
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password = ?, role = 'admin', status = 'active' WHERE id = ?");
        $update->execute([$hashedPassword, $admin['id']]);
        
        echo "✅ Admin password has been reset to 'admin123'\n";
    } else {
        // Create new admin user
        $name = 'Admin User';
        $email = 'admin@aditiyoga.com';
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, role, status, created_at, updated_at) 
            VALUES (?, ?, ?, 'admin', 'active', NOW(), NOW())
        ");
        
        $stmt->execute([$name, $email, $password]);
        $userId = $pdo->lastInsertId();
        
        echo "✅ Created new admin user:\n";
        echo "   ID: $userId\n";
        echo "   Name: $name\n";
        echo "   Email: $email\n";
        echo "   Password: admin123\n";
    }
    
    echo "\n✅ Login with these credentials at:\n";
    echo "   http://" . $_SERVER['HTTP_HOST'] . "/aditi-yoga/admin/login.php\n";
    echo "   Email: admin@aditiyoga.com\n";
    echo "   Password: admin123\n\n";
    echo "⚠️ IMPORTANT: Change this password immediately after logging in!\n";
    
} catch (PDOException $e) {
    echo "❌ Database Error: " . $e->getMessage() . "\n\n";
    
    // Common issues
    if ($e->getCode() == 1045) {
        echo "Check your database credentials in the script.\n";
        echo "Current settings:\n";
        echo "- Host: $db_host\n";
        echo "- Database: $db_name\n";
        echo "- Username: $db_user\n";
        echo "- Password: " . (empty($db_pass) ? '[empty]' : '[set]') . "\n";
    } elseif ($e->getCode() == 1049) {
        echo "The database '$db_name' doesn't exist. Please create it first.\n";
    } elseif ($e->getCode() == 2002) {
        echo "Cannot connect to the database server. Make sure MySQL is running.\n";
    }
}

echo "\n=== End of Setup ===\n";
