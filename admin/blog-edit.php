<?php
$pageTitle = 'Edit Blog Post - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();
$postId = $_GET['id'] ?? 0;

// Get post data
$stmt = $db->prepare("SELECT * FROM blog_posts WHERE id = ?");
$stmt->execute([$postId]);
$post = $stmt->fetch();

if (!$post) {
    $_SESSION['error_message'] = 'Blog post not found!';
    redirect('/admin/blog.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_post'])) {
    try {
        $title = trim($_POST['title']);
        $slug = strtolower(str_replace(' ', '-', preg_replace('/[^A-Za-z0-9\s-]/', '', $title)));
        $content = trim($_POST['content']);
        $excerpt = trim($_POST['excerpt']);
        $category = trim($_POST['category']);
        $tags = trim($_POST['tags']);
        $status = $_POST['status'];
        
        // Handle featured image upload
        $featured_image = $post['featured_image'];
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/blog/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                // Delete old image
                if ($featured_image && file_exists($uploadDir . $featured_image)) {
                    unlink($uploadDir . $featured_image);
                }
                
                $featured_image = uniqid() . '_' . time() . '.' . $fileExtension;
                move_uploaded_file($_FILES['featured_image']['tmp_name'], $uploadDir . $featured_image);
            }
        }
        
        // Update published_at if status changed to published
        $published_at = $post['published_at'];
        if ($status === 'published' && $post['status'] !== 'published') {
            $published_at = date('Y-m-d H:i:s');
        }
        
        // Update post
        $stmt = $db->prepare("
            UPDATE blog_posts SET
                title = ?, slug = ?, content = ?, excerpt = ?,
                featured_image = ?, category = ?, tags = ?,
                status = ?, published_at = ?, updated_at = NOW()
            WHERE id = ?
        ");
        
        $stmt->execute([
            $title, $slug, $content, $excerpt,
            $featured_image, $category, $tags,
            $status, $published_at, $postId
        ]);
        
        $_SESSION['success_message'] = 'Blog post updated successfully!';
        redirect('/admin/blog.php');
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error updating post: ' . $e->getMessage();
    }
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-edit me-2"></i>Edit Blog Post</h2>
            <p class="text-muted mb-0">Update blog post information</p>
        </div>
        <a href="blog.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Blog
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
                        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Post Content</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required 
                                   value="<?= htmlspecialchars($post['title']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Excerpt</label>
                            <textarea name="excerpt" class="form-control" rows="3"><?= htmlspecialchars($post['excerpt']) ?></textarea>
                            <small class="text-muted">Short description shown in post listings</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Content <span class="text-danger">*</span></label>
                            <textarea name="content" id="content" class="form-control" rows="15" required><?= htmlspecialchars($post['content']) ?></textarea>
                            <small class="text-muted">Full post content (supports HTML)</small>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-tags me-2"></i>Categories & Tags</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" 
                                   value="<?= htmlspecialchars($post['category']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tags</label>
                            <input type="text" name="tags" class="form-control" 
                                   value="<?= htmlspecialchars($post['tags']) ?>">
                            <small class="text-muted">Comma-separated tags</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Publishing</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                                <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                                <option value="archived" <?= $post['status'] === 'archived' ? 'selected' : '' ?>>Archived</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-image me-2"></i>Featured Image</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($post['featured_image']): ?>
                            <div class="mb-3 text-center">
                                <img src="<?= SITE_URL ?>/uploads/blog/<?= $post['featured_image'] ?>" 
                                     alt="Current image" class="img-fluid rounded" style="max-height: 200px;">
                                <p class="small text-muted mt-2">Current featured image</p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label class="form-label">Upload New Image</label>
                            <input type="file" name="featured_image" class="form-control" accept="image/*" 
                                   onchange="previewImage(event)">
                            <small class="text-muted">Leave empty to keep current image</small>
                        </div>
                        
                        <div id="imagePreview" class="text-center" style="display: none;">
                            <img id="preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm bg-info text-white">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2"><i class="fas fa-chart-line me-2"></i>Post Stats</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Views:</span>
                            <strong><?= number_format($post['view_count']) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Created:</span>
                            <strong><?= date('M d, Y', strtotime($post['created_at'])) ?></strong>
                        </div>
                        <?php if ($post['published_at']): ?>
                        <div class="d-flex justify-content-between">
                            <span>Published:</span>
                            <strong><?= date('M d, Y', strtotime($post['published_at'])) ?></strong>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="blog.php" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" name="update_post" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Update Post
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
