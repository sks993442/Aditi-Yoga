<?php
require_once '../config/config.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Get statistics
$stats = [];

// Total users
$stmt = $db->query("SELECT COUNT(*) FROM users WHERE role = 'student'");
$stats['total_users'] = $stmt->fetchColumn();

// Total courses
$stmt = $db->query("SELECT COUNT(*) FROM courses WHERE status = 'active'");
$stats['total_courses'] = $stmt->fetchColumn();

// Total orders
$stmt = $db->query("SELECT COUNT(*) FROM orders");
$stats['total_orders'] = $stmt->fetchColumn();

// Total revenue
$stmt = $db->query("SELECT SUM(final_amount) FROM orders WHERE payment_status = 'completed'");
$stats['total_revenue'] = $stmt->fetchColumn() ?? 0;

// Recent orders
$stmt = $db->query("
    SELECT o.*, u.name as user_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 10
");
$recentOrders = $stmt->fetchAll();

// Recent users
$stmt = $db->query("
    SELECT * FROM users 
    WHERE role = 'student' 
    ORDER BY created_at DESC 
    LIMIT 10
");
$recentUsers = $stmt->fetchAll();

$pageTitle = 'Admin Dashboard - ' . SITE_NAME;
include 'includes/admin-header.php';
?>

<div class="container-fluid py-3 py-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 h1-md fw-bold mb-1">Admin Dashboard</h1>
            <p class="text-muted d-none d-md-block mb-0">Manage your yoga learning platform</p>
        </div>
        <div class="d-none d-md-block">
            <button class="btn btn-outline-primary" id="toggleSidebar">
                <i class="fas fa-bars me-2"></i>Menu
            </button>
        </div>
    </div>
    
    
    <div class="row">
        <!-- Recent Orders -->
        <div class="col-12 col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 mb-md-4">
                        <h5 class="h6 fw-bold mb-2 mb-md-0">Recent Orders</h5>
                        <a href="orders.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    
                    <div class="table-responsive">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0">Order ID</th>
                                        <th class="border-0 d-none d-md-table-cell">Customer</th>
                                        <th class="border-0">Amount</th>
                                        <th class="border-0 d-none d-sm-table-cell">Status</th>
                                        <th class="border-0 d-none d-lg-table-cell">Date</th>
                                        <th class="border-0">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td><strong><?= $order['order_number'] ?></strong></td>
                                        <td><?= htmlspecialchars($order['user_name']) ?></td>
                                        <td><?= formatPrice($order['final_amount']) ?></td>
                                        <td>
                                            <?php
                                            $statusClass = match($order['payment_status']) {
                                                'completed' => 'success',
                                                'pending' => 'warning',
                                                'failed' => 'danger',
                                                default => 'secondary'
                                            };
                                            ?>
                                            <span class="badge bg-<?= $statusClass ?>">
                                                <?= ucfirst($order['payment_status']) ?>
                                            </span>
                                        </td>
                                        <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                        <td>
                                            <a href="order-details.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Users -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 mb-md-4">
                        <h5 class="h6 fw-bold mb-2 mb-md-0">Recent Users</h5>
                        <a href="users.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    
                    <?php foreach ($recentUsers as $user): ?>
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <img src="<?= UPLOAD_URL ?>/profiles/<?= $user['profile_pic'] ?? 'default-avatar.png' ?>" 
                             alt="<?= htmlspecialchars($user['name']) ?>" 
                             class="rounded-circle me-3" width="40" height="40"
                             onerror="this.src='<?= ASSETS_URL ?>/images/default-avatar.png'">
                        <div class="flex-grow-1">
                            <h6 class="mb-0"><?= htmlspecialchars($user['name']) ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($user['email']) ?></small>
                        </div>
                        <span class="badge bg-<?= $user['status'] === 'active' ? 'success' : 'danger' ?>">
                            <?= ucfirst($user['status']) ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
