<?php
require_once '../config/config.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    die('Access Denied');
}

$db = Database::getInstance()->getConnection();
$newEmail = 'av7379410@gmail.com'; // The new admin email

try {
    // First, get the current admin user
    $stmt = $db->query("SELECT id, email FROM users WHERE role = 'admin' ORDER BY id ASC LIMIT 1");
    $admin = $stmt->fetch();
    
    if (!$admin) {
        die('Error: No admin user found in the database.');
    }
    
    echo "Current admin email: " . htmlspecialchars($admin['email']) . "<br>";
    
    // Check if the new email is already in use by another account
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$newEmail, $admin['id']]);
    
    if ($stmt->rowCount() > 0) {
        die('Error: This email is already in use by another account.');
    }
    
    // Update the admin's email
    $stmt = $db->prepare("UPDATE users SET email = ? WHERE id = ? AND role = 'admin'");
    $stmt->execute([$newEmail, $admin['id']]);
    
    if ($stmt->rowCount() > 0) {
        echo "Admin email has been successfully updated to: " . htmlspecialchars($newEmail);
    } else {
        echo "No changes were made. The email might be the same or there was an error updating the admin account.";
    }
    
} catch (PDOException $e) {
    die("Error updating email: " . $e->getMessage());
}

// Provide a link back to the users page
echo '<br><br><a href="users.php">Back to Users Management</a>';
?>
