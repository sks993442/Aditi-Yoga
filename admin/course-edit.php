<?php
$pageTitle = 'Edit Course - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();
$courseId = $_GET['id'] ?? 0;

// Get course data
$stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$courseId]);
$course = $stmt->fetch();

if (!$course) {
    $_SESSION['error_message'] = 'Course not found!';
    redirect('/admin/courses.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_course'])) {
    try {
        $title = trim($_POST['title']);
        $slug = strtolower(str_replace(' ', '-', preg_replace('/[^A-Za-z0-9\s-]/', '', $title)));
        $description = trim($_POST['description']);
        $category_id = $_POST['category_id'];
        $price = floatval($_POST['price']);
        $duration = intval($_POST['duration']);
        $level = $_POST['level'];
        $language = $_POST['language'];
        $status = $_POST['status'];
        $featured = isset($_POST['featured']) ? 1 : 0;
        
        // Handle thumbnail upload
        $thumbnail = $course['thumbnail'];
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/courses/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                // Delete old thumbnail
                if ($thumbnail && file_exists($uploadDir . $thumbnail)) {
                    unlink($uploadDir . $thumbnail);
                }
                
                $thumbnail = uniqid() . '_' . time() . '.' . $fileExtension;
                move_uploaded_file($_FILES['thumbnail']['tmp_name'], $uploadDir . $thumbnail);
            }
        }
        
        // Update course
        $stmt = $db->prepare("
            UPDATE courses SET
                title = ?, slug = ?, description = ?, category_id = ?,
                price = ?, duration = ?, level = ?, language = ?, thumbnail = ?,
                status = ?, featured = ?, updated_at = NOW()
            WHERE id = ?
        ");
        
        $stmt->execute([
            $title, $slug, $description, $category_id,
            $price, $duration, $level, $language, $thumbnail,
            $status, $featured, $courseId
        ]);
        
        $_SESSION['success_message'] = 'Course updated successfully!';
        redirect('/admin/courses.php');
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error updating course: ' . $e->getMessage();
    }
}

// Get categories
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-edit me-2"></i>Edit Course</h2>
            <p class="text-muted mb-0">Update course information</p>
        </div>
        <a href="courses.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Courses
        </a>
    </div>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $_SESSION['error_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Course Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required 
                                   value="<?= htmlspecialchars($course['title']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="5" required><?= htmlspecialchars($course['description']) ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select" required>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $course['category_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Level <span class="text-danger">*</span></label>
                                <select name="level" class="form-select" required>
                                    <option value="beginner" <?= $course['level'] === 'beginner' ? 'selected' : '' ?>>Beginner</option>
                                    <option value="intermediate" <?= $course['level'] === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                                    <option value="advanced" <?= $course['level'] === 'advanced' ? 'selected' : '' ?>>Advanced</option>
                                    <option value="all" <?= $course['level'] === 'all' ? 'selected' : '' ?>>All Levels</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                                <input type="number" name="price" class="form-control" step="0.01" min="0" required
                                       value="<?= $course['price'] ?>">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Duration (hours) <span class="text-danger">*</span></label>
                                <input type="number" name="duration" class="form-control" min="1" required
                                       value="<?= $course['duration'] ?>">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Language <span class="text-danger">*</span></label>
                                <select name="language" class="form-select" required>
                                    <option value="English" <?= $course['language'] === 'English' ? 'selected' : '' ?>>English</option>
                                    <option value="Hindi" <?= $course['language'] === 'Hindi' ? 'selected' : '' ?>>Hindi</option>
                                    <option value="Sanskrit" <?= $course['language'] === 'Sanskrit' ? 'selected' : '' ?>>Sanskrit</option>
                                    <option value="Bilingual" <?= $course['language'] === 'Bilingual' ? 'selected' : '' ?>>Bilingual</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                            <div class="col-lg-4">
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-image me-2"></i>Course Thumbnail</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($course['thumbnail']): ?>
                            <div class="mb-3 text-center">
                                <img src="<?= SITE_URL ?>/uploads/courses/<?= $course['thumbnail'] ?>" 
                                     alt="Current thumbnail" class="img-fluid rounded" style="max-height: 200px;">
                                <p class="small text-muted mt-2">Current thumbnail</p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label class="form-label">Upload New Image</label>
                            <input type="file" name="thumbnail" class="form-control" accept="image/*" 
                                   onchange="previewImage(event)">
                            <small class="text-muted">Leave empty to keep current image</small>
                        </div>
                        
                        <div id="imagePreview" class="text-center" style="display: none;">
                            <img id="preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Publishing Options</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" <?= $course['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $course['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="featured" id="featured" 
                                   <?= $course['featured'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="featured">
                                <i class="fas fa-star text-warning"></i> Featured Course
                            </label>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm bg-info text-white">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2"><i class="fas fa-chart-line me-2"></i>Course Stats</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Enrollments:</span>
                            <strong><?= $course['enrollment_count'] ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Rating:</span>
                            <strong><?= number_format($course['rating'], 1) ?> ⭐</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Created:</span>
                            <strong><?= date('M d, Y', strtotime($course['created_at'])) ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="courses.php" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" name="update_course" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Update Course
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}
</script>

<?php include 'includes/admin-footer.php'; ?>
