<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../includes/auth.php';

// Create a PDO instance
try {
    $db = Database::getInstance()->getConnection();
    
    // Check if admin already exists
    $stmt = $db->prepare("SELECT id FROM users WHERE email = 'admin@aditiyoga.com'");
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        // Create admin user
        $name = 'Admin User';
        $email = 'admin@aditiyoga.com';
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $phone = '';
        $user_type = 'admin';
        
        $stmt = $db->prepare("
            INSERT INTO users (name, email, password, phone, user_type, role, status) 
            VALUES (?, ?, ?, ?, ?, 'admin', 'active')
        ");
        
        $stmt->execute([$name, $email, $password, $phone, $user_type]);
        
        echo "Admin user created successfully!<br>";
        echo "Email: admin@aditiyoga.com<br>";
        echo "Password: admin123<br>";
        echo "<strong>IMPORTANT:</strong> Please change the default password after logging in!<br>";
    } else {
        // Update existing admin user to ensure it has admin role
        $stmt = $db->prepare("UPDATE users SET role = 'admin', status = 'active' WHERE email = 'admin@aditiyoga.com'");
        $stmt->execute();
        
        echo "Admin user already exists. Updated to ensure admin role is set.<br>";
        echo "Email: admin@aditiyoga.com<br>";
        echo "Try logging in with the default credentials.<br>";
    }
    
    echo "<a href='../admin/login.php'>Go to Admin Login</a>";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
