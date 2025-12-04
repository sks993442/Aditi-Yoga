<?php
require_once 'config/config.php';
require_once 'includes/auth.php';

$db = Database::getInstance()->getConnection();

// Get post slug from URL
$slug = $_GET['slug'] ?? '';

if (!$slug) {
    redirect('/blog.php');
}

// Get post data
$stmt = $db->prepare("
    SELECT bp.*, u.name as author_name
    FROM blog_posts bp
    LEFT JOIN users u ON bp.author_id = u.id
    WHERE bp.slug = ? AND bp.status = 'published'
");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    redirect('/blog.php');
}

// Update view count
$updateStmt = $db->prepare("UPDATE blog_posts SET view_count = view_count + 1 WHERE id = ?");
$updateStmt->execute([$post['id']]);

// Get related posts (same category)
$relatedPosts = [];
if ($post['category']) {
    $relatedStmt = $db->prepare("
        SELECT id, title, slug, featured_image, published_at
        FROM blog_posts
        WHERE category = ? AND id != ? AND status = 'published'
        ORDER BY published_at DESC
        LIMIT 3
    ");
    $relatedStmt->execute([$post['category'], $post['id']]);
    $relatedPosts = $relatedStmt->fetchAll();
}

$pageTitle = htmlspecialchars($post['title']) . ' - Blog - ' . SITE_NAME;
$metaDescription = $post['excerpt'] ? htmlspecialchars(substr($post['excerpt'], 0, 160)) : htmlspecialchars(substr(strip_tags($post['content']), 0, 160));
include 'includes/header.php';
?>

<!-- Blog Post -->
<article class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/blog.php">Blog</a></li>
                        <?php if ($post['category']): ?>
                            <li class="breadcrumb-item">
                                <a href="<?= SITE_URL ?>/blog.php?category=<?= urlencode($post['category']) ?>">
                                    <?= htmlspecialchars($post['category']) ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?= htmlspecialchars(substr($post['title'], 0, 30)) ?>...
                        </li>
                    </ol>
                </nav>

                <!-- Post Header -->
                <header class="mb-4">
                    <?php if ($post['category']): ?>
                        <span class="badge bg-primary mb-3"><?= htmlspecialchars($post['category']) ?></span>
                    <?php endif; ?>
                    
                    <h1 class="display-5 fw-bold mb-3"><?= htmlspecialchars($post['title']) ?></h1>
                    
                    <div class="d-flex align-items-center text-muted mb-4">
                        <div class="me-4">
                            <i class="fas fa-user me-2"></i>
                            <span><?= htmlspecialchars($post['author_name']) ?></span>
                        </div>
                        <div class="me-4">
                            <i class="fas fa-calendar me-2"></i>
                            <span><?= date('F d, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
                        </div>
                        <div>
                            <i class="fas fa-eye me-2"></i>
                            <span><?= number_format($post['view_count']) ?> views</span>
                        </div>
                    </div>

                    <!-- Featured Image -->
                    <?php if ($post['featured_image']): ?>
                        <img src="<?= SITE_URL ?>/uploads/blog/<?= $post['featured_image'] ?>" 
                             class="img-fluid rounded shadow-sm mb-4" 
                             alt="<?= htmlspecialchars($post['title']) ?>">
                    <?php endif; ?>
                </header>

                <!-- Post Content -->
                <div class="post-content mb-5">
                    <?php if ($post['excerpt']): ?>
                        <p class="lead text-muted mb-4"><?= htmlspecialchars($post['excerpt']) ?></p>
                    <?php endif; ?>
                    
                    <div class="content-body">
                        <?= nl2br($post['content']) ?>
                    </div>
                </div>

                <!-- Tags -->
                <?php if ($post['tags']): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Tags:</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <?php 
                            $tags = explode(',', $post['tags']);
                            foreach ($tags as $tag): 
                                $tag = trim($tag);
                                if ($tag):
                            ?>
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-tag me-1"></i><?= htmlspecialchars($tag) ?>
                                </span>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Share Buttons -->
                <div class="card border-0 shadow-sm mb-5">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Share this article:</h6>
                        <div class="d-flex gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(SITE_URL . '/blog-post.php?slug=' . $post['slug']) ?>" 
                               target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-facebook-f me-1"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?= urlencode(SITE_URL . '/blog-post.php?slug=' . $post['slug']) ?>&text=<?= urlencode($post['title']) ?>" 
                               target="_blank" class="btn btn-outline-info btn-sm">
                                <i class="fab fa-twitter me-1"></i> Twitter
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= urlencode(SITE_URL . '/blog-post.php?slug=' . $post['slug']) ?>&title=<?= urlencode($post['title']) ?>" 
                               target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-linkedin-in me-1"></i> LinkedIn
                            </a>
                            <a href="https://wa.me/?text=<?= urlencode($post['title'] . ' - ' . SITE_URL . '/blog-post.php?slug=' . $post['slug']) ?>" 
                               target="_blank" class="btn btn-outline-success btn-sm">
                                <i class="fab fa-whatsapp me-1"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Related Posts -->
                <?php if (!empty($relatedPosts)): ?>
                    <section class="mb-5">
                        <h4 class="fw-bold mb-4">Related Articles</h4>
                        <div class="row g-4">
                            <?php foreach ($relatedPosts as $related): ?>
                                <div class="col-md-4">
                                    <div class="card border-0 shadow-sm h-100">
                                        <?php if ($related['featured_image']): ?>
                                            <img src="<?= SITE_URL ?>/uploads/blog/<?= $related['featured_image'] ?>" 
                                                 class="card-img-top" 
                                                 style="height: 150px; object-fit: cover;"
                                                 alt="<?= htmlspecialchars($related['title']) ?>">
                                        <?php endif; ?>
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <a href="blog-post.php?slug=<?= $related['slug'] ?>" 
                                                   class="text-decoration-none text-dark">
                                                    <?= htmlspecialchars($related['title']) ?>
                                                </a>
                                            </h6>
                                            <small class="text-muted">
                                                <?= date('M d, Y', strtotime($related['published_at'])) ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <!-- Back to Blog -->
                <div class="text-center">
                    <a href="<?= SITE_URL ?>/blog.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Blog
                    </a>
                </div>
            </div>
        </div>
    </div>
</article>

<style>
.content-body {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #333;
}

.content-body p {
    margin-bottom: 1.5rem;
}

.content-body h2, .content-body h3 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    font-weight: 600;
}

.content-body img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1.5rem 0;
}

.content-body ul, .content-body ol {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}

.content-body li {
    margin-bottom: 0.5rem;
}

.content-body blockquote {
    border-left: 4px solid #3b82f6;
    padding-left: 1.5rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #666;
}
</style>

<?php include 'includes/footer.php'; ?>
