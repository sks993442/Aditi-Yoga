<?php
require_once 'config/config.php';
require_once 'includes/auth.php';

// Database connection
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
$success = '';
$uploadDir = 'uploads/profile_photos/';

// Function to generate OTP
function generateOTP() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

// Function to send OTP (simplified for testing)
function sendOTP($email, $otp) {
    // For testing, we'll just log the OTP
    error_log("OTP for $email: $otp");
    return true;
}

// Create uploads directory if it doesn't exist
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Handle OTP verification
if (isset($_POST['verify_otp'])) {
    $email = $_POST['email'] ?? '';
    $otp = $_POST['otp'] ?? '';
    
    $db = getDbConnection();
    $stmt = $db->prepare("SELECT id, otp, otp_expires_at FROM users WHERE email = ? AND is_verified = 0");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && $user['otp'] === $otp && strtotime($user['otp_expires_at']) > time()) {
        // Mark user as verified
        $update = $db->prepare("UPDATE users SET is_verified = 1, otp = NULL, otp_expires_at = NULL WHERE id = ?");
        if ($update->execute([$user['id']])) {
            $_SESSION['success'] = 'Account verified successfully! You can now login.';
            redirect('login.php');
        } else {
            $error = 'Failed to verify account. Please try again.';
        }
    } else {
        $error = 'Invalid or expired OTP. Please try again.';
    }
}

// Handle registration form submission
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $userType = sanitize($_POST['user_type'] ?? 'beginner');
    $photoPath = '';
    
    // Handle file upload
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profile_photo'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($fileExt, $allowedTypes)) {
            $error = 'Only JPG, JPEG, PNG & GIF files are allowed';
        } elseif ($file['size'] > 5 * 1024 * 1024) { // 5MB max
            $error = 'File size must be less than 5MB';
        } else {
            $fileName = uniqid('profile_', true) . '.' . $fileExt;
            $destination = $uploadDir . $fileName;
            
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $photoPath = $destination;
            } else {
                $error = 'Failed to upload file';
            }
        }
    } else {
        $error = 'Profile photo is required';
    }
    
    // Validate input
    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($confirmPassword)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long';
    } elseif (empty($error) && $password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } else {
        if (empty($error)) {
            $db = getDbConnection();
            
            // Check if email already exists and is verified
            $stmt = $db->prepare("SELECT id, is_verified FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $existingUser = $stmt->fetch();
            
            if ($existingUser) {
                if ($existingUser['is_verified']) {
                    $error = 'Email already registered';
                } else {
                    // If user exists but not verified, allow resending OTP
                    $otp = generateOTP();
                    $otpExpires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
                    
                    $update = $db->prepare("UPDATE users SET otp = ?, otp_expires_at = ? WHERE id = ?");
                    if ($update->execute([$otp, $otpExpires, $existingUser['id']]) && sendOTP($email, $otp)) {
                        $_SESSION['registration_data'] = [
                            'name' => $name,
                            'email' => $email,
                            'phone' => $phone,
                            'password' => $password,
                            'user_type' => $userType,
                            'otp_sent' => true
                        ];
                        header('Location: verify-otp.php?email=' . urlencode($email));
                        exit;
                    } else {
                        $error = 'Failed to send OTP. Please try again.';
                    }
                }
            } else {
                // New user registration
                $otp = generateOTP();
                $otpExpires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                $stmt = $db->prepare("
                    INSERT INTO users (name, email, phone, password, role, profile_photo, otp, otp_expires_at, created_at, updated_at)
                    VALUES (?, ?, ?, ?, 'student', ?, ?, ?, NOW(), NOW())
                ");
                
                if ($stmt->execute([$name, $email, $phone, $hashedPassword, $photoPath, $otp, $otpExpires])) {
                    // Store in session for verification
                    $_SESSION['registration_data'] = [
                        'email' => $email,
                        'otp' => $otp,
                        'otp_expires' => $otpExpires,
                        'name' => $name
                    ];
                    
                    // Send OTP (in production, this would send an email)
                    if (sendOTP($email, $otp)) {
                        // Redirect to verification page with OTP in URL for testing
                        header('Location: verify-otp.php?email=' . urlencode($email) . '&otp=' . $otp);
                        exit;
                    } else {
                        $error = 'Failed to send OTP. Please try again.';
                    }
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            }
        }
    }
}

$pageTitle = 'Sign Up - ' . SITE_NAME;
include 'includes/header.php';
?>

<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-om fa-3x text-primary mb-3"></i>
                            <h2 class="fw-bold mb-2">Create Account</h2>
                            <p class="text-muted">Start your yoga journey today</p>
                        </div>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" id="registerForm" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name *</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           placeholder="Enter your full name" required 
                                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           placeholder="your@email.com" required 
                                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number (Optional)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           placeholder="+91 98765 43210" 
                                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="user_type" class="form-label">I am interested in *</label>
                                <select class="form-select" id="user_type" name="user_type" required>
                                    <option value="beginner" <?= ($_POST['user_type'] ?? '') === 'beginner' ? 'selected' : '' ?>>
                                        Beginner - Learning yoga basics
                                    </option>
                                    <option value="practitioner" <?= ($_POST['user_type'] ?? '') === 'practitioner' ? 'selected' : '' ?>>
                                        Practitioner - Advancing my practice
                                    </option>
                                    <option value="teacher" <?= ($_POST['user_type'] ?? '') === 'teacher' ? 'selected' : '' ?>>
                                        Teacher - Becoming a yoga instructor
                                    </option>
                                    <option value="therapy" <?= ($_POST['user_type'] ?? '') === 'therapy' ? 'selected' : '' ?>>
                                        Therapy - Therapeutic yoga practice
                                    </option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="profile_photo" class="form-label">Profile Photo *</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" id="profile_photo" name="profile_photo" 
                                           accept="image/*" required>
                                </div>
                                <small class="text-muted">Max size: 5MB. Allowed formats: JPG, JPEG, PNG, GIF</small>
                                <div id="imagePreview" class="mt-2 text-center" style="display: none;">
                                    <img id="preview" src="#" alt="Preview" class="img-thumbnail" style="max-width: 150px; max-height: 150px; display: none;">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password *</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" 
                                           placeholder="At least 6 characters" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <small class="text-muted">Minimum 6 characters</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password *</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                           placeholder="Re-enter your password" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="terms.php" target="_blank">Terms of Service</a> 
                                        and <a href="privacy.php" target="_blank">Privacy Policy</a>
                                    </label>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-3 mb-3">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>
                        </form>
                        
                        <div class="text-center">
                            <p class="mb-0">Already have an account? 
                                <a href="login.php" class="text-decoration-none fw-bold">Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Toggle password visibility
document.getElementById('togglePassword')?.addEventListener('click', function() {
    const password = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});

// Password strength indicator
document.getElementById('password')?.addEventListener('input', function() {
    const password = this.value;
    let strength = 0;
    
    if (password.length >= 6) strength++;
    if (password.length >= 10) strength++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if (/\d/.test(password)) strength++;
    if (/[^a-zA-Z\d]/.test(password)) strength++;
    
    // You can add visual feedback here
});

// Image preview
const profilePhoto = document.getElementById('profile_photo');
const preview = document.getElementById('preview');
const imagePreview = document.getElementById('imagePreview');

profilePhoto?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            imagePreview.style.display = 'block';
        }
        
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
        imagePreview.style.display = 'none';
    }
});

// File size validation
profilePhoto?.addEventListener('change', function() {
    const file = this.files[0];
    const maxSize = 5 * 1024 * 1024; // 5MB
    
    if (file && file.size > maxSize) {
        alert('File size must be less than 5MB');
        this.value = '';
        preview.style.display = 'none';
        imagePreview.style.display = 'none';
    }
});

// Confirm password validation
document.getElementById('confirm_password')?.addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (password !== confirmPassword) {
        this.setCustomValidity('Passwords do not match');
    } else {
        this.setCustomValidity('');
    }
});
</script>

<?php include 'includes/footer.php'; ?>
