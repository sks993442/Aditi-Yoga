<?php
$pageTitle = 'Teacher Approvals - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle approval/rejection actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $teacherId = (int)$_POST['teacher_id'];
    $adminId = $_SESSION['user_id'];

    if ($_POST['action'] === 'approve') {
        // Approve teacher
        $stmt = $db->prepare("
            UPDATE teacher_profiles
            SET status = 'approved', approved_at = NOW(), approved_by = ?
            WHERE user_id = ?
        ");
        $stmt->execute([$adminId, $teacherId]);

        // Activate user account
        $stmt = $db->prepare("UPDATE users SET status = 'active' WHERE id = ?");
        $stmt->execute([$teacherId]);

        $_SESSION['success_message'] = 'Teacher account approved successfully';

    } elseif ($_POST['action'] === 'reject') {
        // Reject teacher
        $stmt = $db->prepare("
            UPDATE teacher_profiles
            SET status = 'rejected', approved_at = NOW(), approved_by = ?
            WHERE user_id = ?
        ");
        $stmt->execute([$adminId, $teacherId]);

        $_SESSION['success_message'] = 'Teacher application rejected';
    }

    redirect('/admin/teacher-approvals.php');
}

// Get pending teacher applications
$stmt = $db->prepare("
    SELECT
        u.id, u.name, u.email, u.phone, u.created_at,
        tp.specialization, tp.experience, tp.bio, tp.status, tp.created_at as applied_at
    FROM users u
    JOIN teacher_profiles tp ON u.id = tp.user_id
    WHERE u.role = 'teacher' AND u.status = 'pending' AND tp.status = 'pending'
    ORDER BY tp.created_at DESC
");
$stmt->execute();
$pendingTeachers = $stmt->fetchAll();

// Get approved teachers
$stmt = $db->prepare("
    SELECT
        u.id, u.name, u.email, u.phone, u.created_at,
        tp.specialization, tp.experience, tp.bio, tp.status, tp.approved_at
    FROM users u
    JOIN teacher_profiles tp ON u.id = tp.user_id
    WHERE u.role = 'teacher' AND u.status = 'active' AND tp.status = 'approved'
    ORDER BY tp.approved_at DESC
");
$stmt->execute();
$approvedTeachers = $stmt->fetchAll();

include 'includes/admin-header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5 fw-bold">Teacher Approvals</h1>
        <p class="text-muted">Review and approve teacher applications</p>
    </div>
</div>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $_SESSION['success_message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<!-- Statistics -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Pending Approvals</p>
                        <h4 class="mb-0 text-warning"><?= count($pendingTeachers) ?></h4>
                    </div>
                    <div class="text-warning"><i class="fas fa-clock fa-2x"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Approved Teachers</p>
                        <h4 class="mb-0 text-success"><?= count($approvedTeachers) ?></h4>
                    </div>
                    <div class="text-success"><i class="fas fa-check-circle fa-2x"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Total Teachers</p>
                        <h4 class="mb-0 text-primary"><?= count($pendingTeachers) + count($approvedTeachers) ?></h4>
                    </div>
                    <div class="text-primary"><i class="fas fa-chalkboard-teacher fa-2x"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pending Approvals -->
<?php if (!empty($pendingTeachers)): ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0">
            <i class="fas fa-clock me-2"></i>Pending Teacher Approvals
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <?php foreach ($pendingTeachers as $teacher): ?>
            <div class="col-lg-6 mb-4">
                <div class="card border">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1"><?= htmlspecialchars($teacher['name']) ?></h6>
                                <small class="text-muted">
                                    <i class="fas fa-envelope me-1"></i><?= htmlspecialchars($teacher['email']) ?>
                                </small>
                            </div>
                            <span class="badge bg-warning">Pending</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-4"><strong>Phone:</strong></div>
                            <div class="col-8"><?= htmlspecialchars($teacher['phone'] ?: 'Not provided') ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4"><strong>Specialization:</strong></div>
                            <div class="col-8"><?= htmlspecialchars($teacher['specialization'] ?: 'Not specified') ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-4"><strong>Applied:</strong></div>
                            <div class="col-8"><?= date('M d, Y H:i', strtotime($teacher['applied_at'])) ?></div>
                        </div>

                        <?php if ($teacher['experience']): ?>
                        <div class="mb-3">
                            <strong>Experience:</strong>
                            <p class="mb-2 small text-muted"><?= htmlspecialchars(substr($teacher['experience'], 0, 150)) ?>...</p>
                        </div>
                        <?php endif; ?>

                        <?php if ($teacher['bio']): ?>
                        <div class="mb-3">
                            <strong>About:</strong>
                            <p class="mb-2 small text-muted"><?= htmlspecialchars(substr($teacher['bio'], 0, 150)) ?>...</p>
                        </div>
                        <?php endif; ?>

                        <div class="d-flex gap-2">
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="approve">
                                <input type="hidden" name="teacher_id" value="<?= $teacher['id'] ?>">
                                <button type="submit" class="btn btn-success btn-sm"
                                        onclick="return confirm('Approve this teacher application?')">
                                    <i class="fas fa-check me-1"></i>Approve
                                </button>
                            </form>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="reject">
                                <input type="hidden" name="teacher_id" value="<?= $teacher['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Reject this teacher application?')">
                                    <i class="fas fa-times me-1"></i>Reject
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Approved Teachers -->
<?php if (!empty($approvedTeachers)): ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">
            <i class="fas fa-check-circle me-2"></i>Approved Teachers
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Specialization</th>
                        <th>Approved Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($approvedTeachers as $teacher): ?>
                    <tr>
                        <td>
                            <div>
                                <strong><?= htmlspecialchars($teacher['name']) ?></strong>
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-phone me-1"></i><?= htmlspecialchars($teacher['phone'] ?: 'N/A') ?>
                                </small>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($teacher['email']) ?></td>
                        <td><?= htmlspecialchars($teacher['specialization'] ?: 'General') ?></td>
                        <td><?= $teacher['approved_at'] ? date('M d, Y', strtotime($teacher['approved_at'])) : 'N/A' ?></td>
                        <td><span class="badge bg-success">Approved</span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (empty($pendingTeachers) && empty($approvedTeachers)): ?>
<div class="text-center py-5">
    <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
    <h5 class="text-muted">No teacher applications found</h5>
    <p class="text-muted">Teacher registration applications will appear here for review.</p>
</div>
<?php endif; ?>

<?php include 'includes/admin-footer.php'; ?>
