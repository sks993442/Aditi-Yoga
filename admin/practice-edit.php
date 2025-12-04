<?php
$pageTitle = 'Edit Practice Item - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();
$itemId = $_GET['id'] ?? 0;

// Get item data
$stmt = $db->prepare("SELECT * FROM practice_library WHERE id = ?");
$stmt->execute([$itemId]);
$item = $stmt->fetch();

if (!$item) {
    $_SESSION['error_message'] = 'Practice item not found!';
    redirect('/admin/practice-library.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_item'])) {
    try {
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
        $image = $item['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/practice/';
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
        
        // Update item
        $stmt = $db->prepare("
            UPDATE practice_library SET
                title = ?, sanskrit_name = ?, type = ?, description = ?,
                benefits = ?, contraindications = ?, instructions = ?,
                level = ?, duration = ?, image = ?, video_url = ?,
                updated_at = NOW()
            WHERE id = ?
        ");
        
        $stmt->execute([
            $title, $sanskrit_name, $type, $description,
            $benefits, $contraindications, $instructions,
            $level, $duration, $image, $video_url, $itemId
        ]);
        
        $_SESSION['success_message'] = 'Practice item updated successfully!';
        redirect('/admin/practice-library.php');
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error updating item: ' . $e->getMessage();
    }
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-edit me-2"></i>Edit Practice Item</h2>
            <p class="text-muted mb-0">Update practice information</p>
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

    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required 
                                   value="<?= htmlspecialchars($item['title']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sanskrit Name</label>
                            <input type="text" name="sanskrit_name" class="form-control" 
                                   value="<?= htmlspecialchars($item['sanskrit_name']) ?>">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Type <span class="text-danger">*</span></label>
                                <select name="type" class="form-select" required>
                                    <option value="asana" <?= $item['type'] === 'asana' ? 'selected' : '' ?>>Asana (Pose)</option>
                                    <option value="pranayama" <?= $item['type'] === 'pranayama' ? 'selected' : '' ?>>Pranayama (Breathing)</option>
                                    <option value="meditation" <?= $item['type'] === 'meditation' ? 'selected' : '' ?>>Meditation</option>
                                    <option value="sequence" <?= $item['type'] === 'sequence' ? 'selected' : '' ?>>Sequence</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Level <span class="text-danger">*</span></label>
                                <select name="level" class="form-select" required>
                                    <option value="beginner" <?= $item['level'] === 'beginner' ? 'selected' : '' ?>>Beginner</option>
                                    <option value="intermediate" <?= $item['level'] === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                                    <option value="advanced" <?= $item['level'] === 'advanced' ? 'selected' : '' ?>>Advanced</option>
                                    <option value="all" <?= $item['level'] === 'all' ? 'selected' : '' ?>>All Levels</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Duration (minutes) <span class="text-danger">*</span></label>
                            <input type="number" name="duration" class="form-control" min="1" required
                                   value="<?= $item['duration'] ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($item['description']) ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-list-ul me-2"></i>Detailed Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Instructions</label>
                            <textarea name="instructions" class="form-control" rows="6"><?= htmlspecialchars($item['instructions']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Benefits</label>
                            <textarea name="benefits" class="form-control" rows="5"><?= htmlspecialchars($item['benefits']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraindications & Precautions</label>
                            <textarea name="contraindications" class="form-control" rows="4"><?= htmlspecialchars($item['contraindications']) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-image me-2"></i>Practice Image</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($item['image']): ?>
                            <div class="mb-3 text-center">
                                <img src="<?= SITE_URL ?>/uploads/practice/<?= $item['image'] ?>" 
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
                        <h5 class="mb-0"><i class="fas fa-video me-2"></i>Video Tutorial</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Video URL</label>
                            <input type="url" name="video_url" class="form-control" 
                                   value="<?= htmlspecialchars($item['video_url']) ?>"
                                   placeholder="https://youtube.com/watch?v=...">
                            <small class="text-muted">YouTube or Vimeo link (optional)</small>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm bg-info text-white">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2"><i class="fas fa-chart-line me-2"></i>Item Stats</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Views:</span>
                            <strong><?= number_format($item['view_count']) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Created:</span>
                            <strong><?= date('M d, Y', strtotime($item['created_at'])) ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="practice-library.php" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" name="update_item" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Update Practice Item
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
