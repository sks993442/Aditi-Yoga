<?php
// Admin User Fix Script
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔧 Admin User Fix Tool</h2>";
echo "<hr>";

require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connection successful<br><br>";
    
    // Check if users table exists
    $stmt = $db->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() === 0) {
        echo "❌ 'users' table does not exist!<br>";
        echo "Please import database/schema.sql first<br>";
        die();
    }
    echo "✅ Users table exists<br><br>";
    
    // Check if admin user exists
    $stmt = $db->prepare("SELECT * FROM users WHERE email = 'admin@aditiyoga.com'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<h3>📋 Current Admin User Details:</h3>";
        echo "ID: " . $admin['id'] . "<br>";
        echo "Name: " . $admin['name'] . "<br>";
        echo "Email: " . $admin['email'] . "<br>";
        echo "Role: " . $admin['role'] . "<br>";
        echo "Status: " . $admin['status'] . "<br>";
        echo "<br>";
        
        // Delete old admin and create new one
        echo "<h3>🔄 Recreating Admin User...</h3>";
        $stmt = $db->prepare("DELETE FROM users WHERE email = 'admin@aditiyoga.com'");
        $stmt->execute();
        echo "✅ Old admin user deleted<br>";
    } else {
        echo "⚠️ Admin user does not exist. Creating new one...<br><br>";
    }
    
    // Create fresh admin user
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("
        INSERT INTO users (name, email, password, role, status, email_verified, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $result = $stmt->execute([
        'Admin User',
        'admin@aditiyoga.com',
        $hashedPassword,
        'admin',
        'active',
        1
    ]);
    
    if ($result) {
        echo "✅ <strong>Admin user created successfully!</strong><br><br>";
        
        // Verify the user was created
        $stmt = $db->prepare("SELECT * FROM users WHERE email = 'admin@aditiyoga.com'");
        $stmt->execute();
        $newAdmin = $stmt->fetch();
        
        echo "<h3>✅ Verification - New Admin User:</h3>";
        echo "ID: " . $newAdmin['id'] . "<br>";
        echo "Name: " . $newAdmin['name'] . "<br>";
        echo "Email: " . $newAdmin['email'] . "<br>";
        echo "Role: " . $newAdmin['role'] . "<br>";
        echo "Status: " . $newAdmin['status'] . "<br>";
        echo "Email Verified: " . ($newAdmin['email_verified'] ? 'Yes' : 'No') . "<br>";
        echo "<br>";
        
        // Test password verification
        echo "<h3>🔐 Testing Password:</h3>";
        if (password_verify('admin123', $newAdmin['password'])) {
            echo "✅ Password verification successful!<br>";
            echo "Password 'admin123' is correct<br><br>";
        } else {
            echo "❌ Password verification failed!<br><br>";
        }
        
        echo "<hr>";
        echo "<h3>📝 Login Credentials:</h3>";
        echo "<div style='background: #f0f9ff; padding: 20px; border-radius: 8px; border: 2px solid #0ea5e9;'>";
        echo "<strong style='font-size: 18px;'>Email:</strong> <code style='background: white; padding: 5px 10px; border-radius: 4px;'>admin@aditiyoga.com</code><br><br>";
        echo "<strong style='font-size: 18px;'>Password:</strong> <code style='background: white; padding: 5px 10px; border-radius: 4px;'>admin123</code>";
        echo "</div>";
        echo "<br>";
        
        echo "<h3>🚀 Next Steps:</h3>";
        echo "<ol>";
        echo "<li><a href='admin/login.php' style='font-size: 18px; font-weight: bold;'>Click here to go to Admin Login</a></li>";
        echo "<li>Enter the credentials above</li>";
        echo "<li>You should be able to login successfully</li>";
        echo "</ol>";
        
    } else {
        echo "❌ Failed to create admin user<br>";
    }
    
} catch (Exception $e) {
    echo "<div style='background: #fee; padding: 20px; border-radius: 8px; border: 2px solid #f00;'>";
    echo "❌ <strong>Error:</strong> " . $e->getMessage() . "<br><br>";
    echo "<strong>Troubleshooting:</strong><br>";
    echo "1. Make sure MySQL is running in XAMPP<br>";
    echo "2. Database 'aditi_yoga' must exist<br>";
    echo "3. Import database/schema.sql in phpMyAdmin<br>";
    echo "4. Check database credentials in config/database.php<br>";
    echo "</div>";
}
?>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 20px;
    background: #f5f5f5;
}
h2, h3 {
    color: #333;
}
code {
    font-size: 16px;
    font-weight: bold;
}
a {
    color: #0ea5e9;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
