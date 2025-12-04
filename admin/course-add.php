<?php
$pageTitle = 'Add New Course - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_course'])) {
    try {
        // Get form data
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
        
        // Course details
        
        // Handle thumbnail upload
        $thumbnail = '';
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/courses/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                $thumbnail = uniqid() . '_' . time() . '.' . $fileExtension;
                move_uploaded_file($_FILES['thumbnail']['tmp_name'], $uploadDir . $thumbnail);
            }
        }
        
        // Insert course
        $stmt = $db->prepare("
            INSERT INTO courses (
                title, slug, description, category_id, instructor_id,
                price, duration, level, language, thumbnail,
                status, featured
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $title, $slug, $description, $category_id, $_SESSION['user_id'],
            $price, $duration, $level, $language, $thumbnail,
            $status, $featured
        ]);
        
        $_SESSION['success_message'] = 'Course added successfully!';
        redirect('/admin/courses.php');
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error adding course: ' . $e->getMessage();
    }
}

// Get categories
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-plus-circle me-2"></i>Add New Course</h2>
            <p class="text-muted mb-0">Create a new yoga course</p>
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

    <form method="POST" enctype="multipart/form-data" id="courseForm">
        <div class="row">
            <!-- Basic Information -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Course Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required 
                                   placeholder="e.g., Complete Yoga Teacher Training Course">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="5" required
                                      placeholder="Provide a detailed description of the course..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Level <span class="text-danger">*</span></label>
                                <select name="level" class="form-select" required>
                                    <option value="beginner">Beginner</option>
                                    <option value="intermediate">Intermediate</option>
                                    <option value="advanced">Advanced</option>
                                    <option value="all">All Levels</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
    <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
    <input type="text" 
           name="price" 
           class="form-control" 
           inputmode="decimal"
           pattern="[0-9]*\.?[0-9]*"
           required
           placeholder="e.g., 999.00">
    <small class="text-muted">Set to 0 for free courses</small>
</div>

                           <div class="col-md-4 mb-3">
    <label class="form-label">Duration (hours) <span class="text-danger">*</span></label>
    <input type="text" 
           name="duration" 
           class="form-control" 
           inputmode="numeric"
           pattern="[0-9]*"
           required
           placeholder="e.g., 10 (hours)">
</div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Language <span class="text-danger">*</span></label>
                                <select name="language" class="form-select" required>
                                    <option value="English">English</option>
                                    <option value="Hindi">Hindi</option>
                                    <option value="Sanskrit">Sanskrit</option>
                                    <option value="Bilingual">Bilingual</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Thumbnail -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-image me-2"></i>Course Thumbnail</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Upload Image</label>
                            <input type="file" name="thumbnail" class="form-control" accept="image/*" 
                                   onchange="previewImage(event)">
                            <small class="text-muted">Recommended: 800x600px, JPG/PNG</small>
                        </div>
                        <div id="imagePreview" class="text-center" style="display: none;">
                            <img id="preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                        </div>
                    </div>
                </div>

                <!-- Publishing Options -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Publishing Options</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active">Active (Visible to students)</option>
                                <option value="inactive">Inactive (Hidden)</option>
                            </select>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="featured" id="featured">
                            <label class="form-check-label" for="featured">
                                <i class="fas fa-star text-warning"></i> Featured Course
                            </label>
                            <small class="d-block text-muted">Show on homepage</small>
                        </div>
                    </div>
                </div>

                <!-- Quick Tips -->
                <div class="card border-0 shadow-sm bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="fas fa-lightbulb text-warning me-2"></i>Quick Tips</h6>
                        <ul class="small mb-0">
                            <li class="mb-2">Use clear, descriptive titles</li>
                            <li class="mb-2">Add high-quality images</li>
                            <li class="mb-2">Be specific about learning outcomes</li>
                            <li class="mb-2">Set competitive pricing</li>
                            <li>Preview before publishing</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="courses.php" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <div>
                        <button type="submit" name="add_course" class="btn btn-primary btn-lg">
                            <i class="fas fa-check me-2"></i>Publish Course
                        </button>
                    </div>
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

// Form validation
document.getElementById('courseForm').addEventListener('submit', function(e) {
    const price = parseFloat(document.querySelector('input[name="price"]').value);
    const duration = parseInt(document.querySelector('input[name="duration"]').value);
    
    if (price < 0) {
        e.preventDefault();
        alert('Price cannot be negative!');
        return false;
    }
    
    if (duration < 1) {
        e.preventDefault();
        alert('Duration must be at least 1 hour!');
        return false;
    }
});
</script>

<?php include 'includes/admin-footer.php'; ?>
