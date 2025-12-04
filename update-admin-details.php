<?php
// Update Admin Details Script
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/Database.php';

// Current admin email (the one you're updating from)
$currentEmail = '124hehe@gmail.com';

// New admin details - Update these values as needed
$adminDetails = [
    'name' => 'Aditi Admin',  // New admin name
    'email' => 'aditiadmin@aditiyoga.com',  // New email
    'phone' => '+911234567890',  // Update phone number
    'status' => 'active',
    'role' => 'admin'
];

try {
    // Get database connection
    $db = Database::getInstance()->getConnection();
    
    // Begin transaction
    $db->beginTransaction();
    
    // 1. Check if admin user exists
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$currentEmail]);
    $admin = $stmt->fetch();
    
    if (!$admin) {
        throw new Exception("Admin user not found with email: $currentEmail");
    }
    
    // 2. Update admin details
    $stmt = $db->prepare("
        UPDATE users 
        SET name = :name,
            email = :email,
            phone = :phone,
            status = :status,
            role = :role,
            updated_at = NOW()
        WHERE id = :id
    ");
    
    $updateData = array_merge($adminDetails, ['id' => $admin['id']]);
    $stmt->execute($updateData);
    
    // 3. Update SITE_EMAIL in config file if email is being changed
    if ($currentEmail !== $adminDetails['email']) {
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
                echo "✅ Updated SITE_EMAIL in config file to: " . htmlspecialchars($adminDetails['email']) . "<br>";
            }
        }
    }
    
    // Commit the transaction
    $db->commit();
    
    // Show success message
    echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; border: 1px solid #d4edda; background-color: #d4edda; border-radius: 5px;'>";
    echo "<h2 style='color: #155724;'>✅ Admin Details Updated Successfully</h2>";
    echo "<div style='background: white; padding: 20px; border-radius: 5px; margin-top: 20px;'>";
    echo "<h3>Updated Admin Details:</h3>";
    echo "<table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>";
    
    foreach ($adminDetails as $key => $value) {
        echo "<tr style='border-bottom: 1px solid #dee2e6;'>";
        echo "<td style='padding: 10px; font-weight: bold; width: 120px;'>" . ucfirst($key) . "</td>";
        echo "<td style='padding: 10px;'>" . htmlspecialchars($value) . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    echo "</div>";
    
    echo "<div style='margin-top: 20px; padding: 15px; background-color: #fff3cd; border-radius: 5px;'>";
    echo "<h3>Next Steps:</h3>";
    echo "<ol>";
    echo "<li>Log out of the admin panel if you're currently logged in</li>";
    echo "<li><a href='admin/login.php' style='color: #0c5460; font-weight: bold;'>Log in with your new email</a></li>";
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
    echo "<h2>❌ Error Updating Admin Details</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Please check the following:</p>";
    echo "<ul>";
    echo "<li>Is the database connection working?</li>";
    echo "<li>Is the current email address correct?</li>";
    echo "<li>Do you have write permissions to the config file?</li>";
    echo "</ul>";
    echo "<p><a href='find-admin-users.php' style='color: #721c24; font-weight: bold;'>Check Admin Users</a></p>";
    echo "</div>";
}

// Security: Uncomment the following line to automatically delete this file after execution
// unlink(__FILE__);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Admin Details</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="tel"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn {
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background-color: #218838;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-info {
            color: #0c5460;
            background-color: #d1ecf1;
            border-color: #bee5eb;
        }
    </style>
</head>
<body>
    <div style="max-width: 800px; margin: 0 auto;">
        <h1>Update Admin Details</h1>
        
        <div class="alert alert-info">
            <strong>Current Admin Email:</strong> <?php echo htmlspecialchars($currentEmail); ?>
        </div>
        
        <p>This script will update the admin user's details in the database.</p>
        
        <form method="post" action="">
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($adminDetails['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($adminDetails['email']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($adminDetails['phone']); ?>">
            </div>
            
            <button type="submit" class="btn">Update Admin Details</button>
        </form>
        
        <div style="margin-top: 30px; padding: 15px; background-color: #f8f9fa; border-radius: 4px;">
            <h3>About This Update</h3>
            <p>This will update the following information:</p>
            <ul>
                <li>Admin's full name</li>
                <li>Email address (will also update SITE_EMAIL in config)</li>
                <li>Phone number</li>
                <li>Status and role (set to active/admin)</li>
                <li>Last updated timestamp</li>
            </ul>
            <p><strong>Note:</strong> After updating, you'll need to log in with the new email address.</p>
        </div>
    </div>
</body>
</html>
