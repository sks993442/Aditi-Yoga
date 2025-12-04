<?php
require_once 'config/config.php';
require_once 'includes/auth.php';

$error = '';
$success = '';
$resetLinkDisplay = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');

    if (empty($email)) {
        $error = 'Please enter your email address';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address';
    } else {
        $auth = new Auth();
        $result = $auth->forgotPassword($email);

        if ($result['success']) {
            $success = $result['message'];

            // In development mode, show the reset link directly
            if (strpos(SITE_URL, 'localhost') !== false) {
                $db = Database::getInstance()->getConnection();
                $stmt = $db->prepare("SELECT reset_token FROM users WHERE email = ? ORDER BY reset_token_expiry DESC LIMIT 1");
                $stmt->execute([$email]);
                $token = $stmt->fetch()['reset_token'];
                if ($token) {
                    $resetLinkDisplay = SITE_URL . "/reset-password.php?token=" . $token;
                }
            }
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = 'Forgot Password - ' . SITE_NAME;
include 'includes/header.php';
?>

<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-key fa-3x text-primary mb-3"></i>
                            <h2 class="fw-bold mb-2">Forgot Password?</h2>
                            <p class="text-muted">Enter your email to reset your password</p>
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
                            <div class="mb-4">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           placeholder="your@email.com" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-3 mb-3">
                                <i class="fas fa-paper-plane me-2"></i>Send Reset Link
                            </button>
                        </form>
                        
                        <div class="text-center">
                            <a href="login.php" class="text-decoration-none">
                                <i class="fas fa-arrow-left me-2"></i>Back to Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
