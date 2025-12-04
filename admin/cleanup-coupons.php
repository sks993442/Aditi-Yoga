<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session and check if admin
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    die('Access denied. Please log in as administrator.');
}

// Include database configuration
require_once '../config/database.php';

$message = '';
$tablesDropped = [];
$tablesToDrop = ['coupons', 'coupon_usage'];

try {
    $db = Database::getInstance()->getConnection();
    
    // Check if tables exist and drop them
    foreach ($tablesToDrop as $table) {
        $result = $db->query("SHOW TABLES LIKE '$table'");
        if ($result->rowCount() > 0) {
            $db->exec("DROP TABLE `$table`");
            $tablesDropped[] = $table;
        }
    }
    
    if (!empty($tablesDropped)) {
        $message = "<div class='alert alert-success'>✓ Successfully dropped tables: " . implode(', ', $tablesDropped) . "</div>";
    } else {
        $message = "<div class='alert alert-info'>ℹ No coupon tables found to drop.</div>";
    }
    
    // Delete this file after execution
    unlink(__FILE__);
    
} catch (PDOException $e) {
    $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coupon Cleanup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Coupon Cleanup</h2>
            </div>
            <div class="card-body">
                <?php echo $message; ?>
                <div class="mt-3">
                    <p>This page will automatically redirect in <span id="countdown">5</span> seconds...</p>
                    <a href="index.php" class="btn btn-primary">Go to Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Countdown and redirect
        let seconds = 5;
        const countdown = setInterval(function() {
            seconds--;
            document.getElementById('countdown').textContent = seconds;
            if (seconds <= 0) {
                clearInterval(countdown);
                window.location.href = 'index.php';
            }
        }, 1000);
    </script>
</body>
</html>
