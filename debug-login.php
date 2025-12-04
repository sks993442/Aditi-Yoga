<?php
// Debug Login Script
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 Login Debug Tool</h2>";
echo "<hr>";

require_once 'config/config.php';
require_once 'includes/auth.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connection successful<br><br>";
    
    // Test credentials
    $testEmail = 'admin@aditiyoga.com';
    $testPassword = 'admin123';
    
    echo "<h3>🔐 Testing Login Process:</h3>";
    echo "Email: <code>$testEmail</code><br>";
    echo "Password: <code>$testPassword</code><br><br>";
    
    // Step 1: Check if user exists
    echo "<h4>Step 1: Checking if user exists...</h4>";
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$testEmail]);
    $user = $stmt->fetch();
    
    if (!$user) {
        echo "❌ <strong>User NOT FOUND in database!</strong><br><br>";
        echo "<div style='background: #fff3cd; padding: 15px; border-radius: 8px; border: 2px solid #ffc107;'>";
        echo "<strong>Solution:</strong> Run the fix script to create admin user<br>";
        echo "<a href='fix-admin.php' style='font-size: 18px; font-weight: bold;'>Click here to create admin user</a>";
        echo "</div>";
        die();
    }
    
    echo "✅ User found in database<br>";
    echo "<strong>User Details:</strong><br>";
    echo "ID: " . $user['id'] . "<br>";
    echo "Name: " . $user['name'] . "<br>";
    echo "Email: " . $user['email'] . "<br>";
    echo "Role: " . $user['role'] . "<br>";
    echo "Status: " . $user['status'] . "<br>";
    echo "Password Hash: " . substr($user['password'], 0, 30) . "...<br><br>";
    
    // Step 2: Check user status
    echo "<h4>Step 2: Checking user status...</h4>";
    if ($user['status'] === 'blocked') {
        echo "❌ <strong>Account is BLOCKED!</strong><br>";
        echo "Updating status to 'active'...<br>";
        $stmt = $db->prepare("UPDATE users SET status = 'active' WHERE id = ?");
        $stmt->execute([$user['id']]);
        echo "✅ Status updated to active<br><br>";
    } else {
        echo "✅ User status is: " . $user['status'] . "<br><br>";
    }
    
    // Step 3: Check user role
    echo "<h4>Step 3: Checking user role...</h4>";
    if ($user['role'] !== 'admin') {
        echo "❌ <strong>User role is '{$user['role']}', not 'admin'!</strong><br>";
        echo "Updating role to 'admin'...<br>";
        $stmt = $db->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
        $stmt->execute([$user['id']]);
        echo "✅ Role updated to admin<br><br>";
    } else {
        echo "✅ User role is: admin<br><br>";
    }
    
    // Step 4: Test password verification
    echo "<h4>Step 4: Testing password verification...</h4>";
    $passwordMatch = password_verify($testPassword, $user['password']);
    
    if ($passwordMatch) {
        echo "✅ <strong>Password verification SUCCESSFUL!</strong><br>";
        echo "The password 'admin123' matches the stored hash<br><br>";
    } else {
        echo "❌ <strong>Password verification FAILED!</strong><br>";
        echo "The password 'admin123' does NOT match the stored hash<br>";
        echo "This is the problem! Resetting password...<br><br>";
        
        // Reset password
        $newHash = password_hash($testPassword, PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$newHash, $user['id']]);
        
        echo "✅ Password has been reset<br>";
        echo "New hash created: " . substr($newHash, 0, 30) . "...<br><br>";
        
        // Verify new password
        if (password_verify($testPassword, $newHash)) {
            echo "✅ New password verified successfully!<br><br>";
        }
    }
    
    // Step 5: Test Auth class login
    echo "<h4>Step 5: Testing Auth class login...</h4>";
    $auth = new Auth();
    $result = $auth->login($testEmail, $testPassword);
    
    if ($result['success']) {
        echo "✅ <strong>Login via Auth class SUCCESSFUL!</strong><br>";
        echo "Message: " . $result['message'] . "<br><br>";
        
        // Check session
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
            echo "✅ Session created successfully<br>";
            echo "User ID: " . $_SESSION['user_id'] . "<br>";
            echo "User Name: " . $_SESSION['user_name'] . "<br>";
            echo "Role: " . $_SESSION['role'] . "<br><br>";
        }
    } else {
        echo "❌ <strong>Login via Auth class FAILED!</strong><br>";
        echo "Error: " . $result['message'] . "<br><br>";
    }
    
    // Final Summary
    echo "<hr>";
    echo "<h3>📋 Summary:</h3>";
    
    // Re-fetch user to get updated data
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$testEmail]);
    $finalUser = $stmt->fetch();
    
    echo "<div style='background: #d1fae5; padding: 20px; border-radius: 8px; border: 2px solid #10b981;'>";
    echo "<h4>✅ Admin User is Ready!</h4>";
    echo "<strong>Email:</strong> <code style='background: white; padding: 5px 10px;'>admin@aditiyoga.com</code><br>";
    echo "<strong>Password:</strong> <code style='background: white; padding: 5px 10px;'>admin123</code><br>";
    echo "<strong>Role:</strong> " . $finalUser['role'] . "<br>";
    echo "<strong>Status:</strong> " . $finalUser['status'] . "<br>";
    echo "</div>";
    echo "<br>";
    
    echo "<h3>🚀 Try Logging In Now:</h3>";
    echo "<ol style='font-size: 16px;'>";
    echo "<li><a href='admin/login.php' style='font-weight: bold; font-size: 18px;'>Go to Admin Login Page</a></li>";
    echo "<li>Enter email: <code>admin@aditiyoga.com</code></li>";
    echo "<li>Enter password: <code>admin123</code></li>";
    echo "<li>Click 'Sign In to Dashboard'</li>";
    echo "</ol>";
    
    echo "<p style='background: #fef3c7; padding: 15px; border-radius: 8px; border: 2px solid #f59e0b;'>";
    echo "<strong>⚠️ Note:</strong> If you still can't login, clear your browser cookies and try again.";
    echo "</p>";
    
} catch (Exception $e) {
    echo "<div style='background: #fee; padding: 20px; border-radius: 8px; border: 2px solid #f00;'>";
    echo "❌ <strong>Error:</strong> " . $e->getMessage() . "<br><br>";
    echo "<strong>Make sure:</strong><br>";
    echo "1. MySQL is running in XAMPP<br>";
    echo "2. Database 'aditi_yoga' exists<br>";
    echo "3. Database schema is imported<br>";
    echo "</div>";
}
?>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 20px;
    background: #f5f5f5;
    max-width: 900px;
    margin: 0 auto;
}
h2, h3, h4 {
    color: #333;
}
code {
    font-size: 14px;
    font-weight: bold;
    background: #f0f0f0;
    padding: 2px 6px;
    border-radius: 4px;
}
a {
    color: #0ea5e9;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
hr {
    margin: 30px 0;
    border: none;
    border-top: 2px solid #ddd;
}
</style>
