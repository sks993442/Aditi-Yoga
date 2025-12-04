<?php
require_once '../config/config.php';
require_once '../includes/auth.php';

// Check if user is admin
if (!isAdmin()) {
    redirect('/login.php');
}

define('ADMIN_AREA', true);

$db = Database::getInstance()->getConnection();

// Handle logo upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['logo_file'])) {
    $uploadResult = handleLogoUpload($_FILES['logo_file'], $_POST);
    if ($uploadResult['success']) {
        $successMessage = $uploadResult['message'];
    } else {
        $errorMessage = $uploadResult['message'];
    }
}

// Handle logo activation/deactivation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'activate_logo' && isset($_POST['logo_id'])) {
        activateLogo($_POST['logo_id'], $_POST['logo_type']);
        $successMessage = 'Logo activated successfully!';
    } elseif ($_POST['action'] === 'deactivate_logo' && isset($_POST['logo_id'])) {
        deactivateLogo($_POST['logo_id']);
        $successMessage = 'Logo deactivated successfully!';
    } elseif ($_POST['action'] === 'delete_logo' && isset($_POST['logo_id'])) {
        deleteLogo($_POST['logo_id']);
        $successMessage = 'Logo deleted successfully!';
    }
}

// Get all logos
$stmt = $db->query("
    SELECT l.*, u.name as uploader_name
    FROM logos l
    LEFT JOIN users u ON l.uploaded_by = u.id
    ORDER BY l.uploaded_at DESC
");
$logos = $stmt->fetchAll();

// Get current logo settings
$stmt = $db->prepare("
    SELECT ls.*, l.filename, l.original_name
    FROM logo_settings ls
    LEFT JOIN logos l ON ls.logo_id = l.id
    ORDER BY ls.setting_key
");
$stmt->execute();
$currentLogos = $stmt->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_UNIQUE);

$pageTitle = 'Logo Management - Admin Panel';
include 'includes/admin-header.php';

// Helper functions
function handleLogoUpload($file, $postData) {
    global $db;

    // Validate file
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error'];
    }

    // Check file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, WebP, and SVG files are allowed.'];
    }

    // Check file size (max 2MB)
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['success' => false, 'message' => 'File too large. Maximum size is 2MB.'];
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'logo_' . time() . '_' . uniqid() . '.' . $extension;
    $uploadPath = '../uploads/logos/' . $filename;

    // Create directory if it doesn't exist
    $uploadDir = dirname($uploadPath);
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return ['success' => false, 'message' => 'Failed to save file'];
    }

    // Get image dimensions if possible
    $width = $height = null;
    if (function_exists('getimagesize')) {
        $imageInfo = getimagesize($uploadPath);
        if ($imageInfo) {
            $width = $imageInfo[0];
            $height = $imageInfo[1];
        }
    }

    // Save to database
    $stmt = $db->prepare("
        INSERT INTO logos (name, filename, original_name, type, size, mime_type, width, height, uploaded_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $logoName = $postData['logo_name'] ?: pathinfo($file['name'], PATHINFO_FILENAME);
    $logoType = $postData['logo_type'] ?: 'other';

    $stmt->execute([
        $logoName,
        $filename,
        $file['name'],
        $logoType,
        $file['size'],
        $file['type'],
        $width,
        $height,
        $_SESSION['user_id'] ?? null
    ]);

    return ['success' => true, 'message' => 'Logo uploaded successfully!'];
}

function activateLogo($logoId, $logoType) {
    global $db;

    // Deactivate current logo of this type
    $stmt = $db->prepare("UPDATE logos SET is_active = 0 WHERE type = ?");
    $stmt->execute([$logoType]);

    // Activate new logo
    $stmt = $db->prepare("UPDATE logos SET is_active = 1 WHERE id = ?");
    $stmt->execute([$logoId]);

    // Update logo settings
    $stmt = $db->prepare("
        INSERT INTO logo_settings (setting_key, logo_id, updated_by)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE logo_id = VALUES(logo_id), updated_by = VALUES(updated_by)
    ");
    $stmt->execute([$logoType . '_logo', $logoId, $_SESSION['user_id'] ?? null]);
}

function deactivateLogo($logoId) {
    global $db;

    // Deactivate logo
    $stmt = $db->prepare("UPDATE logos SET is_active = 0 WHERE id = ?");
    $stmt->execute([$logoId]);

    // Remove from settings
    $stmt = $db->prepare("
        UPDATE logo_settings
        SET logo_id = NULL
        WHERE logo_id = ?
    ");
    $stmt->execute([$logoId]);
}

function deleteLogo($logoId) {
    global $db;

    // Get logo info
    $stmt = $db->prepare("SELECT filename FROM logos WHERE id = ?");
    $stmt->execute([$logoId]);
    $logo = $stmt->fetch();

    if ($logo) {
        // Delete file
        $filePath = '../uploads/logos/' . $logo['filename'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Delete from database
        $stmt = $db->prepare("DELETE FROM logos WHERE id = ?");
        $stmt->execute([$logoId]);

        // Remove from settings
        $stmt = $db->prepare("
            UPDATE logo_settings
            SET logo_id = NULL
            WHERE logo_id = ?
        ");
        $stmt->execute([$logoId]);
    }
}

function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5 fw-bold">Logo Management</h1>
        <p class="text-muted">Upload and manage website logos and branding assets</p>
    </div>
</div>

<?php if (isset($successMessage)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        <?= htmlspecialchars($successMessage) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($errorMessage)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <?= htmlspecialchars($errorMessage) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Current Logo Settings -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Current Logo Settings</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <?php
                    $logoTypes = [
                        'site_logo' => 'Site Logo (Header)',
                        'footer_logo' => 'Footer Logo',
                        'favicon' => 'Favicon',
                        'mobile_logo' => 'Mobile Logo',
                        'email_logo' => 'Email Logo'
                    ];

                    foreach ($logoTypes as $key => $label):
                        $currentLogo = $currentLogos[$key] ?? null;
                    ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6 class="fw-bold mb-3"><?= htmlspecialchars($label) ?></h6>
                                <?php if ($currentLogo && $currentLogo['filename']): ?>
                                    <div class="text-center mb-3">
                                        <img src="<?= UPLOAD_URL ?>/logos/<?= htmlspecialchars($currentLogo['filename']) ?>"
                                             alt="<?= htmlspecialchars($label) ?>"
                                             class="img-fluid rounded shadow-sm"
                                             style="max-height: 80px; max-width: 100%;">
                                    </div>
                                    <p class="small text-muted mb-2">
                                        <strong>File:</strong> <?= htmlspecialchars($currentLogo['original_name']) ?>
                                    </p>
                                    <div class="d-flex gap-2">
                                        <span class="badge bg-success">Active</span>
                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="deactivateLogo(<?= $currentLogo['logo_id'] ?>)">
                                            <i class="fas fa-times"></i> Remove
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-image fa-3x mb-3"></i>
                                        <p>No logo set</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Upload New Logo -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Upload New Logo</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="logo_name" class="form-label">Logo Name</label>
                        <input type="text" class="form-control" id="logo_name" name="logo_name"
                               placeholder="e.g., Main Logo, Footer Logo" required>
                    </div>

                    <div class="mb-3">
                        <label for="logo_type" class="form-label">Logo Type</label>
                        <select class="form-select" id="logo_type" name="logo_type" required>
                            <option value="header">Header Logo</option>
                            <option value="footer">Footer Logo</option>
                            <option value="favicon">Favicon</option>
                            <option value="mobile">Mobile Logo</option>
                            <option value="email">Email Logo</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="logo_file" class="form-label">Logo File</label>
                        <input type="file" class="form-control" id="logo_file" name="logo_file"
                               accept="image/*" required>
                        <div class="form-text">
                            Supported formats: JPG, PNG, GIF, WebP, SVG. Max size: 2MB
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-upload me-2"></i>Upload Logo
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Logo Library -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Logo Library</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($logos)): ?>
                    <div class="row g-3">
                        <?php foreach ($logos as $logo): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border">
                                    <div class="card-body text-center p-3">
                                        <img src="<?= UPLOAD_URL ?>/logos/<?= htmlspecialchars($logo['filename']) ?>"
                                             alt="<?= htmlspecialchars($logo['name']) ?>"
                                             class="img-fluid rounded mb-3"
                                             style="max-height: 100px; max-width: 100%;">

                                        <h6 class="card-title mb-2">
                                            <?= htmlspecialchars($logo['name']) ?>
                                            <?php if ($logo['is_active']): ?>
                                                <span class="badge bg-success ms-1">Active</span>
                                            <?php endif; ?>
                                        </h6>

                                        <div class="small text-muted mb-3">
                                            <div>Type: <?= ucfirst(htmlspecialchars($logo['type'])) ?></div>
                                            <div>Size: <?= formatFileSize($logo['size']) ?></div>
                                            <?php if ($logo['width'] && $logo['height']): ?>
                                                <div>Dimensions: <?= $logo['width'] ?>x<?= $logo['height'] ?>px</div>
                                            <?php endif; ?>
                                            <div>Uploaded: <?= date('M d, Y', strtotime($logo['uploaded_at'])) ?></div>
                                            <?php if ($logo['uploader_name']): ?>
                                                <div>By: <?= htmlspecialchars($logo['uploader_name']) ?></div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="d-flex gap-1">
                                            <?php if (!$logo['is_active']): ?>
                                                <button class="btn btn-sm btn-success"
                                                        onclick="activateLogo(<?= $logo['id'] ?>, '<?= $logo['type'] ?>')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            <?php endif; ?>

                                            <button class="btn btn-sm btn-outline-danger"
                                                    onclick="deleteLogo(<?= $logo['id'] ?>, '<?= htmlspecialchars($logo['name']) ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-image fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">No logos uploaded yet</h5>
                        <p class="text-muted">Upload your first logo using the form on the left.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Logo Preview Modal -->
<div class="modal fade" id="logoPreviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Logo Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="previewImage" src="" alt="Logo Preview" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<script>
// Preview logo on click
document.addEventListener('DOMContentLoaded', function() {
    // Add click handlers for logo preview
    document.querySelectorAll('.card img').forEach(img => {
        img.addEventListener('click', function() {
            const modal = new bootstrap.Modal(document.getElementById('logoPreviewModal'));
            document.getElementById('previewImage').src = this.src;
            modal.show();
        });
    });
});

// Logo management functions
function activateLogo(logoId, logoType) {
    if (confirm('Are you sure you want to activate this logo? It will replace the current active logo of this type.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="activate_logo">
            <input type="hidden" name="logo_id" value="${logoId}">
            <input type="hidden" name="logo_type" value="${logoType}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function deactivateLogo(logoId) {
    if (confirm('Are you sure you want to deactivate this logo?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="deactivate_logo">
            <input type="hidden" name="logo_id" value="${logoId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function deleteLogo(logoId, logoName) {
    if (confirm(`Are you sure you want to delete "${logoName}"? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete_logo">
            <input type="hidden" name="logo_id" value="${logoId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include 'includes/admin-footer.php'; ?>
