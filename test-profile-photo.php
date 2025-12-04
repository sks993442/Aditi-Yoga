<?php
require_once 'config/config.php';

if (!isLoggedIn()) {
    die('Please log in to test profile photo functionality.');
}

$db = Database::getInstance()->getConnection();
$userId = $_SESSION['user_id'];

// Get user details with profile photo
$stmt = $db->prepare("SELECT *, COALESCE(profile_photo, '') as profile_photo FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Handle photo upload
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_photo'])) {
    $uploadDir = 'uploads/profile_photos/';
    
    // Create directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $file = $_FILES['profile_photo'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (!in_array($fileExt, $allowedTypes)) {
        $message = '<div class="alert alert-danger">Only JPG, JPEG, PNG & GIF files are allowed</div>';
    } elseif ($file['size'] > 5 * 1024 * 1024) { // 5MB max
        $message = '<div class="alert alert-danger">File size must be less than 5MB</div>';
    } else {
        $fileName = 'user_' . $userId . '_' . time() . '.' . $fileExt;
        $destination = $uploadDir . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            // Update user's profile photo in database
            $stmt = $db->prepare("UPDATE users SET profile_photo = ? WHERE id = ?");
            if ($stmt->execute([$destination, $userId])) {
                $_SESSION['profile_photo'] = $destination;
                $user['profile_photo'] = $destination;
                $message = '<div class="alert alert-success">Profile photo updated successfully!</div>';
                
                // Refresh the page to show the new photo
                header("Refresh:2; url=test-profile-photo.php");
            } else {
                $message = '<div class="alert alert-danger">Failed to update profile photo in database</div>';
            }
        } else {
            $message = '<div class="alert alert-danger">Failed to upload file</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Profile Photo - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h2 class="text-center mb-4">Profile Photo Test</h2>
                        
                        <?= $message ?>
                        
                        <div class="text-center mb-4">
                            <?php if (!empty($user['profile_photo']) && file_exists($user['profile_photo'])): ?>
                                <img src="<?= SITE_URL . '/' . ltrim($user['profile_photo'], '/') ?>" 
                                     alt="Profile Photo" 
                                     class="rounded-circle mb-3" 
                                     style="width: 150px; height: 150px; object-fit: cover; border: 3px solid var(--primary-color);">
                            <?php else: ?>
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" 
                                     style="width: 150px; height: 150px; font-size: 60px;">
                                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            
                            <h4><?= htmlspecialchars($user['name']) ?></h4>
                            <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>
                            
                            <?php if (!empty($user['profile_photo'])): ?>
                                <p class="text-muted small">Photo path: <?= htmlspecialchars($user['profile_photo']) ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <form method="POST" enctype="multipart/form-data" class="mb-4">
                            <div class="mb-3">
                                <label for="profile_photo" class="form-label">Upload New Profile Photo</label>
                                <input type="file" class="form-control" id="profile_photo" name="profile_photo" accept="image/*" required>
                                <div class="form-text">Max file size: 5MB. Allowed formats: JPG, JPEG, PNG, GIF</div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Upload Photo</button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <a href="dashboard.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">Debug Information</h5>
                        <pre class="bg-light p-3 rounded"><?php 
                            echo "User ID: " . $userId . "\n";
                            echo "Profile Photo Path: " . ($user['profile_photo'] ?? 'Not set') . "\n";
                            echo "File Exists: " . (isset($user['profile_photo']) && file_exists($user['profile_photo']) ? 'Yes' : 'No') . "\n";
                            echo "Uploads Directory Writable: " . (is_writable('uploads/') ? 'Yes' : 'No') . "\n";
                        ?></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
