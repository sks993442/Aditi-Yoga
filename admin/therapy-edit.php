<?php
$pageTitle = 'Edit Protocol - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();
$protocolId = $_GET['id'] ?? 0;

// Get protocol data
$stmt = $db->prepare("SELECT * FROM therapy_hub WHERE id = ?");
$stmt->execute([$protocolId]);
$protocol = $stmt->fetch();

if (!$protocol) {
    $_SESSION['error_message'] = 'Protocol not found!';
    redirect('/admin/therapy-hub.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_protocol'])) {
    try {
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
        $image = $protocol['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/therapy/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                // Delete old image
                if ($image && file_exists($uploadDir . $image)) {
                    unlink($uploadDir . $image);
                }
                
                $image = uniqid() . '_' . time() . '.' . $fileExtension;
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image);
            }
        }
        
        // Update protocol
        $stmt = $db->prepare("
            UPDATE therapy_hub SET
                condition_name = ?, category = ?, description = ?, symptoms = ?,
                yoga_protocol = ?, recommended_asanas = ?, recommended_pranayama = ?,
                precautions = ?, duration = ?, difficulty_level = ?, image = ?,
                video_url = ?, updated_at = NOW()
            WHERE id = ?
        ");
        
        $stmt->execute([
            $condition_name, $category, $description, $symptoms,
            $yoga_protocol, $recommended_asanas, $recommended_pranayama,
            $precautions, $duration, $difficulty_level, $image,
            $video_url, $protocolId
        ]);
        
        $_SESSION['success_message'] = 'Protocol updated successfully!';
        redirect('/admin/therapy-hub.php');
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error updating protocol: ' . $e->getMessage();
    }
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-edit me-2"></i>Edit Protocol</h2>
            <p class="text-muted mb-0">Update therapeutic yoga protocol</p>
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

    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Condition Name <span class="text-danger">*</span></label>
                            <input type="text" name="condition_name" class="form-control" required 
                                   value="<?= htmlspecialchars($protocol['condition_name']) ?>">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category" class="form-select" required>
                                    <option value="physical" <?= $protocol['category'] === 'physical' ? 'selected' : '' ?>>Physical</option>
                                    <option value="mental" <?= $protocol['category'] === 'mental' ? 'selected' : '' ?>>Mental</option>
                                    <option value="chronic" <?= $protocol['category'] === 'chronic' ? 'selected' : '' ?>>Chronic</option>
                                    <option value="lifestyle" <?= $protocol['category'] === 'lifestyle' ? 'selected' : '' ?>>Lifestyle</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Difficulty Level <span class="text-danger">*</span></label>
                                <select name="difficulty_level" class="form-select" required>
                                    <option value="beginner" <?= $protocol['difficulty_level'] === 'beginner' ? 'selected' : '' ?>>Beginner</option>
                                    <option value="intermediate" <?= $protocol['difficulty_level'] === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                                    <option value="advanced" <?= $protocol['difficulty_level'] === 'advanced' ? 'selected' : '' ?>>Advanced</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Duration <span class="text-danger">*</span></label>
                            <input type="text" name="duration" class="form-control" required
                                   value="<?= htmlspecialchars($protocol['duration']) ?>">
                            <small class="text-muted">Recommended duration for the protocol</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($protocol['description']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Symptoms</label>
                            <textarea name="symptoms" class="form-control" rows="4"><?= htmlspecialchars($protocol['symptoms']) ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-om me-2"></i>Yoga Protocol Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Yoga Protocol <span class="text-danger">*</span></label>
                            <textarea name="yoga_protocol" class="form-control" rows="5" required><?= htmlspecialchars($protocol['yoga_protocol']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Recommended Asanas</label>
                            <textarea name="recommended_asanas" class="form-control" rows="4"><?= htmlspecialchars($protocol['recommended_asanas']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Recommended Pranayama</label>
                            <textarea name="recommended_pranayama" class="form-control" rows="4"><?= htmlspecialchars($protocol['recommended_pranayama']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Precautions</label>
                            <textarea name="precautions" class="form-control" rows="4"><?= htmlspecialchars($protocol['precautions']) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-image me-2"></i>Protocol Image</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($protocol['image']): ?>
                            <div class="mb-3 text-center">
                                <img src="<?= SITE_URL ?>/uploads/therapy/<?= $protocol['image'] ?>" 
                                     alt="Current image" class="img-fluid rounded" style="max-height: 200px;">
                                <p class="small text-muted mt-2">Current image</p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label class="form-label">Upload New Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" 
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
                        <h5 class="mb-0"><i class="fas fa-video me-2"></i>Video Resource</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Video URL</label>
                            <input type="url" name="video_url" class="form-control" 
                                   value="<?= htmlspecialchars($protocol['video_url']) ?>"
                                   placeholder="https://youtube.com/watch?v=...">
                            <small class="text-muted">YouTube or Vimeo link (optional)</small>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm bg-info text-white">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2"><i class="fas fa-chart-line me-2"></i>Protocol Stats</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Views:</span>
                            <strong><?= number_format($protocol['view_count']) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Created:</span>
                            <strong><?= date('M d, Y', strtotime($protocol['created_at'])) ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="therapy-hub.php" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" name="update_protocol" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Update Protocol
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
