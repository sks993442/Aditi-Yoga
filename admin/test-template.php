<?php
require_once '../config/config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Template Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Template Test</h1>
        <p>If you can see this, the basic PHP and web server are working.</p>
        
        <div class="card mt-4">
            <div class="card-header">Session Test</div>
            <div class="card-body">
                <?php
                session_start();
                if (!isset($_SESSION['test'])) {
                    $_SESSION['test'] = 'Session is working!';
                    echo "Session started. Refresh to see the message.";
                } else {
                    echo "Session test: " . $_SESSION['test'];
                }
                ?>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">Database Test</div>
            <div class="card-body">
                <?php
                try {
                    $db = Database::getInstance()->getConnection();
                    $stmt = $db->query("SELECT COUNT(*) FROM users");
                    $count = $stmt->fetchColumn();
                    echo "Found $count users in the database.";
                } catch (Exception $e) {
                    echo "Database error: " . $e->getMessage();
                }
                ?>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="/admin/" class="btn btn-primary">Back to Admin</a>
        </div>
    </div>
</body>
</html>
