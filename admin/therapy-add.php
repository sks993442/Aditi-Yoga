<?php
$pageTitle = 'Add New Protocol - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_protocol'])) {
    try {
        // Get form data
        $condition_name = trim($_POST['condition_name']);
        $category = $_POST['category'];
        $description = trim($_POST['description']);
        $symptoms = trim($_POST['symptoms']);
        $yoga_protocol = trim($_POST['yoga_protocol']);
        $recommended_asanas = trim($_POST['recommended_asanas']);
        $recommended_pranayama = trim($_POST['recommended_pranayama']);
        $precautions = trim($_POST['precautions']);
        $duration = trim($_POST['duration']);
        $difficulty_level = $_POST['difficulty_level'];
        $video_url = trim($_POST['video_url']);
        
        // Handle image upload
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/therapy/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                $image = uniqid() . '_' . time() . '.' . $fileExtension;
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image);
            }
        }
        
        // Insert protocol
        $stmt = $db->prepare("
            INSERT INTO therapy_hub (
                condition_name, category, description, symptoms, yoga_protocol,
                recommended_asanas, recommended_pranayama, precautions,
                duration, difficulty_level, image, video_url, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        
        $stmt->execute([
            $condition_name, $category, $description, $symptoms, $yoga_protocol,
            $recommended_asanas, $recommended_pranayama, $precautions,
            $duration, $difficulty_level, $image, $video_url
        ]);
        
        $_SESSION['success_message'] = 'Therapy protocol added successfully!';
        redirect('/admin/therapy-hub.php');
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error adding protocol: ' . $e->getMessage();
    }
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-plus-circle me-2"></i>Add New Protocol</h2>
            <p class="text-muted mb-0">Create a new therapeutic yoga protocol</p>
        </div>
        <a href="therapy-hub.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Therapy Hub
        </a>
    </div>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $_SESSION['error_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" id="protocolForm">
        <div class="row">
            <!-- Basic Information -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Condition Name <span class="text-danger">*</span></label>
                            <input type="text" name="condition_name" class="form-control" required 
                                   placeholder="e.g., Back Pain Relief, Stress & Anxiety">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <option value="physical">Physical</option>
                                    <option value="mental">Mental</option>
                                    <option value="chronic">Chronic</option>
                                    <option value="lifestyle">Lifestyle</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Difficulty Level <span class="text-danger">*</span></label>
                                <select name="difficulty_level" class="form-select" required>
                                    <option value="beginner">Beginner</option>
                                    <option value="intermediate">Intermediate</option>
                                    <option value="advanced">Advanced</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Duration <span class="text-danger">*</span></label>
                            <input type="text" name="duration" class="form-control" required
                                   placeholder="e.g., 4-6 weeks, 2-3 months">
                            <small class="text-muted">Recommended duration for the protocol</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="4" required
                                      placeholder="Provide a detailed description of the condition and how yoga can help..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Symptoms</label>
                            <textarea name="symptoms" class="form-control" rows="4"
                                      placeholder="List common symptoms (one per line)&#10;• Lower back pain&#10;• Stiffness in the morning&#10;• Difficulty bending"></textarea>
                            <small class="text-muted">Enter each symptom on a new line</small>
                        </div>
                    </div>
                </div>

                <!-- Yoga Protocol Details -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-om me-2"></i>Yoga Protocol Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Yoga Protocol <span class="text-danger">*</span></label>
                            <textarea name="yoga_protocol" class="form-control" rows="5" required
                                      placeholder="Describe the complete yoga protocol and approach..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Recommended Asanas</label>
                            <textarea name="recommended_asanas" class="form-control" rows="4"
                                      placeholder="List recommended yoga poses (one per line)&#10;• Cat-Cow Pose (Marjaryasana-Bitilasana)&#10;• Child's Pose (Balasana)&#10;• Bridge Pose (Setu Bandhasana)"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Recommended Pranayama</label>
                            <textarea name="recommended_pranayama" class="form-control" rows="4"
                                      placeholder="List recommended breathing techniques&#10;• Alternate Nostril Breathing (Nadi Shodhana)&#10;• Deep Belly Breathing (Diaphragmatic Breathing)"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Precautions</label>
                            <textarea name="precautions" class="form-control" rows="4"
                                      placeholder="List important precautions and contraindications&#10;• Avoid if you have severe back injury&#10;• Consult doctor before starting&#10;• Stop if you experience pain"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Image -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-image me-2"></i>Protocol Image</h5>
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
                        <h5 class="mb-0"><i class="fas fa-video me-2"></i>Video Resource</h5>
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
                            <li class="mb-2">Be specific about the condition</li>
                            <li class="mb-2">Include clear instructions</li>
                            <li class="mb-2">List all precautions</li>
                            <li class="mb-2">Add relevant images/videos</li>
                            <li>Set appropriate difficulty level</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="therapy-hub.php" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <div>
                        <button type="submit" name="add_protocol" class="btn btn-primary btn-lg">
                            <i class="fas fa-check me-2"></i>Add Protocol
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
document.getElementById('protocolForm').addEventListener('submit', function(e) {
    const conditionName = document.querySelector('input[name="condition_name"]').value.trim();
    const category = document.querySelector('select[name="category"]').value;
    
    if (!conditionName) {
        e.preventDefault();
        alert('Please enter a condition name!');
        return false;
    }
    
    if (!category) {
        e.preventDefault();
        alert('Please select a category!');
        return false;
    }
});
</script>

<?php include 'includes/admin-footer.php'; ?>
