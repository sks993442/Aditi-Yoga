<?php
// Update Admin Email Script
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/Database.php';

// New admin email - Change this to your desired email
$newEmail = 'aditiadmin@aditiyoga.com';

// Old admin email (current)
$oldEmail = '124hehe@gmail.com';

try {
    // Get database connection
    $db = Database::getInstance()->getConnection();
    
    // Begin transaction
    $db->beginTransaction();
    
    // 1. Check if admin user exists
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$oldEmail]);
    $admin = $stmt->fetch();
    
    if (!$admin) {
        // If admin doesn't exist with old email, check with new email
        $stmt->execute([$newEmail]);
        $admin = $stmt->fetch();
        
        if (!$admin) {
            throw new Exception("Admin user not found with email: $oldEmail or $newEmail");
        }
        
        echo "✅ Admin already has the new email: $newEmail<br>";
    } else {
        // 2. Update admin email
        $stmt = $db->prepare("UPDATE users SET email = ? WHERE email = ?");
        $stmt->execute([$newEmail, $oldEmail]);
        
        echo "✅ Successfully updated admin email from $oldEmail to $newEmail<br>";
    }
    
    // 3. Update SITE_EMAIL in config file if needed
    $configFile = __DIR__ . '/config/config.php';
    if (file_exists($configFile)) {
        $configContent = file_get_contents($configFile);
        $newConfigContent = preg_replace(
            "/define\('SITE_EMAIL',\s*'.*?'\)/",
            "define('SITE_EMAIL', '" . $newEmail . "')",
            $configContent
        );
        
        if ($newConfigContent !== $configContent) {
            file_put_contents($configFile, $newConfigContent);
            echo "✅ Updated SITE_EMAIL in config file to: $newEmail<br>";
        } else {
            echo "ℹ️ SITE_EMAIL in config file was already set to: $newEmail<br>";
        }
    }
    
    // Commit the transaction
    $db->commit();
    
    echo "<br>✅ All updates completed successfully!<br>";
    echo "<a href='admin/login.php'>Go to Admin Login</a>";
    
} catch (Exception $e) {
    // Rollback the transaction if something failed
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    
    die("❌ Error: " . $e->getMessage());
}

// Security: Delete this file after use
// Uncomment the following line to automatically delete this file after execution
// unlink(__FILE__);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Admin Email</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; padding: 20px; }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .info { color: #17a2b8; }
    </style>
</head>
<body>
    <h2>Admin Email Update</h2>
    <p>This script will update the admin email address in the database and configuration files.</p>
    
    <div class="info">
        <p><strong>Current Admin Email:</strong> <?php echo htmlspecialchars($oldEmail); ?></p>
        <p><strong>New Admin Email:</strong> <?php echo htmlspecialchars($newEmail); ?></p>
    </div>
    
    <div class="mt-4">
        <p>After running this script:</p>
        <ol>
            <li>Log in with the new email address</li>
            <li>Delete this file for security reasons</li>
        </ol>
    </div>
</body>
</html>
