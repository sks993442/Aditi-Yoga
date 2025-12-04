<?php
require_once '../config/config.php';
require_once '../includes/Database.php';

header('Content-Type: text/plain');
echo "=== Admin User Check ===\n\n";

try {
    $db = Database::getInstance()->getConnection();
    
    // Check admin user
    $stmt = $db->query("SELECT * FROM users WHERE role = 'admin' OR email = 'admin@aditiyoga.com' LIMIT 1");
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "Found admin user:\n";
        echo "ID: " . $admin['id'] . "\n";
        echo "Name: " . $admin['name'] . "\n";
        echo "Email: " . $admin['email'] . "\n";
        echo "Role: " . $admin['role'] . "\n";
        echo "Status: " . $admin['status'] . "\n";
        echo "\nTry logging in with these credentials:\n";
        echo "Email: " . $admin['email'] . "\n";
        echo "Password: (the one you set during installation)\n";
        
        // Check if password is hashed
        if (password_verify('admin123', $admin['password'])) {
            echo "\nNote: Default password 'admin123' works for this account.\n";
        } else {
            echo "\nNote: The default password doesn't work. You'll need to use the password you set.\n";
        }
    } else {
        echo "No admin user found in the database.\n";
        echo "Creating a new admin user...\n\n";
        
        // Create admin user
        $name = 'Admin User';
        $email = 'admin@aditiyoga.com';
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("
            INSERT INTO users (name, email, password, role, status, created_at, updated_at) 
            VALUES (?, ?, ?, 'admin', 'active', NOW(), NOW())
        ");
        
        if ($stmt->execute([$name, $email, $password])) {
            echo "Admin user created successfully!\n";
            echo "Email: admin@aditiyoga.com\n";
            echo "Password: admin123\n";
            echo "\nYou can now log in with these credentials.\n";
        } else {
            echo "Failed to create admin user. Please check database permissions.\n";
        }
    }
    
    echo "\n=== End of Check ===\n";
    
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
    echo "Make sure your database is properly configured in config/config.php\n";
}

echo "\nGo to admin login: http://" . $_SERVER['HTTP_HOST'] . "/aditi-yoga/admin/login.php\n";
echo "Or create a new admin user: http://" . $_SERVER['HTTP_HOST'] . "/aditi-yoga/admin/register.php (if available)\n";
