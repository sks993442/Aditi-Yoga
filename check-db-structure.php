<?php
require_once 'config/config.php';

// Create database connection
$db = Database::getInstance()->getConnection();

// Check if profile_photo column exists
$stmt = $db->query("SHOW COLUMNS FROM users LIKE 'profile_photo'");
$columnExists = $stmt->rowCount() > 0;

// Get table structure
$stmt = $db->query("DESCRIBE users");
$tableStructure = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Structure Check - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Database Structure Check</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-<?= $columnExists ? 'success' : 'warning' ?> mb-4">
                            <h5>Profile Photo Column Status:</h5>
                            <p class="mb-0">
                                <?php if ($columnExists): ?>
                                    <i class="fas fa-check-circle me-2"></i> The 'profile_photo' column exists in the users table.
                                <?php else: ?>
                                    <i class="fas fa-exclamation-triangle me-2"></i> The 'profile_photo' column is MISSING from the users table.
                                <?php endif; ?>
                            </p>
                        </div>

                        <h5 class="mb-3">Users Table Structure:</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Field</th>
                                        <th>Type</th>
                                        <th>Null</th>
                                        <th>Key</th>
                                        <th>Default</th>
                                        <th>Extra</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($tableStructure as $column): ?>
                                        <tr class="<?= $column['Field'] === 'profile_photo' ? 'table-success' : '' ?>">
                                            <td><?= htmlspecialchars($column['Field']) ?></td>
                                            <td><?= htmlspecialchars($column['Type']) ?></td>
                                            <td><?= htmlspecialchars($column['Null']) ?></td>
                                            <td><?= htmlspecialchars($column['Key']) ?></td>
                                            <td><?= htmlspecialchars($column['Default'] ?? 'NULL') ?></td>
                                            <td><?= htmlspecialchars($column['Extra']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if (!$columnExists): ?>
                            <div class="mt-4 p-3 bg-light rounded">
                                <h5>How to Add the Missing Column:</h5>
                                <ol>
                                    <li>Open phpMyAdmin or your preferred MySQL client</li>
                                    <li>Run the following SQL command:
                                        <pre class="bg-dark text-light p-3 mt-2 rounded">
ALTER TABLE `users` 
ADD COLUMN `profile_photo` VARCHAR(255) NULL DEFAULT NULL 
COMMENT 'Stores the path to the user\'s profile photo' 
AFTER `status`;</pre>
                                    </li>
                                    <li>Or run the SQL file we created earlier:
                                        <pre class="bg-dark text-light p-3 mt-2 rounded">
mysql -u your_username -p aditi_yoga < database/add-profile-photo-column.sql</pre>
                                    </li>
                                </ol>
                            </div>
                        <?php endif; ?>

                        <div class="mt-4">
                            <a href="test-profile-photo.php" class="btn btn-primary">
                                <i class="fas fa-camera me-2"></i>Test Profile Photo Upload
                            </a>
                            <a href="dashboard.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
