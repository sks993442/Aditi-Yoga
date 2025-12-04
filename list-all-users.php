<?php
require_once __DIR__ . '/config/Database.php';

try {
    // Get database connection
    $db = Database::getInstance()->getConnection();
    
    // Get all users with their roles
    $stmt = $db->query("SELECT * FROM users ORDER BY role, name");
    $users = $stmt->fetchAll();
    
    // Get column names
    $columns = [];
    if (!empty($users)) {
        $columns = array_keys($users[0]);
    }
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .admin-row { background-color: #d4edda !important; }
        .table th { background-color: #f8f9fa; position: sticky; top: 0; }
        .table-container { max-height: 80vh; overflow-y: auto; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4">All Users in Database</h2>
        
        <?php if (!empty($users)): ?>
            <div class="alert alert-info">
                Found <?php echo count($users); ?> users in the database.
                <?php 
                    $adminCount = count(array_filter($users, fn($u) => ($u['role'] ?? '') === 'admin'));
                    if ($adminCount > 0) {
                        echo "<br>Admins: $adminCount user" . ($adminCount !== 1 ? 's' : '');
                    }
                ?>
            </div>
            
            <div class="table-responsive table-container">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <?php foreach ($columns as $column): ?>
                                <th><?php echo htmlspecialchars($column); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr class="<?= (($user['role'] ?? '') === 'admin' ? 'admin-row' : '') ?>">
                                <?php foreach ($columns as $column): ?>
                                    <td>
                                        <?php 
                                            $value = $user[$column] ?? '';
                                            if (is_string($value) && (strlen($value) > 50)) {
                                                echo htmlspecialchars(substr($value, 0, 50)) . '...';
                                            } else {
                                                echo htmlspecialchars($value);
                                            }
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                <a href="update-admin-details.php" class="btn btn-primary">
                    Back to Update Admin
                </a>
                <button onclick="window.location.reload()" class="btn btn-secondary">
                    Refresh List
                </button>
            </div>
            
        <?php else: ?>
            <div class="alert alert-warning">
                No users found in the database.
            </div>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
