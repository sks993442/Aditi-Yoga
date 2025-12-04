<?php
$pageTitle = 'Blog Management - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $postId = $_POST['post_id'] ?? 0;
    
    switch ($_POST['action']) {
        case 'toggle_status':
            $stmt = $db->prepare("UPDATE blog_posts SET status = IF(status = 'published', 'draft', 'published') WHERE id = ?");
            $stmt->execute([$postId]);
            $_SESSION['success_message'] = 'Post status updated';
            break;
            
        case 'delete':
            $stmt = $db->prepare("DELETE FROM blog_posts WHERE id = ?");
            $stmt->execute([$postId]);
            $_SESSION['success_message'] = 'Post deleted successfully';
            break;
    }
    redirect('/admin/blog.php');
}

// Pagination and filters
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$statusFilter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

$where = [];
$params = [];

if ($statusFilter) {
    $where[] = "status = ?";
    $params[] = $statusFilter;
}

if ($search) {
    $where[] = "(title LIKE ? OR content LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Get posts
$stmt = $db->prepare("
    SELECT bp.*, u.name as author_name,
           (SELECT COUNT(*) FROM blog_comments WHERE post_id = bp.id) as comment_count
    FROM blog_posts bp
    LEFT JOIN users u ON bp.author_id = u.id
    $whereClause
    ORDER BY bp.created_at DESC
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$posts = $stmt->fetchAll();

// Statistics
$stats = [
    'total' => $db->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn(),
    'published' => $db->query("SELECT COUNT(*) FROM blog_posts WHERE status = 'published'")->fetchColumn(),
    'draft' => $db->query("SELECT COUNT(*) FROM blog_posts WHERE status = 'draft'")->fetchColumn(),
    'comments' => $db->query("SELECT COUNT(*) FROM blog_comments")->fetchColumn(),
];

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-blog me-2"></i>Blog Management</h2>
            <p class="text-muted mb-0">Manage blog posts and articles</p>
        </div>
        <a href="blog-add.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Post
        </a>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $_SESSION['success_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Posts</p>
                            <h4 class="mb-0"><?= number_format($stats['total']) ?></h4>
                        </div>
                        <div class="text-primary"><i class="fas fa-blog fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Published</p>
                            <h4 class="mb-0"><?= number_format($stats['published']) ?></h4>
                        </div>
                        <div class="text-success"><i class="fas fa-check-circle fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Drafts</p>
                            <h4 class="mb-0"><?= number_format($stats['draft']) ?></h4>
                        </div>
                        <div class="text-warning"><i class="fas fa-file-alt fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Comments</p>
                            <h4 class="mb-0"><?= number_format($stats['comments']) ?></h4>
                        </div>
                        <div class="text-info"><i class="fas fa-comments fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search posts..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="published" <?= $statusFilter === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary me-2"><i class="fas fa-search me-1"></i>Filter</button>
                    <a href="blog.php" class="btn btn-secondary"><i class="fas fa-redo me-1"></i>Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Posts Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Views</th>
                            <th>Comments</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post): ?>
                        <tr>
                            <td><?= $post['id'] ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($post['title']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars(substr(strip_tags($post['content']), 0, 50)) ?>...</small>
                            </td>
                            <td><?= htmlspecialchars($post['author_name']) ?></td>
                            <td><span class="badge bg-info"><?= htmlspecialchars($post['category']) ?></span></td>
                            <td><?= number_format($post['view_count']) ?></td>
                            <td><?= $post['comment_count'] ?></td>
                            <td>
                                <span class="badge bg-<?= $post['status'] === 'published' ? 'success' : 'warning' ?>">
                                    <?= ucfirst($post['status']) ?>
                                </span>
                            </td>
                            <td>
                                <div><?= date('M d, Y', strtotime($post['created_at'])) ?></div>
                                <small class="text-muted"><?= date('h:i A', strtotime($post['created_at'])) ?></small>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="blog-edit.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="toggleStatus(<?= $post['id'] ?>)" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-toggle-on"></i>
                                    </button>
                                    <button onclick="deletePost(<?= $post['id'] ?>)" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function toggleStatus(id) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="action" value="toggle_status">
        <input type="hidden" name="post_id" value="${id}">
    `;
    document.body.appendChild(form);
    form.submit();
}

function deletePost(id) {
    if (confirm('Delete this post?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="post_id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include 'includes/admin-footer.php'; ?>
