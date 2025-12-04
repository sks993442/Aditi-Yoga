<?php
require_once 'config/config.php';
require_once 'includes/auth.php';

$db = Database::getInstance()->getConnection();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 9;
$offset = ($page - 1) * $perPage;

// Category filter
$categoryFilter = $_GET['category'] ?? '';
$searchQuery = $_GET['search'] ?? '';

$where = ["blog_posts.status = 'published'"];
$params = [];

if ($categoryFilter) {
    $where[] = "blog_posts.category = ?";
    $params[] = $categoryFilter;
}

if ($searchQuery) {
    $where[] = "(blog_posts.title LIKE ? OR blog_posts.content LIKE ? OR blog_posts.excerpt LIKE ?)";
    $searchTerm = "%$searchQuery%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$whereClause = 'WHERE ' . implode(' AND ', $where);

// Get total count for pagination
$countStmt = $db->prepare("SELECT COUNT(*) FROM blog_posts $whereClause");
$countStmt->execute($params);
$totalPosts = $countStmt->fetchColumn();
$totalPages = ceil($totalPosts / $perPage);

// Get blog posts
$stmt = $db->prepare("
    SELECT bp.*, u.name as author_name
    FROM blog_posts bp
    LEFT JOIN users u ON bp.author_id = u.id
    $whereClause
    ORDER BY bp.published_at DESC, bp.created_at DESC
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$posts = $stmt->fetchAll();

// Get categories for filter
$categories = $db->query("
    SELECT DISTINCT category 
    FROM blog_posts 
    WHERE status = 'published' AND category IS NOT NULL AND category != ''
    ORDER BY category
")->fetchAll(PDO::FETCH_COLUMN);

// Get recent posts for sidebar
$recentPosts = $db->query("
    SELECT id, title, published_at, featured_image
    FROM blog_posts
    WHERE status = 'published'
    ORDER BY published_at DESC, created_at DESC
    LIMIT 5
")->fetchAll();

$pageTitle = 'Blog - ' . SITE_NAME;
$metaDescription = 'Read the latest articles about yoga, wellness, meditation, and healthy living from Aditi Yoga.';
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-blog me-3"></i>Our Blog
                </h1>
                <p class="lead mb-0">
                    Insights, tips, and inspiration for your yoga journey
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Blog Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Search & Filter -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search articles..." 
                                       value="<?= htmlspecialchars($searchQuery) ?>">
                            </div>
                            <div class="col-md-4">
                                <select name="category" class="form-select">
                                    <option value="">All Categories</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= htmlspecialchars($cat) ?>" 
                                                <?= $categoryFilter === $cat ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <?php if (empty($posts)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                        <h3>No posts found</h3>
                        <p class="text-muted">Try adjusting your search or filter criteria.</p>
                        <a href="blog.php" class="btn btn-primary">View All Posts</a>
                    </div>
                <?php else: ?>
                    <!-- Blog Posts Grid -->
                    <div class="row g-4">
                        <?php foreach ($posts as $post): ?>
                            <div class="col-md-6">
                                <article class="card border-0 shadow-sm h-100 hover-lift">
                                    <?php if ($post['featured_image']): ?>
                                        <img src="<?= SITE_URL ?>/uploads/blog/<?= $post['featured_image'] ?>" 
                                             class="card-img-top" 
                                             alt="<?= htmlspecialchars($post['title']) ?>"
                                             style="height: 200px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                             style="height: 200px;">
                                            <i class="fas fa-image fa-3x text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="card-body">
                                        <?php if ($post['category']): ?>
                                            <span class="badge bg-primary mb-2">
                                                <?= htmlspecialchars($post['category']) ?>
                                            </span>
                                        <?php endif; ?>
                                        
                                        <h5 class="card-title">
                                            <a href="blog-post.php?slug=<?= $post['slug'] ?>" 
                                               class="text-decoration-none text-dark">
                                                <?= htmlspecialchars($post['title']) ?>
                                            </a>
                                        </h5>
                                        
                                        <p class="card-text text-muted small">
                                            <?php if ($post['excerpt']): ?>
                                                <?= htmlspecialchars(substr($post['excerpt'], 0, 120)) ?>...
                                            <?php else: ?>
                                                <?= htmlspecialchars(substr(strip_tags($post['content']), 0, 120)) ?>...
                                            <?php endif; ?>
                                        </p>
                                        
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <small class="text-muted">
                                                <i class="fas fa-user me-1"></i>
                                                <?= htmlspecialchars($post['author_name']) ?>
                                            </small>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                <?= date('M d, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?>
                                            </small>
                                        </div>
                                        
                                        <a href="blog-post.php?slug=<?= $post['slug'] ?>" 
                                           class="btn btn-outline-primary btn-sm mt-3">
                                            Read More <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <nav aria-label="Blog pagination" class="mt-5">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $page - 1 ?><?= $categoryFilter ? '&category=' . urlencode($categoryFilter) : '' ?><?= $searchQuery ? '&search=' . urlencode($searchQuery) : '' ?>">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <?php if ($i == 1 || $i == $totalPages || abs($i - $page) <= 2): ?>
                                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                            <a class="page-link" href="?page=<?= $i ?><?= $categoryFilter ? '&category=' . urlencode($categoryFilter) : '' ?><?= $searchQuery ? '&search=' . urlencode($searchQuery) : '' ?>">
                                                <?= $i ?>
                                            </a>
                                        </li>
                                    <?php elseif (abs($i - $page) == 3): ?>
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                
                                <?php if ($page < $totalPages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $page + 1 ?><?= $categoryFilter ? '&category=' . urlencode($categoryFilter) : '' ?><?= $searchQuery ? '&search=' . urlencode($searchQuery) : '' ?>">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Recent Posts -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recent Posts</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($recentPosts as $recent): ?>
                            <div class="d-flex mb-3 pb-3 border-bottom">
                                <?php if ($recent['featured_image']): ?>
                                    <img src="<?= SITE_URL ?>/uploads/blog/<?= $recent['featured_image'] ?>" 
                                         class="rounded me-3" 
                                         style="width: 60px; height: 60px; object-fit: cover;"
                                         alt="<?= htmlspecialchars($recent['title']) ?>">
                                <?php endif; ?>
                                <div class="flex-grow-1">
                                    <a href="blog-post.php?slug=<?= $recent['slug'] ?>" 
                                       class="text-decoration-none text-dark">
                                        <h6 class="mb-1"><?= htmlspecialchars(substr($recent['title'], 0, 50)) ?><?= strlen($recent['title']) > 50 ? '...' : '' ?></h6>
                                    </a>
                                    <small class="text-muted">
                                        <?= date('M d, Y', strtotime($recent['published_at'])) ?>
                                    </small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Categories -->
                <?php if (!empty($categories)): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="fas fa-folder me-2"></i>Categories</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($categories as $cat): ?>
                                    <a href="?category=<?= urlencode($cat) ?>" 
                                       class="badge bg-light text-dark text-decoration-none">
                                        <?= htmlspecialchars($cat) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Newsletter -->
                <div class="card border-0 shadow-sm bg-primary text-white">
                    <div class="card-body">
                        <h5 class="mb-3"><i class="fas fa-envelope me-2"></i>Newsletter</h5>
                        <p class="small mb-3">Subscribe to get the latest articles delivered to your inbox.</p>
                        <form>
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Your email address" required>
                            </div>
                            <button type="submit" class="btn btn-light w-100">Subscribe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.hover-lift {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
}
</style>

<?php include 'includes/footer.php'; ?>
