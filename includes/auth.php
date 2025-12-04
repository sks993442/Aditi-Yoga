<?php
require_once __DIR__ . '/../config/config.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // User Registration
    public function register($name, $email, $password, $phone = '', $user_type = 'beginner', $profile_photo = '') {
        try {
            // Check if email already exists
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Email already registered'];
            }
            
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $stmt = $this->db->prepare("
                INSERT INTO users (name, email, password, phone, user_type, role, status, profile_photo) 
                VALUES (?, ?, ?, ?, ?, 'student', 'active', ?)
            
            ");
            
            $stmt->execute([$name, $email, $hashedPassword, $phone, $user_type, $profile_photo]);
            
            return ['success' => true, 'message' => 'Registration successful'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }
    
    // User Login
    public function login($email, $password) {
        try {
            $stmt = $this->db->prepare("
                SELECT id, name, email, password, role, status, profile_photo 
                FROM users 
                WHERE email = ?
            ");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() === 0) {
                error_log("Login failed: Email '$email' not found.");
                return ['success' => false, 'message' => 'Invalid email or password'];
            }
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Debugging: Log the provided password and the hashed password from the database
            error_log("Attempting login for email: " . $email);
            error_log("Provided password: " . $password);
            error_log("Hashed password from DB: " . $user['password']);

            if (!password_verify($password, $user['password'])) {
                error_log("Login failed: Password mismatch for email '$email'.");
                return ['success' => false, 'message' => 'Invalid email or password'];
            }
            
            if ($user['status'] !== 'active') {
                return ['success' => false, 'message' => 'Your account is not active. Please contact support.'];
            }
            
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['profile_photo'] = $user['profile_photo'] ?? '';
            
            // Update last login
            $this->updateLastLogin($user['id']);
            
            return ['success' => true, 'message' => 'Login successful', 'user' => $user];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
        }
    }
    
    // Update last login timestamp
    private function updateLastLogin($userId) {
        try {
            $stmt = $this->db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $stmt->execute([$userId]);
            return true;
        } catch (PDOException $e) {
            // Log error but don't fail the login
            error_log("Failed to update last login: " . $e->getMessage());
            return false;
        }
    }
    
    // User Logout
    public function logout() {
        session_unset();
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    // Forgot Password - Generate Reset Token
    public function forgotPassword($email) {
        try {
            $stmt = $this->db->prepare("SELECT id, name FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() === 0) {
                return ['success' => false, 'message' => 'Email not found'];
            }
            
            $user = $stmt->fetch();
            
            // Generate reset token
            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Save token to database
            $stmt = $this->db->prepare("
                UPDATE users 
                SET reset_token = ?, reset_token_expiry = ? 
                WHERE id = ?
            ");
            $stmt->execute([$token, $expiry, $user['id']]);
            
            // Send reset email
            $resetLink = SITE_URL . '/reset-password.php?token=' . $token;
            $subject = 'Password Reset Request - ' . SITE_NAME;
            $body = "Hi {$user['name']},\n\nClick the link below to reset your password:\n{$resetLink}\n\nThis link will expire in 1 hour.";
            
            sendEmail($email, $subject, $body);
            
            return ['success' => true, 'message' => 'Password reset link sent to your email'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to process request'];
        }
    }
    
    // Reset Password
    public function resetPassword($token, $newPassword) {
        try {
            $stmt = $this->db->prepare("
                SELECT id FROM users 
                WHERE reset_token = ? 
                AND reset_token_expiry > NOW()
            ");
            $stmt->execute([$token]);
            
            if ($stmt->rowCount() === 0) {
                return ['success' => false, 'message' => 'Invalid or expired reset token'];
            }
            
            $user = $stmt->fetch();
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Update password and clear token
            $stmt = $this->db->prepare("
                UPDATE users 
                SET password = ?, reset_token = NULL, reset_token_expiry = NULL 
                WHERE id = ?
            ");
            $stmt->execute([$hashedPassword, $user['id']]);
            
            return ['success' => true, 'message' => 'Password reset successful'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to reset password'];
        }
    }
    
    // Update Profile
    public function updateProfile($userId, $data) {
        try {
            $fields = [];
            $values = [];
            
            if (isset($data['name'])) {
                $fields[] = "name = ?";
                $values[] = $data['name'];
            }
            
            if (isset($data['phone'])) {
                $fields[] = "phone = ?";
                $values[] = $data['phone'];
            }
            
            if (isset($data['profile_pic'])) {
                $fields[] = "profile_pic = ?";
                $values[] = $data['profile_pic'];
            }
            
            if (empty($fields)) {
                return ['success' => false, 'message' => 'No data to update'];
            }
            
            $values[] = $userId;
            $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($values);
            
            return ['success' => true, 'message' => 'Profile updated successfully'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to update profile'];
        }
    }
    
    // Change Password
    public function changePassword($userId, $currentPassword, $newPassword) {
        try {
            $stmt = $this->db->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            if (!password_verify($currentPassword, $user['password'])) {
                return ['success' => false, 'message' => 'Current password is incorrect'];
            }
            
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashedPassword, $userId]);
            
            return ['success' => true, 'message' => 'Password changed successfully'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to change password'];
        }
    }
    
    // Get User Details
    public function getUserDetails($userId) {
        try {
            $stmt = $this->db->prepare("
                SELECT id, name, email, phone, profile_pic, role, user_type, status, created_at 
                FROM users 
                WHERE id = ?
            ");
            $stmt->execute([$userId]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }
}
