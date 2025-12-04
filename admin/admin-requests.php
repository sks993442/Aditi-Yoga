<?php
$pageTitle = 'Admin Requests - Admin Panel';
require_once '../config/config.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle approval/rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && isset($_POST['request_id'])) {
    $requestId = (int)$_POST['request_id'];
    $action = $_POST['action'];
    $currentAdminId = $_SESSION['user_id'] ?? 0;
    
    try {
        $db->beginTransaction();
        
        // Get the request
        $stmt = $db->prepare("SELECT * FROM admin_requests WHERE id = ? AND status = 'pending'");
        $stmt->execute([$requestId]);
        $request = $stmt->fetch();
        
        if ($request) {
            if ($action === 'approve') {
                // Create the admin user
                $stmt = $db->prepare("
                    INSERT INTO users (name, email, phone, password, role, status, email_verified, created_at)
                    VALUES (?, ?, ?, ?, 'admin', 'active', 1, NOW())
                ");
                $stmt->execute([
                    $request['name'],
                    $request['email'],
                    $request['phone'],
                    $request['password']
                ]);
                
                $message = 'Admin request approved and user created successfully';
            } else {
                $message = 'Admin request rejected';
            }
            
            // Update the request status
            $stmt = $db->prepare("
                UPDATE admin_requests 
                SET status = ?, 
                    reviewed_by = ?, 
                    reviewed_at = NOW(),
                    notes = ?
                WHERE id = ?
            ");
            $notes = $_POST['notes'] ?? '';
            $status = ($action === 'approve') ? 'approved' : 'rejected';
            $stmt->execute([$status, $currentAdminId, $notes, $requestId]);
            
            $db->commit();
            $_SESSION['success_message'] = $message;
        } else {
            throw new Exception('Invalid or already processed request');
        }
    } catch (Exception $e) {
        $db->rollBack();
        $_SESSION['error_message'] = 'Error processing request: ' . $e->getMessage();
    }
    
    redirect('/admin/admin-requests.php');
}

// Get all admin requests
$stmt = $db->query("
    SELECT ar.*, u.name as reviewed_by_name 
    FROM admin_requests ar 
    LEFT JOIN users u ON ar.reviewed_by = u.id 
    ORDER BY ar.requested_at DESC
");
$requests = $stmt->fetchAll();

include 'includes/admin-header.php';
?>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-user-shield me-2"></i>Admin Requests</h2>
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

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if (empty($requests)): ?>
                <div class="text-center p-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="h5">No admin requests found</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Requested At</th>
                                <th>Status</th>
                                <th>Reviewed By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($requests as $request): ?>
                                <tr>
                                    <td><?= htmlspecialchars($request['name']) ?></td>
                                    <td><?= htmlspecialchars($request['email']) ?></td>
                                    <td><?= $request['phone'] ? htmlspecialchars($request['phone']) : '-' ?></td>
                                    <td><?= date('M d, Y h:i A', strtotime($request['requested_at'])) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $request['status'] === 'approved' ? 'success' : ($request['status'] === 'rejected' ? 'danger' : 'warning') ?>">
                                            <?= ucfirst($request['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= $request['reviewed_by_name'] ? htmlspecialchars($request['reviewed_by_name']) : '-' ?>
                                    </td>
                                    <td>
                                        <?php if ($request['status'] === 'pending'): ?>
                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveModal<?= $request['id'] ?>">
                                                <i class="fas fa-check"></i> Review
                                            </button>
                                            
                                            <!-- Approve/Reject Modal -->
                                            <div class="modal fade" id="approveModal<?= $request['id'] ?>" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form method="POST">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Review Admin Request</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Name: <strong><?= htmlspecialchars($request['name']) ?></strong></p>
                                                                <p>Email: <strong><?= htmlspecialchars($request['email']) ?></strong></p>
                                                                <p>Phone: <strong><?= $request['phone'] ? htmlspecialchars($request['phone']) : 'Not provided' ?></strong></p>
                                                                <p>Requested on: <?= date('M d, Y h:i A', strtotime($request['requested_at'])) ?></p>
                                                                
                                                                <div class="mb-3">
                                                                    <label for="notes<?= $request['id'] ?>" class="form-label">Notes (Optional)</label>
                                                                    <textarea class="form-control" id="notes<?= $request['id'] ?>" name="notes" rows="3"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <input type="hidden" name="request_id" value="<?= $request['id'] ?>">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" name="action" value="reject" class="btn btn-danger">Reject</button>
                                                                <button type="submit" name="action" value="approve" class="btn btn-success">Approve</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">Processed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
