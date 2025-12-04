<?php
$pageTitle = 'Add New Blog Post - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_post'])) {
    try {
        // Get form data
        $title = trim($_POST['title']);
        $slug = strtolower(str_replace(' ', '-', preg_replace('/[^A-Za-z0-9\s-]/', '', $title)));
        $content = trim($_POST['content']);
        $excerpt = trim($_POST['excerpt']);
        $category = trim($_POST['category']);
        $tags = trim($_POST['tags']);
        $status = $_POST['status'];
        $author_id = $_SESSION['user_id'];
        
        // Handle featured image upload
        $featured_image = '';
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/blog/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                $featured_image = uniqid() . '_' . time() . '.' . $fileExtension;
                move_uploaded_file($_FILES['featured_image']['tmp_name'], $uploadDir . $featured_image);
            }
        }
        
        // Set published_at if status is published
        $published_at = ($status === 'published') ? date('Y-m-d H:i:s') : null;
        
        // Insert post
        $stmt = $db->prepare("
            INSERT INTO blog_posts (
                title, slug, content, excerpt, featured_image,
                category, tags, author_id, status, published_at, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        
        $stmt->execute([
            $title, $slug, $content, $excerpt, $featured_image,
            $category, $tags, $author_id, $status, $published_at
        ]);
        
        $_SESSION['success_message'] = 'Blog post added successfully!';
        redirect('/admin/blog.php');
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error adding post: ' . $e->getMessage();
    }
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-plus-circle me-2"></i>Add New Blog Post</h2>
            <p class="text-muted mb-0">Create a new blog post or article</p>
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

    <form method="POST" enctype="multipart/form-data" id="blogForm">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Post Content</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required 
                                   placeholder="Enter post title...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Excerpt</label>
                            <textarea name="excerpt" class="form-control" rows="3"
                                      placeholder="Brief summary of the post (optional)"></textarea>
                            <small class="text-muted">Short description shown in post listings</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Content <span class="text-danger">*</span></label>
                            <textarea name="content" id="content" class="form-control" rows="15" required
                                      placeholder="Write your post content here..."></textarea>
                            <small class="text-muted">Full post content (supports HTML)</small>
                        </div>
                    </div>
                </div>

                <!-- SEO & Meta -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-tags me-2"></i>Categories & Tags</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" 
                                   placeholder="e.g., Yoga Tips, Wellness, Meditation">
                            <small class="text-muted">Main category for this post</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tags</label>
                            <input type="text" name="tags" class="form-control" 
                                   placeholder="e.g., yoga, health, mindfulness">
                            <small class="text-muted">Comma-separated tags</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Publishing Options -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Publishing</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="draft">Draft (Not visible)</option>
                                <option value="published">Published (Visible)</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Featured Image -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-image me-2"></i>Featured Image</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Upload Image</label>
                            <input type="file" name="featured_image" class="form-control" accept="image/*" 
                                   onchange="previewImage(event)">
                            <small class="text-muted">Recommended: 1200x630px</small>
                        </div>
                        <div id="imagePreview" class="text-center" style="display: none;">
                            <img id="preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                        </div>
                    </div>
                </div>

                <!-- Quick Tips -->
                <div class="card border-0 shadow-sm bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="fas fa-lightbulb text-warning me-2"></i>Writing Tips</h6>
                        <ul class="small mb-0">
                            <li class="mb-2">Use engaging headlines</li>
                            <li class="mb-2">Add relevant images</li>
                            <li class="mb-2">Break content into sections</li>
                            <li class="mb-2">Include actionable tips</li>
                            <li>Proofread before publishing</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="blog.php" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <div>
                        <button type="submit" name="add_post" class="btn btn-primary btn-lg">
                            <i class="fas fa-check me-2"></i>Create Post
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
document.getElementById('blogForm').addEventListener('submit', function(e) {
    const title = document.querySelector('input[name="title"]').value.trim();
    const content = document.querySelector('textarea[name="content"]').value.trim();
    
    if (!title) {
        e.preventDefault();
        alert('Please enter a post title!');
        return false;
    }
    
    if (!content) {
        e.preventDefault();
        alert('Please enter post content!');
        return false;
    }
});
</script>

<?php include 'includes/admin-footer.php'; ?>
