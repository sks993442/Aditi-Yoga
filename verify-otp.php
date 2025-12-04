<?php
require_once 'config/config.php';
require_once 'includes/auth.php';

// Database connection function
function getDbConnection() {
    static $pdo;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    return $pdo;
}

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('/dashboard.php');
}

$error = '';
$email = $_GET['email'] ?? '';
$otp_from_url = $_GET['otp'] ?? '';

// For testing: If we have an email but no OTP in URL, try to get it from the database
if ($email && empty($otp_from_url)) {
    try {
        $db = getDbConnection();
        $stmt = $db->prepare("SELECT otp FROM users WHERE email = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && !empty($user['otp'])) {
            $otp_from_url = $user['otp'];
            // Also update the URL to show the OTP for testing
            echo "<script>history.replaceState({}, '', '?email=" . urlencode($email) . "&otp=" . $otp_from_url . "');</script>";
        }
    } catch (Exception $e) {
        error_log("Error fetching OTP: " . $e->getMessage());
    }
}

if (empty($email)) {
    redirect('register.php');
}

// Handle OTP verification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    if (empty($otp)) {
        $error = 'Please enter the OTP';
    } else {
        $db = getDbConnection();
        
        // Get the user with the matching email and OTP
        $stmt = $db->prepare("SELECT id, otp, otp_expires_at FROM users WHERE email = ? AND otp = ?");
        $stmt->execute([$email, $otp]);
        $user = $stmt->fetch();
        
        if ($user) {
            if (strtotime($user['otp_expires_at']) > time()) {
                // Mark user as verified
                $update = $db->prepare("UPDATE users SET is_verified = 1, otp = NULL, otp_expires_at = NULL WHERE id = ?");
                if ($update->execute([$user['id']])) {
                    // Clear the registration data from session
                    unset($_SESSION['registration_data']);
                    
                    // Set success message
                    $_SESSION['success'] = 'Account verified successfully! You can now login.';
                    
                    // Log the user in automatically
                    $userStmt = $db->prepare("SELECT * FROM users WHERE id = ?");
                    $userStmt->execute([$user['id']]);
                    $userData = $userStmt->fetch();
                    
                    if ($userData) {
                        $_SESSION['user_id'] = $userData['id'];
                        $_SESSION['user_name'] = $userData['name'];
                        $_SESSION['user_email'] = $userData['email'];
                        $_SESSION['user_role'] = $userData['role'];
                        
                        // Redirect to dashboard with correct path
                        redirect('dashboard.php');
                    } else {
                        redirect('login.php');
                    }
                } else {
                    $error = 'Failed to verify account. Please try again.';
                }
            } else {
                $error = 'OTP has expired. Please request a new one.';
            }
        } else {
            $error = 'Invalid OTP. Please check and try again.';
        }
    }
}

// Handle resend OTP
if (isset($_POST['resend_otp'])) {
    $email = trim($_POST['email'] ?? '');
    $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $otpExpires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    
    $db = getDbConnection();
    
    // Update the OTP in the database
    $update = $db->prepare("UPDATE users SET otp = ?, otp_expires_at = ? WHERE email = ?");
    
    if ($update->execute([$otp, $otpExpires, $email])) {
        // Update session data
        if (isset($_SESSION['registration_data'])) {
            $_SESSION['registration_data']['otp'] = $otp;
            $_SESSION['registration_data']['otp_expires'] = $otpExpires;
        }
        
        // Send the new OTP (in production, this would send an email)
        if (sendOTP($email, $otp)) {
            $success = 'New OTP has been generated. Check your email or the registration page for the code.';
            // Redirect with the new OTP in the URL for testing
            header('Location: verify-otp.php?email=' . urlencode($email) . '&otp=' . $otp);
            exit;
        } else {
            $error = 'Failed to send OTP. Please try again.';
        }
    } else {
        $error = 'Failed to generate new OTP. Please try again.';
    }
}

$pageTitle = 'Verify OTP - ' . SITE_NAME;
include 'includes/header.php';
?>

<style>
/* Custom styles for OTP verification */
.letter-spacing {
    letter-spacing: 0.5rem;
}

/* Auto-submit when 6 digits are entered */
#otp:not(:placeholder-shown) {
    background-color: #f8f9fa;
}

/* Responsive adjustments */
@media (max-width: 576px) {
    .auth-section {
        padding: 1rem 0;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>

<script>
// Auto-submit form when 6 digits are entered
document.addEventListener('DOMContentLoaded', function() {
    const otpInput = document.getElementById('otp');
    if (otpInput) {
        otpInput.addEventListener('input', function() {
            // Remove any non-digit characters
            this.value = this.value.replace(/\D/g, '');
            
            // Auto-submit when 6 digits are entered
            if (this.value.length === 6) {
                this.form.submit();
            }
        });
        
        // Focus the OTP input on page load
        otpInput.focus();
    }
});
</script>

<?php
?>

<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-envelope-circle-check fa-3x text-primary mb-3"></i>
                            <h2 class="fw-bold mb-2">Verify Your Email</h2>
                            <p class="text-muted">We've sent a 6-digit OTP to <?= htmlspecialchars($email) ?></p>
                            
                            <?php if (!empty($otp_from_url)): ?>
                                <div class="alert alert-info">
                                    <strong>Testing Mode:</strong> Your OTP is <strong><?= htmlspecialchars($otp_from_url) ?></strong>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <strong>Note:</strong> In testing mode, please check the URL for your OTP or try refreshing the page.
                                </div>
                            <?php endif; ?>
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php endif; ?>
                            <?php if (isset($success)): ?>
                                <div class="alert alert-success"><?= $success ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <form method="POST" action="" class="needs-validation" novalidate>
                            <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
                            
                            <div class="mb-4">
                                <label for="otp" class="form-label fw-bold">Verification Code</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                                    <input type="text" 
                                           class="form-control text-center fw-bold fs-4 letter-spacing" 
                                           id="otp" 
                                           name="otp" 
                                           value="<?= htmlspecialchars($otp_from_url) ?>" 
                                           placeholder="Enter 6-digit code" 
                                           required
                                           maxlength="6"
                                           pattern="\d{6}"
                                           inputmode="numeric">
                                </div>
                                <div class="form-text text-center mt-2">
                                    Enter the 6-digit code sent to <?= htmlspecialchars($email) ?>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg py-3">
                                    <i class="fas fa-check-circle me-2"></i> Verify Account
                                </button>
                                <button type="submit" name="resend_otp" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo-alt me-2"></i> Resend OTP 
                                    <span class="small">(Valid for 10 minutes)</span>
                                </button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="mb-0">
                                Didn't receive the code? 
                                <a href="#" onclick="document.forms[0].submit(); return false;" class="text-decoration-none fw-bold">
                                    Resend OTP
                                </a>
                            </p>
                            <p class="mt-2 mb-0">
                                <a href="register.php" class="text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Registration
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Form validation
(function () {
    'use strict'
    
    var forms = document.querySelectorAll('.needs-validation')
    
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            
            form.classList.add('was-validated')
        }, false)
    })
})()

// Auto-tab between OTP digits
const otpInput = document.getElementById('otp');
otpInput?.addEventListener('input', function(e) {
    const value = e.target.value.replace(/\D/g, '');
    e.target.value = value;
    
    if (value.length === 6) {
        e.target.form.submit();
    }
});
</script>

<?php include 'includes/footer.php'; ?>
