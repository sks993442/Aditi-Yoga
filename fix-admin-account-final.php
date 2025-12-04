<?php
require_once __DIR__ . '/config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Start transaction
    $db->beginTransaction();
    
    // 1. First, fix any duplicate emails
    $email = 'aditiadmin@aditiyoga.com';
    
    // Find all users with this email
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $duplicates = $stmt->fetchAll();
    
    if (count($duplicates) > 1) {
        // Keep the first one, delete others
        $keepId = $duplicates[0]['id'];
        $stmt = $db->prepare("DELETE FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $keepId]);
        echo "✅ Removed " . (count($duplicates) - 1) . " duplicate account(s)<br>";
    }
    
    // 2. Check if admin exists with this email
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    
    if ($admin) {
        // Update existing admin
        $stmt = $db->prepare("
            UPDATE users 
            SET name = 'Aditi Admin',
                role = 'admin',
                status = 'active',
                email_verified = 1,
                updated_at = NOW()
            WHERE email = ?
        ");
        $stmt->execute([$email]);
        echo "✅ Updated existing admin account<br>";
    } else {
        // Create new admin
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $db->prepare("
            INSERT INTO users (name, email, password, role, status, email_verified, created_at, updated_at)
            VALUES (?, ?, ?, 'admin', 'active', 1, NOW(), NOW())
        ");
        $stmt->execute(['Aditi Admin', $email, $hashedPassword]);
        echo "✅ Created new admin account<br>";
    }
    
    // 3. Update SITE_EMAIL in config file
    $configFile = __DIR__ . '/config/config.php';
    if (file_exists($configFile)) {
        $configContent = file_get_contents($configFile);
        $newConfigContent = preg_replace(
            "/define\('SITE_EMAIL',\s*'.*?'\)/",
            "define('SITE_EMAIL', '$email')",
            $configContent
        );
        
        if ($newConfigContent !== $configContent) {
            file_put_contents($configFile, $newConfigContent);
            echo "✅ Updated SITE_EMAIL in config file<br>";
        }
    }
    
    // Commit all changes
    $db->commit();
    
    // Show success message with login details
    echo "<div style='margin-top: 20px; padding: 20px; background: #d4edda; border-radius: 5px;'>";
    echo "<h3>✅ Admin Account Ready!</h3>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
    echo "<p><a href='admin/login.php' style='color: #155724; font-weight: bold;'>Go to Admin Login</a></p>";
    echo "</div>";
    
} catch (Exception $e) {
    // Rollback on error
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    
    echo "<div style='margin-top: 20px; padding: 20px; background: #f8d7da; border-radius: 5px; color: #721c24;'>";
    echo "<h3>❌ Error</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fix Admin Account</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6; 
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        .success { color: #155724; }
        .error { color: #721c24; }
        .info { 
            background: #e2f3fd;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            background: #0d6efd;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }
        .btn:hover {
            background: #0b5ed7;
        }
    </style>
</head>
<body>
    <h1>Admin Account Fix</h1>
    <div class="info">
        <p>This script will ensure you have a working admin account with the following details:</p>
        <ul>
            <li><strong>Email:</strong> aditiadmin@aditiyoga.com</li>
            <li><strong>Password:</strong> admin123</li>
            <li><strong>Role:</strong> admin</li>
        </ul>
        <p>After running, please log in and change your password immediately.</p>
    </div>
    
    <h2>Status</h2>
    <div id="status">
        <?php if (!isset($e)): ?>
            <p>✅ Script completed successfully!</p>
            <a href="admin/login.php" class="btn">Go to Admin Login</a>
        <?php endif; ?>
    </div>
    
    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee;">
        <p><strong>Note:</strong> For security reasons, please delete this file after use.</p>
    </div>
</body>
</html>
