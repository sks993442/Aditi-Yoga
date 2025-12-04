<?php
require_once 'config/config.php';

// Get filters
$category = $_GET['category'] ?? '';
$level = $_GET['level'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'latest';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = ITEMS_PER_PAGE;
$offset = ($page - 1) * $perPage;

// Build query
$db = Database::getInstance()->getConnection();
$where = ["c.status = 'active'"];
$params = [];

if ($category) {
    $where[] = "cat.slug = ?";
    $params[] = $category;
}

if ($level) {
    $where[] = "c.level = ?";
    $params[] = $level;
}

if ($search) {
    $where[] = "(c.title LIKE ? OR c.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$whereClause = implode(' AND ', $where);

// Get total count
$countStmt = $db->prepare("SELECT COUNT(*) FROM courses c LEFT JOIN categories cat ON c.category_id = cat.id WHERE $whereClause");
$countStmt->execute($params);
$totalCourses = $countStmt->fetchColumn();
$totalPages = ceil($totalCourses / $perPage);

// Sort options
$orderBy = match($sort) {
    'price-low' => 'c.price ASC',
    'price-high' => 'c.price DESC',
    'popular' => 'c.enrollments DESC',
    'rating' => 'c.rating DESC',
    default => 'c.created_at DESC'
};

// Fetch courses
$stmt = $db->prepare("
    SELECT c.*, cat.name as category_name 
    FROM courses c 
    LEFT JOIN categories cat ON c.category_id = cat.id 
    WHERE $whereClause 
    ORDER BY $orderBy 
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$courses = $stmt->fetchAll();

// Fetch categories for filter
$categoriesStmt = $db->query("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
$categories = $categoriesStmt->fetchAll();

$pageTitle = 'All Courses - ' . SITE_NAME;
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="display-5 fw-bold mb-2">Explore Courses</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
                        <li class="breadcrumb-item active">Courses</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Courses Section -->
<section class="courses-listing py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="filters-sidebar">
                    <!-- Search -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Search</h5>
                            <form method="GET" action="">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="search" 
                                           placeholder="Search courses..." value="<?= htmlspecialchars($search) ?>">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Category</h5>
                            <div class="list-group list-group-flush">
                                <a href="courses.php" class="list-group-item list-group-item-action border-0 <?= empty($category) ? 'active' : '' ?>">
                                    All Categories
                                </a>
                                <?php foreach ($categories as $cat): ?>
                                <a href="?category=<?= $cat['slug'] ?>" 
                                   class="list-group-item list-group-item-action border-0 <?= $category === $cat['slug'] ? 'active' : '' ?>">
                                    <?= htmlspecialchars($cat['name']) ?>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Level Filter -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Level</h5>
                            <div class="list-group list-group-flush">
                                <a href="?<?= http_build_query(array_merge($_GET, ['level' => ''])) ?>" 
                                   class="list-group-item list-group-item-action border-0 <?= empty($level) ? 'active' : '' ?>">
                                    All Levels
                                </a>
                                <a href="?<?= http_build_query(array_merge($_GET, ['level' => 'beginner'])) ?>" 
                                   class="list-group-item list-group-item-action border-0 <?= $level === 'beginner' ? 'active' : '' ?>">
                                    Beginner
                                </a>
                                <a href="?<?= http_build_query(array_merge($_GET, ['level' => 'intermediate'])) ?>" 
                                   class="list-group-item list-group-item-action border-0 <?= $level === 'intermediate' ? 'active' : '' ?>">
                                    Intermediate
                                </a>
                                <a href="?<?= http_build_query(array_merge($_GET, ['level' => 'advanced'])) ?>" 
                                   class="list-group-item list-group-item-action border-0 <?= $level === 'advanced' ? 'active' : '' ?>">
                                    Advanced
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Courses Grid -->
            <div class="col-lg-9 col-md-8">
                <!-- Sort and Results Info -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <p class="mb-0 text-muted">
                            Showing <?= count($courses) ?> of <?= $totalCourses ?> courses
                        </p>
                    </div>
                    <div>
                        <select class="form-select" onchange="window.location.href='?<?= http_build_query(array_merge($_GET, ['sort' => ''])) ?>' + this.value">
                            <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Latest</option>
                            <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Most Popular</option>
                            <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Highest Rated</option>
                            <option value="price-low" <?= $sort === 'price-low' ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="price-high" <?= $sort === 'price-high' ? 'selected' : '' ?>>Price: High to Low</option>
                        </select>
                    </div>
                </div>
                
                <!-- Courses Grid -->
                <div class="row g-4 courses-container">
                    <?php if (empty($courses)): ?>
                        <div class="col-12">
                            <div class="empty-state text-center py-5">
                                <i class="fas fa-book fa-4x text-muted mb-3"></i>
                                <h4>No courses found</h4>
                                <p class="text-muted">Try adjusting your filters or search terms</p>
                                <a href="courses.php" class="btn btn-primary">Clear Filters</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($courses as $course): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-card card h-100 shadow-sm border-0">
                                <div class="course-thumbnail position-relative">
                                    <img src="<?= UPLOAD_URL ?>/courses/<?= $course['thumbnail'] ?? 'default-course.jpg' ?>" 
                                         class="card-img-top" alt="<?= htmlspecialchars($course['title']) ?>"
                                         onerror="this.src='<?= ASSETS_URL ?>/images/default-course.jpg'">
                                    <?php if ($course['is_free']): ?>
                                        <span class="badge bg-success position-absolute top-0 end-0 m-3">FREE</span>
                                    <?php elseif ($course['discount_price']): ?>
                                        <span class="badge bg-danger position-absolute top-0 end-0 m-3">
                                            <?= round((($course['price'] - $course['discount_price']) / $course['price']) * 100) ?>% OFF
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="mb-2">
                                        <span class="badge bg-primary-subtle text-primary"><?= htmlspecialchars($course['category_name'] ?? 'General') ?></span>
                                        <span class="badge bg-secondary-subtle text-secondary"><?= ucfirst($course['level']) ?></span>
                                    </div>
                                    <h5 class="card-title fw-bold mb-2">
                                        <a href="course-details.php?slug=<?= $course['slug'] ?>" class="text-decoration-none text-dark">
                                            <?= htmlspecialchars($course['title']) ?>
                                        </a>
                                    </h5>
                                    <p class="card-text text-muted small mb-3">
                                        <?= htmlspecialchars(substr($course['short_description'] ?? '', 0, 100)) ?>...
                                    </p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div class="rating">
                                                <?php 
                                                $rating = $course['rating'] ?? 0;
                                                for ($i = 1; $i <= 5; $i++): 
                                                ?>
                                                    <i class="fas fa-star <?= $i <= $rating ? 'text-warning' : 'text-muted' ?>"></i>
                                                <?php endfor; ?>
                                                <small class="text-muted ms-1">(<?= $course['total_reviews'] ?? 0 ?>)</small>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price">
                                                <?php if ($course['is_free']): ?>
                                                    <span class="h5 mb-0 text-success fw-bold">FREE</span>
                                                <?php else: ?>
                                                    <?php if ($course['discount_price']): ?>
                                                        <span class="h5 mb-0 fw-bold"><?= formatPrice($course['discount_price']) ?></span>
                                                        <small class="text-muted text-decoration-line-through ms-2"><?= formatPrice($course['price']) ?></small>
                                                    <?php else: ?>
                                                        <span class="h5 mb-0 fw-bold"><?= formatPrice($course['price']) ?></span>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                            <a href="course-details.php?slug=<?= $course['slug'] ?>" class="btn btn-primary btn-sm">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <nav aria-label="Courses pagination" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == 1 || $i == $totalPages || abs($i - $page) <= 2): ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                            <?php elseif (abs($i - $page) == 3): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
