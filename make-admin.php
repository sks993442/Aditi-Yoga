<?php
require_once 'config/config.php';

// Only allow this script to be run from localhost for security
if ($_SERVER['REMOTE_ADDR'] !== '127.0.0.1' && $_SERVER['REMOTE_ADDR'] !== '::1') {
    die('This script can only be run from localhost.');
}

// Check if email is provided
$email = $_GET['email'] ?? 'admin@example.com';
$db = Database::getInstance()->getConnection();

// Get user by email
$stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $action = $_POST['action'];
    
    try {
        if ($action === 'make_admin') {
            $stmt = $db->prepare("UPDATE users SET role = 'admin' WHERE email = ?");
            $stmt->execute([$email]);
            $message = "✅ User with email '$email' is now an admin.";
        } elseif ($action === 'remove_admin') {
            $stmt = $db->prepare("UPDATE users SET role = 'user' WHERE email = ?");
            $stmt->execute([$email]);
            $message = "ℹ️ User with email '$email' is no longer an admin.";
        }
        
        // Refresh user data
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        $message = "❌ Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Access - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 2rem; background-color: #f8f9fa; }
        .container { max-width: 800px; margin: 0 auto; }
        .card { margin-top: 2rem; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); }
        .btn-admin { background-color: #6f42c1; color: white; }
        .btn-admin:hover { background-color: #5a32a3; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Manage Admin Access</h4>
            </div>
            <div class="card-body">
                <?php if ($message): ?>
                    <div class="alert alert-<?= strpos($message, 'Error') !== false ? 'danger' : 'success' ?>">
                        <?= $message ?>
                    </div>
                <?php endif; ?>

                <form method="GET" class="mb-4">
                    <div class="input-group">
                        <input type="email" name="email" class="form-control" placeholder="Enter user email" value="<?= htmlspecialchars($email) ?>">
                        <button type="submit" class="btn btn-primary">Check User</button>
                    </div>
                </form>

                <?php if ($user): ?>
                    <div class="user-info mb-4 p-3 border rounded">
                        <h5>User Information</h5>
                        <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
                        <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                        <p class="mb-1"><strong>Current Role:</strong> 
                            <span class="badge bg-<?= $user['role'] === 'admin' ? 'success' : 'secondary' ?>">
                                <?= ucfirst($user['role'] ?? 'user') ?>
                            </span>
                        </p>
                        <p class="mb-0"><strong>Status:</strong> 
                            <span class="badge bg-<?= $user['status'] === 'active' ? 'success' : 'danger' ?>">
                                <?= ucfirst($user['status'] ?? 'inactive') ?>
                            </span>
                        </p>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="email" value="<?= htmlspecialchars($user['email']) ?>">
                        
                        <?php if ($user['role'] !== 'admin'): ?>
                            <button type="submit" name="action" value="make_admin" class="btn btn-success">
                                <i class="fas fa-user-shield me-2"></i>Make Admin
                            </button>
                        <?php else: ?>
                            <button type="submit" name="action" value="remove_admin" class="btn btn-warning">
                                <i class="fas fa-user-minus me-2"></i>Remove Admin
                            </button>
                        <?php endif; ?>
                    </form>
                <?php elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($email)): ?>
                    <div class="alert alert-warning">
                        No user found with email: <?= htmlspecialchars($email) ?>
                    </div>
                <?php endif; ?>

                <hr class="my-4">
                
                <h5>All Admin Users</h5>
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
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($admins as $admin): ?>
                                    <tr>
                                        <td><?= $admin['id'] ?></td>
                                        <td><?= htmlspecialchars($admin['name']) ?></td>
                                        <td>
                                            <a href="?email=<?= urlencode($admin['email']) ?>#user-info">
                                                <?= htmlspecialchars($admin['email']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $admin['status'] === 'active' ? 'success' : 'secondary' ?>">
                                                <?= ucfirst($admin['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="?email=<?= urlencode($admin['email']) ?>#user-info" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">No admin users found.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
