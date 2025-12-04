<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$host = 'localhost';
$dbname = 'aditi_yoga';
$username = 'root';
$password = '';

// Current and new email
$currentEmail = 'admin@aditiyoga.com';
$newEmail = 'admin@example.com'; // Change this to your desired email

try {
    // Create PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if current admin exists
    $stmt = $pdo->prepare("SELECT id, email, role FROM users WHERE email = ?");
    $stmt->execute([$currentEmail]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "Current admin found:<br>";
        echo "ID: " . htmlspecialchars($admin['id']) . "<br>";
        echo "Current Email: " . htmlspecialchars($admin['email']) . "<br>";
        echo "Role: " . htmlspecialchars($admin['role']) . "<br><br>";
        
        // Check if new email already exists
        $stmt = $pdo->prepare("SELECT id, email, role FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$newEmail, $admin['id']]);
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existingUser) {
            echo "<div style='color: red;'>❌ Error: The email '$newEmail' is already in use by another user (ID: {$existingUser['id']}, Role: {$existingUser['role']}).</div>";
        } else {
            // Update the email
            $updateStmt = $pdo->prepare("UPDATE users SET email = ? WHERE email = ?");
            $updateStmt->execute([$newEmail, $currentEmail]);
            
            echo "<div style='color: green;'>✅ Successfully updated admin email from '$currentEmail' to '$newEmail'</div><br>";
            echo "You can now log in with the new email address.<br>";
        }
    } else {
        echo "<div style='color: orange;'>⚠️ No admin found with email: $currentEmail</div><br>";
        echo "Available admin users in the database:<br>";
        
        $admins = $pdo->query("SELECT id, email, role, status FROM users WHERE role = 'admin' ORDER BY id")->fetchAll();
        if (count($admins) > 0) {
            echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Email</th><th>Role</th><th>Status</th></tr>";
            foreach ($admins as $admin) {
                echo sprintf(
                    "<tr><td>%s</td><td>%s</td><td>%s</td><td>%s</td></tr>",
                    htmlspecialchars($admin['id']),
                    htmlspecialchars($admin['email']),
                    htmlspecialchars($admin['role']),
                    htmlspecialchars($admin['status'])
                );
            }
            echo "</table>";
        } else {
            echo "No admin users found in the database.";
        }
    }
    
} catch (PDOException $e) {
    echo "<div style='color: red;'>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</div>";
}

// Show form to update email
echo "<br><br><hr><br>";
echo "<h3>Update Admin Email</h3>";
echo "<form method='post' style='max-width: 500px; margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 5px;'>";
echo "<div style='margin-bottom: 15px;'>";
echo "<label for='current_email' style='display: block; margin-bottom: 5px;'>Current Admin Email:</label>";
echo "<input type='email' id='current_email' name='current_email' value='" . htmlspecialchars($currentEmail) . "' style='width: 100%; padding: 8px;'>";
echo "</div>";

echo "<div style='margin-bottom: 15px;'>";
echo "<label for='new_email' style='display: block; margin-bottom: 5px;'>New Admin Email:</label>";
echo "<input type='email' id='new_email' name='new_email' value='" . htmlspecialchars($newEmail) . "' style='width: 100%; padding: 8px;'>";
echo "</div>";

echo "<button type='submit' style='background-color: #4CAF50; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer;'>Update Email</button>";
echo "</form>";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentEmail = $_POST['current_email'] ?? '';
    $newEmail = $_POST['new_email'] ?? '';
    
    if (!empty($currentEmail) && !empty($newEmail)) {
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Check if current admin exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND role = 'admin'");
            $stmt->execute([$currentEmail]);
            
            if ($stmt->rowCount() > 0) {
                // Check if new email is already in use
                $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $checkStmt->execute([$newEmail]);
                
                if ($checkStmt->rowCount() > 0) {
                    echo "<div style='color: red; margin-top: 20px;'>❌ Error: The email '$newEmail' is already in use.</div>";
                } else {
                    // Update the email
                    $updateStmt = $pdo->prepare("UPDATE users SET email = ? WHERE email = ?");
                    $updateStmt->execute([$newEmail, $currentEmail]);
                    
                    echo "<div style='color: green; margin-top: 20px;'>✅ Successfully updated admin email from '$currentEmail' to '$newEmail'</div>";
                    echo "<script>setTimeout(function() { window.location.reload(); }, 2000);</script>";
                }
            } else {
                echo "<div style='color: red; margin-top: 20px;'>❌ Error: No admin found with email: $currentEmail</div>";
            }
            
        } catch (PDOException $e) {
            echo "<div style='color: red; margin-top: 20px;'>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        echo "<div style='color: red; margin-top: 20px;'>❌ Please provide both current and new email addresses.</div>";
    }
}
?>
