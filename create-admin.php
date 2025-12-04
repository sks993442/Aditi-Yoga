<?php
// Temporary script to create admin user
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Check if admin exists
    $stmt = $db->prepare("SELECT id FROM users WHERE email = 'admin@aditiyoga.com'");
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo "✅ Admin user already exists!<br>";
        echo "Email: admin@aditiyoga.com<br>";
        echo "Password: admin123<br><br>";
        echo '<a href="login.php">Go to Login</a>';
    } else {
        // Create admin user
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("
            INSERT INTO users (name, email, password, role, status, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        
        $stmt->execute([
            'Admin User',
            'admin@aditiyoga.com',
            $hashedPassword,
            'admin',
            'active'
        ]);
        
        echo "✅ Admin user created successfully!<br><br>";
        echo "<strong>Login Credentials:</strong><br>";
        echo "Email: admin@aditiyoga.com<br>";
        echo "Password: admin123<br><br>";
        echo '<a href="login.php">Go to Login</a><br>';
        echo '<a href="admin/">Go to Admin Panel</a>';
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br><br>";
    echo "Make sure:<br>";
    echo "1. MySQL is running in XAMPP<br>";
    echo "2. Database 'aditi_yoga' exists<br>";
    echo "3. Database schema is imported<br>";
}
?>
