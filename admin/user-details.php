<?php
$pageTitle = 'User Details - Admin Panel';
require_once '../config/config.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();
$userId = $_GET['id'] ?? 0;

// Get user details
$stmt = $db->prepare("
    SELECT u.*, 
           (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as total_orders,
           (SELECT COUNT(*) FROM enrollments WHERE user_id = u.id) as total_courses,
           (SELECT COUNT(*) FROM exam_attempts WHERE user_id = u.id) as total_exams
    FROM users u 
    WHERE u.id = ?
");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION['error_message'] = 'User not found';
    redirect('/admin/users.php');
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_user'])) {
        $name = $_POST['name'] ?? $user['name'];
        $email = $_POST['email'] ?? $user['email'];
        $phone = $_POST['phone'] ?? $user['phone'];
        $status = $_POST['status'] ?? $user['status'];
        $role = $_POST['role'] ?? $user['role'];
        
        $stmt = $db->prepare("
            UPDATE users 
            SET name = ?, email = ?, phone = ?, status = ?, role = ?, updated_at = NOW()
            WHERE id = ?
        ");
        
        if ($stmt->execute([$name, $email, $phone, $status, $role, $userId])) {
            $_SESSION['success_message'] = 'User updated successfully';
            $user = array_merge($user, [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'status' => $status,
                'role' => $role
            ]);
        } else {
            $_SESSION['error_message'] = 'Failed to update user';
        }
        redirect("/admin/user-details.php?id=$userId");
    }
}

include 'includes/admin-header.php';
?>

<div class="container-fluid py-3">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-user me-2"></i>User Details</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="users.php">Users</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($user['name']) ?></li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="users.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Users
            </a>
        </div>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $_SESSION['error_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <div class="row">
        <!-- User Information -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">User Information</h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="avatar-xxl mx-auto mb-3">
                            <div class="avatar-title rounded-circle bg-light">
                                <i class="fas fa-user fa-3x text-primary"></i>
                            </div>
                        </div>
                        <h4 class="mb-1"><?= htmlspecialchars($user['name']) ?></h4>
                        <p class="text-muted mb-2"><?= ucfirst($user['role']) ?></p>
                        <span class="badge bg-<?= $user['status'] === 'active' ? 'success' : 'danger' ?>">
                            <?= ucfirst($user['status']) ?>
                        </span>
                    </div>
                    <hr>
                    <div class="text-start">
                        <p class="mb-2"><i class="fas fa-envelope me-2 text-muted"></i> <?= htmlspecialchars($user['email']) ?></p>
                        <?php if (!empty($user['phone'])): ?>
                            <p class="mb-2"><i class="fas fa-phone me-2 text-muted"></i> <?= htmlspecialchars($user['phone']) ?></p>
                        <?php endif; ?>
                        <p class="mb-0"><i class="fas fa-calendar-alt me-2 text-muted"></i> Joined <?= date('M d, Y', strtotime($user['created_at'])) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Stats -->
        <div class="col-md-8">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card border-0 bg-primary text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50 mb-1">Enrolled Courses</h6>
                                    <h3 class="mb-0"><?= $user['total_courses'] ?? 0 ?></h3>
                                </div>
                                <i class="fas fa-book fa-2x opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card border-0 bg-success text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50 mb-1">Total Orders</h6>
                                    <h3 class="mb-0"><?= $user['total_orders'] ?? 0 ?></h3>
                                </div>
                                <i class="fas fa-shopping-cart fa-2x opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card border-0 bg-info text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50 mb-1">Exams Taken</h6>
                                    <h3 class="mb-0"><?= $user['total_exams'] ?? 0 ?></h3>
                                </div>
                                <i class="fas fa-file-alt fa-2x opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card border-0 bg-warning text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50 mb-1">Account Status</h6>
                                    <h3 class="mb-0"><?= ucfirst($user['status']) ?></h3>
                                </div>
                                <i class="fas fa-user-shield fa-2x opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit User Form -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Edit User</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Role</label>
                                <select class="form-select" name="role" <?= $user['role'] === 'admin' ? 'disabled' : '' ?>>
                                    <option value="student" <?= $user['role'] === 'student' ? 'selected' : '' ?>>Student</option>
                                    <option value="teacher" <?= $user['role'] === 'teacher' ? 'selected' : '' ?>>Teacher</option>
                                    <?php if ($user['role'] === 'admin'): ?>
                                        <option value="admin" selected>Admin</option>
                                    <?php endif; ?>
                                </select>
                                <?php if ($user['role'] === 'admin'): ?>
                                    <small class="text-muted">Admin role cannot be changed from here</small>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                    <option value="suspended" <?= $user['status'] === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" name="update_user" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Save Changes
                            </button>
                            <?php if ($user['role'] !== 'admin'): ?>
                                <a href="#" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                    <i class="fas fa-trash-alt me-1"></i> Delete User
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
