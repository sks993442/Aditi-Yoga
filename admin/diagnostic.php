<?php
// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Check if we should simulate being logged in
$simulate_login = isset($_GET['simulate_login']);

// If simulating login, set up a test session
if ($simulate_login) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_role'] = 'admin';
    header('Location: diagnostic.php');
    exit;
}

// Check if we're logged in
$is_logged_in = !empty($_SESSION['user_id']) && !empty($_SESSION['user_role']);

// Include the configuration
try {
    require_once '../config/config.php';
    $config_loaded = true;
} catch (Exception $e) {
    die("<div style='color:red;'>Failed to load config: " . $e->getMessage() . "</div>");
}

// Test database connection
$db_connected = false;
if ($config_loaded) {
    try {
        $db = Database::getInstance()->getConnection();
        $db_connected = true;
    } catch (Exception $e) {
        $db_error = $e->getMessage();
    }
}

// Test includes
$header_loaded = false;
$footer_loaded = false;

// Test header include
ob_start();
@include 'includes/admin-header.php';
$header_content = ob_get_clean();
$header_loaded = !empty($header_content);

// Test footer include
ob_start();
@include 'includes/admin-footer.php';
$footer_content = ob_get_clean();
$footer_loaded = !empty($footer_content);

// Test if we can query the database
$tables_exist = [];
$users_count = 0;

if ($db_connected) {
    try {
        // Check if users table exists and get count
        $stmt = $db->query("SHOW TABLES LIKE 'users'");
        $tables_exist['users'] = $stmt->rowCount() > 0;
        
        if ($tables_exist['users']) {
            $users_count = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        }
        
        // Check other important tables
        $tables_to_check = ['courses', 'categories', 'practice_library', 'orders'];
        foreach ($tables_to_check as $table) {
            $stmt = $db->query("SHOW TABLES LIKE '$table'");
            $tables_exist[$table] = $stmt->rowCount() > 0;
        }
    } catch (Exception $e) {
        $db_error = $e->getMessage();
    }
}

// Output the diagnostic information
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel Diagnostic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .status-ok { color: green; font-weight: bold; }
        .status-error { color: red; font-weight: bold; }
        .status-warning { color: orange; font-weight: bold; }
        .card { margin-bottom: 20px; }
        .table th { width: 50%; }
    </style>
</head>
<body>
    <div class="container py-4">
        <h1 class="mb-4">Admin Panel Diagnostic</h1>
        
        <?php if (!$is_logged_in): ?>
            <div class="alert alert-warning">
                <h4 class="alert-heading">Not Logged In</h4>
                <p>You are not currently logged in. Some checks may fail due to missing session data.</p>
                <hr>
                <p class="mb-0">
                    <a href="login.php" class="btn btn-primary">Go to Login</a> 
                    <a href="diagnostic.php?simulate_login=1" class="btn btn-outline-secondary">Simulate Login (for testing)</a>
                </p>
            </div>
        <?php else: ?>
            <div class="alert alert-success">
                Logged in as User ID: <?php echo htmlspecialchars($_SESSION['user_id']); ?> 
                (Role: <?php echo htmlspecialchars($_SESSION['user_role']); ?>)
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">System Information</div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>PHP Version</th>
                                <td><?php echo phpversion(); ?></td>
                            </tr>
                            <tr>
                                <th>Server Software</th>
                                <td><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>
                            </tr>
                            <tr>
                                <th>Session Status</th>
                                <td class="<?php echo session_status() === PHP_SESSION_ACTIVE ? 'status-ok' : 'status-error'; ?>">
                                    <?php 
                                    echo session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive'; 
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Config Loaded</th>
                                <td class="status-ok">Yes</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">File Includes</div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Admin Header</th>
                                <td class="<?php echo $header_loaded ? 'status-ok' : 'status-error'; ?>">
                                    <?php echo $header_loaded ? 'Loaded successfully' : 'Failed to load'; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Admin Footer</th>
                                <td class="<?php echo $footer_loaded ? 'status-ok' : 'status-error'; ?>">
                                    <?php echo $footer_loaded ? 'Loaded successfully' : 'Failed to load'; ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Database Connection</div>
                    <div class="card-body">
                        <?php if ($db_connected): ?>
                            <div class="alert alert-success">
                                <strong>✓ Connected to database</strong><br>
                                Host: <?php echo DB_HOST; ?><br>
                                Database: <?php echo DB_NAME; ?>
                            </div>
                            
                            <h5>Tables Status:</h5>
                            <ul class="list-group">
                                <?php foreach ($tables_exist as $table => $exists): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?php echo htmlspecialchars($table); ?>
                                        <span class="badge bg-<?php echo $exists ? 'success' : 'danger'; ?> rounded-pill">
                                            <?php echo $exists ? 'Exists' : 'Missing'; ?>
                                        </span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            
                            <?php if (isset($tables_exist['users']) && $tables_exist['users']): ?>
                                <div class="mt-3">
                                    <strong>Users in database:</strong> <?php echo $users_count; ?>
                                    <?php if ($users_count === 0): ?>
                                        <div class="alert alert-warning mt-2">
                                            No users found in the database. This might be why you can't log in.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                        <?php else: ?>
                            <div class="alert alert-danger">
                                <strong>✗ Database connection failed</strong><br>
                                <?php echo isset($db_error) ? htmlspecialchars($db_error) : 'Unknown error'; ?>
                            </div>
                            
                            <div class="mt-3">
                                <h5>Troubleshooting:</h5>
                                <ol>
                                    <li>Check if MySQL service is running in XAMPP Control Panel</li>
                                    <li>Verify database credentials in <code>config/database.php</code></li>
                                    <li>Check if the database <code><?php echo DB_NAME; ?></code> exists</li>
                                    <li>Verify the database user has proper permissions</li>
                                </ol>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($db_connected && $tables_exist['users'] && $users_count > 0): ?>
            <div class="card">
                <div class="card-header">User Information</div>
                <div class="card-body">
                    <?php
                    try {
                        $users = $db->query("SELECT id, name, email, role, status FROM users LIMIT 5")->fetchAll();
                        if (count($users) > 0): ?>
                            <h5>First 5 Users:</h5>
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                                            <td><?php echo htmlspecialchars($user['role']); ?></td>
                                            <td><?php echo htmlspecialchars($user['status']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif;
                    } catch (Exception $e) {
                        echo "<div class='alert alert-warning'>Could not fetch users: " . htmlspecialchars($e->getMessage()) . "</div>";
                    }
                    ?>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">PHP Information</div>
            <div class="card-body">
                <h5>Required Extensions:</h5>
                <ul class="list-group">
                    <?php
                    $extensions = [
                        'pdo_mysql' => 'PDO MySQL',
                        'mbstring' => 'Multibyte String',
                        'gd' => 'GD Library',
                        'json' => 'JSON',
                        'session' => 'Session',
                        'filter' => 'Filter',
                        'hash' => 'Hash',
                        'openssl' => 'OpenSSL',
                        'curl' => 'cURL'
                    ];
                    
                    foreach ($extensions as $ext => $name):
                        $loaded = extension_loaded($ext);
                    ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?php echo htmlspecialchars($name); ?> (<code><?php echo $ext; ?></code>)
                            <span class="badge bg-<?php echo $loaded ? 'success' : 'danger'; ?> rounded-pill">
                                <?php echo $loaded ? 'Loaded' : 'Missing'; ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                
                <div class="mt-3">
                    <h5>PHP Settings:</h5>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            display_errors
                            <span class="badge bg-<?php echo ini_get('display_errors') ? 'success' : 'danger'; ?> rounded-pill">
                                <?php echo ini_get('display_errors') ? 'On' : 'Off'; ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            error_reporting
                            <span class="badge bg-info text-dark rounded-pill">
                                <?php echo ini_get('error_reporting'); ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            max_execution_time
                            <span class="badge bg-info text-dark rounded-pill">
                                <?php echo ini_get('max_execution_time'); ?>s
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            memory_limit
                            <span class="badge bg-info text-dark rounded-pill">
                                <?php echo ini_get('memory_limit'); ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            upload_max_filesize
                            <span class="badge bg-info text-dark rounded-pill">
                                <?php echo ini_get('upload_max_filesize'); ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            post_max_size
                            <span class="badge bg-info text-dark rounded-pill">
                                <?php echo ini_get('post_max_size'); ?>
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">Troubleshooting</div>
            <div class="card-body">
                <h5>Common Issues and Solutions:</h5>
                <div class="accordion" id="troubleshootingAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                Blank Page Issues
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#troubleshootingAccordion">
                            <div class="accordion-body">
                                <ol>
                                    <li>Check the PHP error log at <code>C:\xampp\php\logs\php_error_log</code></li>
                                    <li>Enable error display by adding to the top of your PHP files:
                                        <pre><code>&lt;?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?&gt;</code></pre>
                                    </li>
                                    <li>Check browser's developer console (F12) for JavaScript errors</li>
                                    <li>Verify file permissions on all PHP files (should be readable by web server)</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Database Connection Issues
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#troubleshootingAccordion">
                            <div class="accordion-body">
                                <ol>
                                    <li>Verify MySQL service is running in XAMPP Control Panel</li>
                                    <li>Check database credentials in <code>config/database.php</code></li>
                                    <li>Ensure the database exists and is accessible with the provided credentials</li>
                                    <li>Check MySQL error log at <code>C:\xampp\mysql\data\mysql_error.log</code></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Missing Tables or Data
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#troubleshootingAccordion">
                            <div class="accordion-body">
                                <ol>
                                    <li>Check if the database was properly imported</li>
                                    <li>Look for SQL files in the <code>database</code> directory</li>
                                    <li>Import the database using phpMyAdmin or command line</li>
                                    <li>Check for any SQL errors during import</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4 mb-4">
            <a href="#" onclick="window.location.reload();" class="btn btn-primary">Refresh Diagnostics</a>
            <a href="#" onclick="window.scrollTo(0, 0);" class="btn btn-outline-secondary">Back to Top</a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
