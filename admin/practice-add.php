<?php
$pageTitle = 'Add New Practice Item - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    try {
        // Get form data
        $title = trim($_POST['title']);
        $sanskrit_name = trim($_POST['sanskrit_name']);
        $type = $_POST['type'];
        $description = trim($_POST['description']);
        $benefits = trim($_POST['benefits']);
        $contraindications = trim($_POST['contraindications']);
        $instructions = trim($_POST['instructions']);
        $level = $_POST['level'];
        $duration = intval($_POST['duration']);
        $video_url = trim($_POST['video_url']);
        
        // Handle image upload
        $image = '';
        $image_url = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/practice/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                $image = uniqid() . '_' . time() . '.' . $fileExtension;
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image);
                $image_url = UPLOAD_URL . '/practice/' . $image;
            }
        }
        
        // Generate slug
        $slug = generateSlug($title);
        
        // Insert into appropriate table based on type
        if ($type === 'asana') {
            // Insert into asanas table
            $stmt = $db->prepare("
                INSERT INTO asanas (
                    name_english, name_sanskrit, slug, category, level,
                    description, benefits, contraindications, instructions,
                    image_url, video_url, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')
            ");
            
            $category = 'general'; // Default category, can be enhanced later
            $stmt->execute([
                $title, $sanskrit_name, $slug, $category, $level,
                $description, $benefits, $contraindications, $instructions,
                $image_url, $video_url
            ]);
            
        } elseif ($type === 'pranayama') {
            // Insert into pranayama table
            $stmt = $db->prepare("
                INSERT INTO pranayama (
                    name_english, name_sanskrit, slug,
                    description, benefits, instructions,
                    audio_url, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')
            ");
            
            $stmt->execute([
                $title, $sanskrit_name, $slug,
                $description, $benefits, $instructions,
                $video_url // Using video_url as audio_url
            ]);
            
        } elseif ($type === 'meditation') {
            // Insert into meditation table
            $stmt = $db->prepare("
                INSERT INTO meditation (
                    title, slug, description, script,
                    duration_minutes, audio_url, status
                ) VALUES (?, ?, ?, ?, ?, ?, 'active')
            ");
            
            $stmt->execute([
                $title, $slug, $description, $instructions,
                $duration, $video_url // Using video_url as audio_url
            ]);
            
        } else {
            // For sequences or other types, still use practice_library
            $stmt = $db->prepare("
                INSERT INTO practice_library (
                    title, sanskrit_name, type, description, benefits,
                    contraindications, instructions, level, duration,
                    image, video_url, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            
            $stmt->execute([
                $title, $sanskrit_name, $type, $description, $benefits,
                $contraindications, $instructions, $level, $duration,
                $image, $video_url
            ]);
        }
        
        $_SESSION['success_message'] = ucfirst($type) . ' added successfully and will appear on user pages!';
        redirect('/admin/practice-library.php');
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error adding item: ' . $e->getMessage();
    }
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-plus-circle me-2"></i>Add New Practice Item</h2>
            <p class="text-muted mb-0">Add a new asana, pranayama, meditation, or sequence</p>
        </div>
        <a href="practice-library.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Practice Library
        </a>
    </div>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $_SESSION['error_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" id="practiceForm">
        <div class="row">
            <!-- Basic Information -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required 
                                   placeholder="e.g., Mountain Pose, Alternate Nostril Breathing">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sanskrit Name</label>
                            <input type="text" name="sanskrit_name" class="form-control" 
                                   placeholder="e.g., Tadasana, Nadi Shodhana">
                            <small class="text-muted">Traditional Sanskrit name (optional)</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Type <span class="text-danger">*</span></label>
                                <select name="type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option value="asana">Asana (Pose)</option>
                                    <option value="pranayama">Pranayama (Breathing)</option>
                                    <option value="meditation">Meditation</option>
                                    <option value="sequence">Sequence</option>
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

                        <div class="mb-3">
                            <label class="form-label">Duration (minutes) <span class="text-danger">*</span></label>
                            <input type="number" name="duration" class="form-control" min="1" required
                                   placeholder="e.g., 5, 10, 15">
                            <small class="text-muted">Recommended practice duration</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="4" required
                                      placeholder="Provide a clear description of the practice..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Detailed Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-list-ul me-2"></i>Detailed Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Instructions</label>
                            <textarea name="instructions" class="form-control" rows="6"
                                      placeholder="Step-by-step instructions:&#10;1. Start in a standing position&#10;2. Feet hip-width apart&#10;3. Arms by your sides&#10;4. Engage your core"></textarea>
                            <small class="text-muted">Detailed step-by-step guide</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Benefits</label>
                            <textarea name="benefits" class="form-control" rows="5"
                                      placeholder="List the benefits (one per line):&#10;• Improves posture&#10;• Strengthens legs&#10;• Increases body awareness&#10;• Calms the mind"></textarea>
                            <small class="text-muted">Health and wellness benefits</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraindications & Precautions</label>
                            <textarea name="contraindications" class="form-control" rows="4"
                                      placeholder="List any contraindications or precautions:&#10;• Avoid if you have severe back pain&#10;• Not recommended during pregnancy&#10;• Consult doctor if you have knee issues"></textarea>
                            <small class="text-muted">Safety information and warnings</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Image -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-image me-2"></i>Practice Image</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Upload Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" 
                                   onchange="previewImage(event)">
                            <small class="text-muted">Recommended: 800x600px, JPG/PNG</small>
                        </div>
                        <div id="imagePreview" class="text-center" style="display: none;">
                            <img id="preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                        </div>
                    </div>
                </div>

                <!-- Video URL -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-video me-2"></i>Video Tutorial</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Video URL</label>
                            <input type="url" name="video_url" class="form-control" 
                                   placeholder="https://youtube.com/watch?v=...">
                            <small class="text-muted">YouTube or Vimeo link (optional)</small>
                        </div>
                    </div>
                </div>

                <!-- Quick Tips -->
                <div class="card border-0 shadow-sm bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="fas fa-lightbulb text-warning me-2"></i>Quick Tips</h6>
                        <ul class="small mb-0">
                            <li class="mb-2">Use clear, descriptive titles</li>
                            <li class="mb-2">Include Sanskrit names when applicable</li>
                            <li class="mb-2">Provide detailed instructions</li>
                            <li class="mb-2">List all benefits and contraindications</li>
                            <li>Add high-quality images and videos</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="practice-library.php" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <div>
                        <button type="submit" name="add_item" class="btn btn-primary btn-lg">
                            <i class="fas fa-check me-2"></i>Add Practice Item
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
document.getElementById('practiceForm').addEventListener('submit', function(e) {
    const title = document.querySelector('input[name="title"]').value.trim();
    const type = document.querySelector('select[name="type"]').value;
    const duration = parseInt(document.querySelector('input[name="duration"]').value);
    
    if (!title) {
        e.preventDefault();
        alert('Please enter a title!');
        return false;
    }
    
    if (!type) {
        e.preventDefault();
        alert('Please select a type!');
        return false;
    }
    
    if (duration < 1) {
        e.preventDefault();
        alert('Duration must be at least 1 minute!');
        return false;
    }
});
</script>

<?php include 'includes/admin-footer.php'; ?>
