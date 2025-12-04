<?php
$pageTitle = 'Teacher Login - Aditi Yoga';
require_once '../config/config.php';

// If already logged in as teacher, redirect to dashboard
if (isLoggedIn() && isTeacher()) {
    redirect('/teacher/index.php');
}

// If already logged in as admin, redirect to admin
if (isLoggedIn() && isAdmin()) {
    redirect('/admin/index.php');
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $db = Database::getInstance()->getConnection();

        // Check if user exists and is a teacher with approved status
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND role = 'teacher' AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Check if teacher profile exists and is approved
            $stmt = $db->prepare("SELECT status FROM teacher_profiles WHERE user_id = ?");
            $stmt->execute([$user['id']]);
            $profile = $stmt->fetch();

            if (!$profile) {
                $error = 'Your teacher profile is not complete. Please contact admin.';
            } elseif ($profile['status'] !== 'approved') {
                $error = 'Your teacher account is pending approval. Please wait for admin approval.';
            } else {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                redirect('/teacher/index.php');
            }
        } else {
            $error = 'Invalid email or password, or account not approved';
        }
    }
}

include '../includes/header.php';
?>

<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Teacher Login
                    </h3>
                </div>
                <div class="card-body p-4">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-1"></i>Email Address
                            </label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-1"></i>Password *
                            </label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <div class="text-end mt-1">
                                <a href="forgot-password.php" class="text-decoration-none small">Forgot Password?</a>
                            </div>
                        </div>

                        <button type="submit" name="login" class="btn btn-primary w-100 py-2">
                            <i class="fas fa-sign-in-alt me-2"></i>Login as Teacher
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <p class="mb-2">Don't have a teacher account?</p>
                        <a href="register.php" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-user-plus me-1"></i>Register as Teacher
                        </a>
                        <a href="../login.php" class="btn btn-outline-secondary btn-sm ms-2">
                            <i class="fas fa-user me-1"></i>Student Login
                        </a>
                        <a href="../admin/login.php" class="btn btn-outline-secondary btn-sm ms-2">
                            <i class="fas fa-cog me-1"></i>Admin Login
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
