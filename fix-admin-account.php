<?php
require_once __DIR__ . '/config/Database.php';

// New admin details
$adminDetails = [
    'name' => 'Aditi Admin',
    'email' => 'aditiadmin@aditiyoga.com',
    'password' => password_hash('admin123', PASSWORD_DEFAULT),
    'phone' => '+911234567890',
    'status' => 'active',
    'role' => 'admin'
];

try {
    $db = Database::getInstance()->getConnection();
    
    // Begin transaction
    $db->beginTransaction();
    
    // Check if admin exists with any email
    $stmt = $db->query("SELECT * FROM users WHERE role = 'admin' LIMIT 1");
    $existingAdmin = $stmt->fetch();
    
    if ($existingAdmin) {
        // Update existing admin
        $stmt = $db->prepare("
            UPDATE users 
            SET name = :name,
                email = :email,
                phone = :phone,
                password = :password,
                status = :status,
                role = :role,
                updated_at = NOW()
            WHERE id = :id
        ");
        
        $updateData = array_merge($adminDetails, ['id' => $existingAdmin['id']]);
        $stmt->execute($updateData);
        
        $message = "✅ Updated existing admin account";
    } else {
        // Create new admin
        $stmt = $db->prepare("
            INSERT INTO users (name, email, password, phone, status, role, created_at, updated_at)
            VALUES (:name, :email, :password, :phone, :status, :role, NOW(), NOW())
        ");
        
        $stmt->execute($adminDetails);
        $message = "✅ Created new admin account";
    }
    
    // Update SITE_EMAIL in config file
    $configFile = __DIR__ . '/config/config.php';
    if (file_exists($configFile)) {
        $configContent = file_get_contents($configFile);
        $newConfigContent = preg_replace(
            "/define\('SITE_EMAIL',\s*'.*?'\)/",
            "define('SITE_EMAIL', '" . $adminDetails['email'] . "')",
            $configContent
        );
        
        if ($newConfigContent !== $configContent) {
            file_put_contents($configFile, $newConfigContent);
            $message .= "<br>✅ Updated SITE_EMAIL in config file";
        }
    }
    
    // Commit the transaction
    $db->commit();
    
    // Show success message
    echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; border: 1px solid #d4edda; background-color: #d4edda; border-radius: 5px;'>";
    echo "<h2 style='color: #155724;'>$message</h2>";
    
    echo "<div style='background: white; padding: 20px; border-radius: 5px; margin-top: 20px;'>";
    echo "<h3>Admin Login Details:</h3>";
    echo "<table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>";
    echo "<tr><td style='padding: 10px; font-weight: bold; width: 150px;'>Email:</td><td style='padding: 10px;'>" . htmlspecialchars($adminDetails['email']) . "</td></tr>";
    echo "<tr><td style='padding: 10px; font-weight: bold;'>Password:</td><td style='padding: 10px;'>admin123</td></tr>";
    echo "<tr><td style='padding: 10px; font-weight: bold;'>Role:</td><td style='padding: 10px;'><span style='background: #28a745; color: white; padding: 2px 8px; border-radius: 10px;'>admin</span></td></tr>";
    echo "<tr><td style='padding: 10px; font-weight: bold;'>Status:</td><td style='padding: 10px;'><span style='background: #28a745; color: white; padding: 2px 8px; border-radius: 10px;'>active</span></td></tr>";
    echo "</table>";
    echo "</div>";
    
    echo "<div style='margin-top: 20px; padding: 15px; background-color: #fff3cd; border-radius: 5px;'>";
    echo "<h3>Next Steps:</h3>";
    echo "<ol>";
    echo "<li><a href='admin/login.php' style='color: #0c5460; font-weight: bold;'>Log in to Admin Panel</a></li>";
    echo "<li>Change your password after logging in</li>";
    echo "<li>Delete this file for security reasons</li>";
    echo "</ol>";
    echo "</div>";
    
    echo "</div>";
    
} catch (Exception $e) {
    // Rollback the transaction if something failed
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    
    echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; border: 1px solid #f5c6cb; background-color: #f8d7da; border-radius: 5px; color: #721c24;'>";
    echo "<h2>❌ Error Setting Up Admin Account</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Please check the following:</p>";
    echo "<ul>";
    echo "<li>Is the database connection working?</li>";
    echo "<li>Does the users table exist?</li>";
    echo "<li>Check the database credentials in config/Database.php</li>";
    echo "</ul>";
    echo "</div>";
}

// Security: Uncomment the following line to automatically delete this file after execution
// unlink(__FILE__);
?>
