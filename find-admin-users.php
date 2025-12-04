<?php
require_once __DIR__ . '/config/Database.php';

try {
    // Get database connection
    $db = Database::getInstance()->getConnection();
    
    // Find all admin users
    $stmt = $db->query("SELECT id, name, email, role, status FROM users WHERE role = 'admin' OR email LIKE '%admin%'");
    $adminUsers = $stmt->fetchAll();
    
    if (empty($adminUsers)) {
        // If no admin users found, show all users
        $stmt = $db->query("SELECT id, name, email, role, status FROM users LIMIT 50");
        $allUsers = $stmt->fetchAll();
    }
    
} catch (Exception $e) {
    die("❌ Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Find Admin Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .admin-user { border-left: 4px solid #28a745; }
        .table th { background-color: #f8f9fa; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4">Admin Users</h2>
        
        <?php if (!empty($adminUsers)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($adminUsers as $user): ?>
                            <tr class="<?= ($user['role'] === 'admin') ? 'table-success' : '' ?>">
                                <td><?= htmlspecialchars($user['id']) ?></td>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td>
                                    <span class="badge bg-<?= ($user['role'] === 'admin') ? 'success' : 'secondary' ?>">
                                        <?= htmlspecialchars($user['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= ($user['status'] === 'active') ? 'success' : 'danger' ?>">
                                        <?= htmlspecialchars($user['status']) ?: 'N/A' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif (isset($allUsers)): ?>
            <div class="alert alert-warning">
                No admin users found. Showing all users (first 50):
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allUsers as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['id']) ?></td>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['role']) ?></td>
                                <td><?= htmlspecialchars($user['status'] ?? 'N/A') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">No users found in the database.</div>
        <?php endif; ?>
        
        <div class="mt-4">
            <a href="update-admin-email.php" class="btn btn-primary">Back to Update Admin Email</a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
