<?php
require_once 'config/config.php';

// Only allow this script to be run from localhost for security
if ($_SERVER['REMOTE_ADDR'] !== '127.0.0.1' && $_SERVER['REMOTE_ADDR'] !== '::1') {
    die('This script can only be run from localhost.');
}

$db = Database::getInstance()->getConnection();

// Check if admin user exists
$stmt = $db->prepare("SELECT * FROM users WHERE role = 'admin' LIMIT 1");
$stmt->execute();
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

$message = '';
$adminEmail = 'admin@example.com';
$adminPassword = 'Admin@123'; // Strong password

// Create admin user if not exists
if (!$admin) {
    try {
        $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);
        $stmt = $db->prepare("
            INSERT INTO users (name, email, password, role, status, created_at, updated_at)
            VALUES (?, ?, ?, 'admin', 'active', NOW(), NOW())
        
        ");
        
        $name = 'Administrator';
        $stmt->execute([$name, $adminEmail, $hashedPassword]);
        $adminId = $db->lastInsertId();
        
        $message = "✅ Admin user created successfully!<br><br>";
        $message .= "<strong>Email:</strong> $adminEmail<br>";
        $message .= "<strong>Password:</strong> $adminPassword<br><br>";
        $message .= "<div class='alert alert-warning'>Please change this password after logging in!</div>";
        
    } catch (PDOException $e) {
        $message = "❌ Error creating admin user: " . $e->getMessage();
    }
} else {
    $message = "ℹ️ An admin user already exists with email: " . htmlspecialchars($admin['email']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f8f9fa; 
            padding: 2rem 0;
        }
        .setup-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .btn-admin {
            background-color: #6f42c1;
            color: white;
        }
        .btn-admin:hover {
            background-color: #5a32a3;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="setup-container mt-5">
            <h2 class="text-center mb-4">Admin Setup</h2>
            
            <div class="alert alert-info">
                <?= $message ?>
            </div>
            
            <?php if (isset($adminId)): ?>
                <div class="text-center mt-4">
                    <a href="/aditi-yoga/admin/login.php" class="btn btn-lg btn-admin">
                        <i class="fas fa-sign-in-alt me-2"></i> Go to Admin Login
                    </a>
                </div>
            <?php endif; ?>
            
            <div class="mt-4 pt-3 border-top">
                <h5>Existing Admin Users:</h5>
                <?php
                $stmt = $db->query("SELECT id, name, email, status FROM users WHERE role = 'admin'");
                $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (count($admins) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($admins as $admin): ?>
                                    <tr>
                                        <td><?= $admin['id'] ?></td>
                                        <td><?= htmlspecialchars($admin['name']) ?></td>
                                        <td><?= htmlspecialchars($admin['email']) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $admin['status'] === 'active' ? 'success' : 'secondary' ?>">
                                                <?= ucfirst($admin['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">No admin users found in the database.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
