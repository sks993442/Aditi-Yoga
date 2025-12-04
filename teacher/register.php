<?php
$pageTitle = 'Teacher Registration - Aditi Yoga';
require_once '../config/config.php';

// If already logged in as teacher, redirect to dashboard
if (isLoggedIn() && isTeacher()) {
    redirect('/teacher/index.php');
}

// If already logged in as admin, redirect to admin
if (isLoggedIn() && isAdmin()) {
    redirect('/admin/index.php');
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = sanitize($_POST['phone']);
    $specialization = sanitize($_POST['specialization']);
    $experience = sanitize($_POST['experience']);
    $bio = sanitize($_POST['bio']);

    $errors = [];

    // Validation
    if (empty($name)) {
        $errors[] = 'Name is required';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }

    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
    }

    if (empty($specialization)) {
        $errors[] = 'Specialization is required';
    }

    if (empty($experience)) {
        $errors[] = 'Experience details are required';
    }

    if (empty($errors)) {
        $db = Database::getInstance()->getConnection();

        // Check if email already exists
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already registered';
        } else {
            try {
                // Create teacher account (pending approval)
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("
                    INSERT INTO users (name, email, password, phone, role, user_type, status, email_verified, created_at)
                    VALUES (?, ?, ?, ?, 'teacher', 'teacher', 'pending', 0, NOW())
                ");
                $stmt->execute([$name, $email, $hashedPassword, $phone]);

                $userId = $db->lastInsertId();

                // Create teacher profile
                $stmt = $db->prepare("
                    INSERT INTO teacher_profiles (user_id, specialization, experience, bio)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$userId, $specialization, $experience, $bio]);

                // Send notification email to admin (you can implement this)
                $adminEmail = 'admin@aditiyoga.com';
                $subject = 'New Teacher Registration - Approval Required';
                $message = "
                <h3>New Teacher Registration</h3>
                <p>A new teacher has registered and requires approval:</p>
                <ul>
                    <li><strong>Name:</strong> {$name}</li>
                    <li><strong>Email:</strong> {$email}</li>
                    <li><strong>Phone:</strong> {$phone}</li>
                    <li><strong>Specialization:</strong> {$specialization}</li>
                    <li><strong>Experience:</strong> {$experience}</li>
                    <li><strong>Bio:</strong> {$bio}</li>
                </ul>
                <p>Please review and approve the teacher account in the admin panel.</p>
                ";

                $success = 'Registration successful! Your account is pending admin approval. You will receive an email once approved.';

            } catch (Exception $e) {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Teacher Registration
                    </h3>
                    <p class="mb-0 mt-2">Join our team of yoga instructors</p>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($success)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <?= $success ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user me-1"></i>Full Name *
                                </label>
                                <input type="text" class="form-control" id="name" name="name"
                                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-1"></i>Email Address *
                                </label>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-1"></i>Password *
                                </label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <div class="form-text">Minimum 6 characters</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label">
                                    <i class="fas fa-lock me-1"></i>Confirm Password *
                                </label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">
                                <i class="fas fa-phone me-1"></i>Phone Number
                            </label>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                   value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="specialization" class="form-label">
                                <i class="fas fa-graduation-cap me-1"></i>Yoga Specialization *
                            </label>
                            <select class="form-select" id="specialization" name="specialization" required>
                                <option value="">Select your specialization</option>
                                <option value="Hatha Yoga" <?= ($_POST['specialization'] ?? '') === 'Hatha Yoga' ? 'selected' : '' ?>>Hatha Yoga</option>
                                <option value="Vinyasa Flow" <?= ($_POST['specialization'] ?? '') === 'Vinyasa Flow' ? 'selected' : '' ?>>Vinyasa Flow</option>
                                <option value="Ashtanga Yoga" <?= ($_POST['specialization'] ?? '') === 'Ashtanga Yoga' ? 'selected' : '' ?>>Ashtanga Yoga</option>
                                <option value="Yin Yoga" <?= ($_POST['specialization'] ?? '') === 'Yin Yoga' ? 'selected' : '' ?>>Yin Yoga</option>
                                <option value="Restorative Yoga" <?= ($_POST['specialization'] ?? '') === 'Restorative Yoga' ? 'selected' : '' ?>>Restorative Yoga</option>
                                <option value="Power Yoga" <?= ($_POST['specialization'] ?? '') === 'Power Yoga' ? 'selected' : '' ?>>Power Yoga</option>
                                <option value="Yoga Therapy" <?= ($_POST['specialization'] ?? '') === 'Yoga Therapy' ? 'selected' : '' ?>>Yoga Therapy</option>
                                <option value="Prenatal Yoga" <?= ($_POST['specialization'] ?? '') === 'Prenatal Yoga' ? 'selected' : '' ?>>Prenatal Yoga</option>
                                <option value="Kids Yoga" <?= ($_POST['specialization'] ?? '') === 'Kids Yoga' ? 'selected' : '' ?>>Kids Yoga</option>
                                <option value="Meditation" <?= ($_POST['specialization'] ?? '') === 'Meditation' ? 'selected' : '' ?>>Meditation & Mindfulness</option>
                                <option value="Other" <?= ($_POST['specialization'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="experience" class="form-label">
                                <i class="fas fa-briefcase me-1"></i>Teaching Experience *
                            </label>
                            <textarea class="form-control" id="experience" name="experience"
                                      rows="3" placeholder="Describe your yoga teaching experience..." required><?= htmlspecialchars($_POST['experience'] ?? '') ?></textarea>
                            <div class="form-text">Include years of experience, certifications, and any relevant qualifications</div>
                        </div>

                        <div class="mb-4">
                            <label for="bio" class="form-label">
                                <i class="fas fa-user-circle me-1"></i>About You
                            </label>
                            <textarea class="form-control" id="bio" name="bio"
                                      rows="4" placeholder="Tell us about yourself, your teaching philosophy, and what makes you passionate about yoga..."><?= htmlspecialchars($_POST['bio'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>
                                </label>
                            </div>
                        </div>

                        <button type="submit" name="register" class="btn btn-primary w-100 py-3">
                            <i class="fas fa-user-plus me-2"></i>Register as Teacher
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <p class="mb-2">Already have an account?</p>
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

<script>
// Password confirmation validation
document.getElementById('confirm_password').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;

    if (password !== confirmPassword) {
        this.setCustomValidity('Passwords do not match');
    } else {
        this.setCustomValidity('');
    }
});

// Password strength indicator
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const strengthIndicator = document.getElementById('password-strength');

    let strength = 0;
    if (password.length >= 6) strength++;
    if (password.match(/[a-z]/)) strength++;
    if (password.match(/[A-Z]/)) strength++;
    if (password.match(/[0-9]/)) strength++;
    if (password.match(/[^A-Za-z0-9]/)) strength++;

    // Remove existing classes
    this.classList.remove('border-success', 'border-warning', 'border-danger');

    if (strength >= 4) {
        this.classList.add('border-success');
    } else if (strength >= 2) {
        this.classList.add('border-warning');
    } else {
        this.classList.add('border-danger');
    }
});
</script>

<?php include '../includes/footer.php'; ?>
