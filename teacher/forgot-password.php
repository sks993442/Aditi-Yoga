<?php
$pageTitle = 'Forgot Password - Teacher Panel';
require_once '../config/config.php';

$error = '';
$success = '';
$resetLinkDisplay = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_reset'])) {
    $email = sanitize($_POST['email']);

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        $db = Database::getInstance()->getConnection();

        // Check if email exists and is a teacher
        $stmt = $db->prepare("SELECT id, name FROM users WHERE email = ? AND role = 'teacher' AND status IN ('active', 'pending')");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // Generate reset token
            $resetToken = bin2hex(random_bytes(32));
            $resetTokenExpiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Update user with reset token
            $stmt = $db->prepare("
                UPDATE users
                SET reset_token = ?, reset_token_expiry = ?
                WHERE id = ?
            ");
            $stmt->execute([$resetToken, $resetTokenExpiry, $user['id']]);

            $success = "Password reset link generated successfully!";

            // In development mode, show the reset link directly
            if (strpos(SITE_URL, 'localhost') !== false) {
                $resetLinkDisplay = SITE_URL . "/reset-password.php?token=" . $resetToken;
            } else {
                // For production, send email
                // sendEmail($email, 'Password Reset', "Reset link: $resetLinkDisplay");
            }
        } else {
            // Don't reveal if email exists or not for security
            $success = "If a teacher account with this email exists, password reset instructions have been sent.";
        }
    }
}

include '../includes/header.php';
?>

<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0">
                        <i class="fas fa-key me-2"></i>Forgot Password
                    </h3>
                    <p class="mb-0 mt-2">Teacher Account Recovery</p>
                </div>
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-key fa-3x text-primary mb-3"></i>
                        <h4 class="fw-bold mb-2">Forgot Password?</h4>
                        <p class="text-muted">Enter your email address and we'll send you a link to reset your password.</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?= $success ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php if ($resetLinkDisplay): ?>
                            <div class="alert alert-info">
                                <strong>Development Mode:</strong><br>
                                <small>Click this link to reset your password:</small><br>
                                <a href="<?= $resetLinkDisplay ?>" target="_blank" class="text-break">
                                    <?= $resetLinkDisplay ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email"
                                       placeholder="your@email.com" required
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="form-text">We'll send a password reset link to this email.</div>
                        </div>

                        <button type="submit" name="request_reset" class="btn btn-primary w-100 py-3 mb-3">
                            <i class="fas fa-paper-plane me-2"></i>Send Reset Link
                        </button>
                    </form>

                    <div class="text-center">
                        <p class="mb-2">Remember your password?</p>
                        <a href="login.php" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-sign-in-alt me-1"></i>Teacher Login
                        </a>
                        <a href="../login.php" class="btn btn-outline-secondary btn-sm ms-2">
                            <i class="fas fa-user me-1"></i>Student Login
                        </a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="text-muted">
                    <small>© 2024 Aditi Yoga. All rights reserved.</small>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
