<?php
$pageTitle = 'Users Management - Admin Panel';
require_once '../config/config.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Other actions
    if (isset($_POST['action'])) {
        $userId = $_POST['user_id'] ?? 0;
        
        switch ($_POST['action']) {
            case 'block':
                $stmt = $db->prepare("UPDATE users SET status = 'blocked' WHERE id = ?");
                $stmt->execute([$userId]);
                $_SESSION['success_message'] = 'User blocked successfully';
                break;
                
            case 'activate':
                $stmt = $db->prepare("UPDATE users SET status = 'active' WHERE id = ?");
                $stmt->execute([$userId]);
                $_SESSION['success_message'] = 'User activated successfully';
                break;
                
            case 'delete':
                $stmt = $db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
                $stmt->execute([$userId]);
                $_SESSION['success_message'] = 'User deleted successfully';
                break;
                
            case 'update_role':
                $newRole = $_POST['role'] ?? 'student';
                $stmt = $db->prepare("UPDATE users SET role = ? WHERE id = ?");
                $stmt->execute([$newRole, $userId]);
                $_SESSION['success_message'] = 'User role updated successfully';
                break;
        }
        
        redirect('/admin/users.php');
    }
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Filters
$roleFilter = $_GET['role'] ?? '';
$statusFilter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where = [];
$params = [];

if ($roleFilter) {
    $where[] = "role = ?";
    $params[] = $roleFilter;
}

if ($statusFilter) {
    $where[] = "status = ?";
    $params[] = $statusFilter;
}

if ($search) {
    $where[] = "(name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$countStmt = $db->prepare("SELECT COUNT(*) FROM users $whereClause");
$countStmt->execute($params);
$totalUsers = $countStmt->fetchColumn();
$totalPages = ceil($totalUsers / $perPage);

// Get users
$stmt = $db->prepare("
    SELECT id, name, email, phone, role, user_type, status, email_verified, created_at,
           (SELECT COUNT(*) FROM enrollments WHERE user_id = users.id) as enrolled_courses,
           (SELECT COUNT(*) FROM orders WHERE user_id = users.id) as total_orders
    FROM users 
    $whereClause
    ORDER BY created_at DESC 
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$users = $stmt->fetchAll();

// Get statistics
$stats = [
    'total' => $db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'active' => $db->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn(),
    'blocked' => $db->query("SELECT COUNT(*) FROM users WHERE status = 'blocked'")->fetchColumn(),
    'students' => $db->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
    'teachers' => $db->query("SELECT COUNT(*) FROM users WHERE role = 'teacher'")->fetchColumn(),
];

include 'includes/admin-header.php';
?>

<div class="container-fluid py-3">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 page-header">
        <div>
            <h2 class="mb-1"><i class="fas fa-users me-2"></i>Users Management</h2>
            <p class="text-muted mb-0">Manage all registered users</p>
        </div>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $_SESSION['success_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $_SESSION['error_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Users</p>
                            <h4 class="mb-0"><?= number_format($stats['total']) ?></h4>
                        </div>
                        <div class="text-primary">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Active</p>
                            <h4 class="mb-0"><?= number_format($stats['active']) ?></h4>
                        </div>
                        <div class="text-success">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Blocked</p>
                            <h4 class="mb-0"><?= number_format($stats['blocked']) ?></h4>
                        </div>
                        <div class="text-danger">
                            <i class="fas fa-ban fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Students</p>
                            <h4 class="mb-0"><?= number_format($stats['students']) ?></h4>
                        </div>
                        <div class="text-info">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Teachers</p>
                            <h4 class="mb-0"><?= number_format($stats['teachers']) ?></h4>
                        </div>
                        <div class="text-warning">
                            <i class="fas fa-chalkboard-teacher fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" class="row g-2 filter-form">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search users..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                </div>
                <div class="col-6 col-sm-6 col-md-3">
                    <select name="role" class="form-select">
                        <option value="">All Roles</option>
                        <option value="student" <?= $roleFilter === 'student' ? 'selected' : '' ?>>Student</option>
                        <option value="teacher" <?= $roleFilter === 'teacher' ? 'selected' : '' ?>>Teacher</option>
                        <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>
                <div class="col-6 col-sm-6 col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="blocked" <?= $statusFilter === 'blocked' ? 'selected' : '' ?>>Blocked</option>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive rounded" style="background: #fff;">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Contact</th>
                            <th>Role</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Courses</th>
                            <th>Orders</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td class="align-middle">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-2">
                                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                    </div>
                                    <div class="text-truncate" style="max-width: 200px;">
                                        <div class="fw-medium text-truncate"><?= htmlspecialchars($user['name']) ?></div>
                                        <small class="text-muted text-truncate d-block"><?= htmlspecialchars($user['email']) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle">
                                <?= $user['phone'] ? '<a href="tel:' . htmlspecialchars($user['phone']) . '" class="text-decoration-none">' . htmlspecialchars($user['phone']) . '</a>' : '<span class="text-muted">-</span>' ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'teacher' ? 'warning' : 'info') ?>">
                                    <?= ucfirst($user['role']) ?>
                                </span>
                            </td>
                            <td><?= ucfirst($user['user_type']) ?></td>
                            <td class="align-middle">
                                <span class="badge bg-<?= $user['status'] === 'active' ? 'success' : ($user['status'] === 'pending' ? 'warning' : 'danger') ?> text-capitalize">
                                    <?= $user['status'] ?>
                                </span>
                            </td>
                            <td><?= $user['enrolled_courses'] ?></td>
                            <td><?= $user['total_orders'] ?></td>
                            <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                            <td class="text-end align-middle">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-outline-primary" title="View" onclick="viewUser(<?= $user['id'] ?>)">
                                        <i class="fas fa-eye"></i>
                                        <span class="d-none d-md-inline ms-1">View</span>
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" title="Edit" onclick="editUser(<?= $user['id'] ?>)">
                                        <i class="fas fa-edit"></i>
                                        <span class="d-none d-md-inline ms-1">Edit</span>
                                    </button>
                                    <?php if ($user['status'] === 'active'): ?>
                                        <button type="button" class="btn btn-outline-warning" title="Block" onclick="blockUser(<?= $user['id'] ?>)">
                                            <i class="fas fa-ban"></i>
                                            <span class="d-none d-md-inline ms-1">Block</span>
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-outline-success" title="Activate" onclick="activateUser(<?= $user['id'] ?>)">
                                            <i class="fas fa-check"></i>
                                            <span class="d-none d-md-inline ms-1">Activate</span>
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($user['role'] !== 'admin'): ?>
                                        <button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteUser(<?= $user['id'] ?>)">
                                            <i class="fas fa-trash"></i>
                                            <span class="d-none d-md-inline ms-1">Delete</span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?><?= $roleFilter ? '&role=' . $roleFilter : '' ?><?= $statusFilter ? '&status=' . $statusFilter : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* Base styles */
.avatar-sm {
    width: 36px;
    height: 36px;
    font-size: 14px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background-color: #f0f0f0;
}

/* Responsive table container */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    margin: 0 -15px;
    padding: 0 15px;
}

/* Responsive table */
.table {
    min-width: 900px; /* Minimum width for the table */
}

/* Card styles */
.card {
    border-radius: 0.5rem;
    overflow: hidden;
    margin-bottom: 1.5rem;
    box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.05);
}

/* Form controls */
.form-control, .form-select {
    height: calc(1.5em + 1rem + 2px);
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
}

/* Buttons */
.btn {
    padding: 0.4rem 0.8rem;
    font-size: 0.8125rem;
    line-height: 1.5;
    white-space: nowrap;
}

.btn i {
    margin-right: 0.25rem;
}

/* Stats cards */
.stats-card {
    padding: 1rem;
    border-radius: 0.5rem;
    margin-bottom: 1rem;
    background: #fff;
    box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.05);
}

.stats-card .stat-value {
    font-size: 1.5rem;
    font-weight: 600;
    line-height: 1.2;
}

.stats-card .stat-label {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    opacity: 0.8;
}

/* Responsive adjustments */
@media (max-width: 991.98px) {
    .container-fluid {
        padding-left: 1rem;
        padding-right: 1rem;
    }
    
    .page-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .page-header .btn {
        margin-top: 1rem;
        width: 100%;
    }
    
    .stats-card {
        margin-bottom: 0.75rem;
    }
}

@media (max-width: 767.98px) {
    .filter-form .col-md-4, 
    .filter-form .col-md-3, 
    .filter-form .col-md-2 {
        margin-bottom: 0.75rem;
    }
    
    .table td, .table th {
        padding: 0.5rem;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
}

@media (max-width: 575.98px) {
    .modal-dialog {
        margin: 0.5rem;
    }
    
    .modal-content {
        border-radius: 0.5rem;
    }
    
    .modal-header, .modal-body, .modal-footer {
        padding: 1rem;
    }
    
    .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .btn-group .btn {
        width: auto;
        margin-bottom: 0;
    }
}

/* Dark mode adjustments */
[data-bs-theme="dark"] .stats-card,
[data-bs-theme="dark"] .card {
    background-color: #2b3035;
    border-color: #373b3e;
}

[data-bs-theme="dark"] .avatar-sm {
    background-color: #373b3e;
    color: #fff;
}
</style>

<script>
// Initialize when document is ready
// Global functions
function showAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.role = 'alert';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    const content = document.querySelector('.container-fluid') || document.body;
    content.insertBefore(alertDiv, content.firstChild);
    
    setTimeout(() => {
        const bsAlert = new bootstrap.Alert(alertDiv);
        bsAlert.close();
    }, 5000);
}

// Initialize when document is ready
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    const togglePasswordBtn = document.getElementById('togglePassword');
    if (togglePasswordBtn) {
        togglePasswordBtn.addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            if (passwordInput && icon) {
                const type = passwordInput.type === 'password' ? 'text' : 'password';
                passwordInput.type = type;
                icon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
            }
        });
    }

    // Handle add user form submission
    const addUserForm = document.getElementById('addUserForm');
    const addUserModal = document.getElementById('addUserModal');
    
    if (addUserForm && addUserModal) {
        const bsModal = new bootstrap.Modal(addUserModal);
        
        addUserForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn?.innerHTML;
            
            try {
                // Basic validation
                const formData = new FormData(this);
                const name = formData.get('name')?.trim();
                const email = formData.get('email')?.trim();
                const password = formData.get('password');
                
                if (!name || !email || !password) {
                    throw new Error('Please fill in all required fields');
                }
                
                if (password.length < 6) {
                    throw new Error('Password must be at least 6 characters long');
                }
                
                // Show loading state
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
                }
                
                // Submit form
                const response = await fetch(window.location.href, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (!response.ok) {
                    throw new Error(data.message || `Error: ${response.status}`);
                }
                
                showAlert('User added successfully!', 'success');
                bsModal.hide();
                this.reset();
                
                // Reload the page after a short delay
                setTimeout(() => window.location.reload(), 1000);
                
            } catch (error) {
                console.error('Form submission error:', error);
                showAlert(error.message || 'An error occurred. Please try again.', 'danger');
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            }
        });
        
        // Reset form when modal is closed
        addUserModal.addEventListener('hidden.bs.modal', () => {
            addUserForm.reset();
        });
    }

    // Handle user actions
    window.viewUser = function(userId) {
        window.location.href = `user-details.php?id=${userId}`;
    };

    window.editUser = function(userId) {
        window.location.href = `edit-user.php?id=${userId}`;
    };

    window.blockUser = function(userId) {
        performAction('block', userId, 'Are you sure you want to block this user?');
    };

    window.activateUser = function(userId) {
        performAction('activate', userId, 'Are you sure you want to activate this user?');
    };

    window.deleteUser = function(userId) {
        performAction('delete', userId, 'Are you sure you want to delete this user? This action cannot be undone.');
    };

    window.updateUserRole = function(userId) {
        performAction('update_role', userId, 'Change user role?');
    };

    async function performAction(action, userId, confirmMessage) {
        if (!confirm(confirmMessage)) return;

        try {
            const formData = new FormData();
            formData.append('action', action);
            formData.append('user_id', userId);
            
            if (action === 'update_role') {
                const newRole = prompt('Enter new role (student/teacher/admin):');
                if (!newRole) return;
                formData.append('role', newRole);
            }

            const response = await fetch(window.location.href, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();
            
            if (response.ok) {
                showAlert(result.message || 'Action completed successfully', 'success');
                window.location.reload();
            } else {
                throw new Error(result.message || 'Failed to perform action');
            }
        } catch (error) {
            console.error('Action failed:', error);
            showAlert(error.message || 'An error occurred. Please try again.', 'danger');
        }
    }
});
</script>

<?php include 'includes/admin-footer.php'; ?>
