<?php
$pageTitle = 'Quick Add Sample Courses - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Sample courses data
$sampleCourses = [
    [
        'title' => '200-Hour Yoga Teacher Training Certification',
        'description' => 'Comprehensive yoga teacher training program covering asanas, pranayama, meditation, anatomy, and teaching methodology. Perfect for aspiring yoga teachers.',
        'price' => 49999,
        'duration' => 200,
        'level' => 'beginner',
        'language' => 'English',
        'what_you_learn' => "• Master 100+ yoga asanas with proper alignment\n• Learn advanced pranayama techniques\n• Understand yoga philosophy and history\n• Develop teaching skills and methodology\n• Study anatomy and physiology for yoga\n• Practice meditation and mindfulness",
        'requirements' => "• Basic yoga experience recommended\n• Yoga mat and props\n• Commitment to daily practice\n• Open mind and willingness to learn",
        'target_audience' => "• Aspiring yoga teachers\n• Serious yoga practitioners\n• Anyone seeking deep yoga knowledge\n• Fitness professionals expanding skills"
    ],
    [
        'title' => 'Hatha Yoga for Beginners - Complete Course',
        'description' => 'Start your yoga journey with this beginner-friendly Hatha Yoga course. Learn fundamental poses, breathing techniques, and relaxation methods.',
        'price' => 2999,
        'duration' => 30,
        'level' => 'beginner',
        'language' => 'Bilingual',
        'what_you_learn' => "• 30+ fundamental yoga poses\n• Basic breathing techniques\n• Relaxation and meditation basics\n• Proper alignment and safety\n• Build strength and flexibility\n• Reduce stress and anxiety",
        'requirements' => "• No prior yoga experience needed\n• Yoga mat\n• Comfortable clothing\n• Quiet practice space",
        'target_audience' => "• Complete beginners to yoga\n• People seeking stress relief\n• Those wanting to improve flexibility\n• Anyone interested in holistic wellness"
    ],
    [
        'title' => 'Advanced Pranayama & Meditation Mastery',
        'description' => 'Deep dive into advanced breathing techniques and meditation practices. Transform your practice with powerful pranayama methods.',
        'price' => 4999,
        'duration' => 50,
        'level' => 'advanced',
        'language' => 'English',
        'what_you_learn' => "• Advanced pranayama techniques\n• Kundalini awakening practices\n• Deep meditation methods\n• Energy body understanding\n• Chakra balancing\n• Spiritual development",
        'requirements' => "• 1+ years of yoga practice\n• Basic pranayama knowledge\n• Regular meditation practice\n• Good physical health",
        'target_audience' => "• Experienced yoga practitioners\n• Meditation enthusiasts\n• Spiritual seekers\n• Yoga teachers advancing skills"
    ],
    [
        'title' => 'Yoga for Back Pain Relief',
        'description' => 'Therapeutic yoga program specifically designed to alleviate back pain. Learn safe, effective poses and techniques for a healthy spine.',
        'price' => 1999,
        'duration' => 20,
        'level' => 'beginner',
        'language' => 'Hindi',
        'what_you_learn' => "• Gentle stretches for back pain\n• Core strengthening exercises\n• Posture correction techniques\n• Pain management strategies\n• Safe movement patterns\n• Daily practice routine",
        'requirements' => "• No yoga experience needed\n• Consult doctor if severe pain\n• Yoga mat or soft surface\n• Pillow or bolster helpful",
        'target_audience' => "• People with back pain\n• Office workers with poor posture\n• Those recovering from injury\n• Anyone seeking pain relief"
    ],
    [
        'title' => 'FREE Introduction to Yoga - 7 Day Challenge',
        'description' => 'Start your yoga journey with this free 7-day challenge. Perfect introduction to yoga basics, no experience required!',
        'price' => 0,
        'duration' => 7,
        'level' => 'beginner',
        'language' => 'English',
        'what_you_learn' => "• Basic yoga poses\n• Simple breathing exercises\n• Morning routine\n• Evening relaxation\n• Stress relief techniques\n• Healthy habits",
        'requirements' => "• No experience needed\n• Just 15 minutes daily\n• Yoga mat optional\n• Comfortable clothes",
        'target_audience' => "• Complete beginners\n• Curious about yoga\n• Busy professionals\n• Anyone wanting to try yoga"
    ]
];

// Handle quick add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quick_add'])) {
    try {
        $added = 0;
        
        // Get or create default category
        $stmt = $db->query("SELECT id FROM categories LIMIT 1");
        $category = $stmt->fetch();
        
        if (!$category) {
            // Create default category
            $stmt = $db->prepare("INSERT INTO categories (name, slug, icon, description) VALUES (?, ?, ?, ?)");
            $stmt->execute(['Yoga Courses', 'yoga-courses', 'fas fa-om', 'General yoga courses']);
            $categoryId = $db->lastInsertId();
        } else {
            $categoryId = $category['id'];
        }
        
        foreach ($sampleCourses as $course) {
            $slug = strtolower(str_replace(' ', '-', preg_replace('/[^A-Za-z0-9\s-]/', '', $course['title'])));
            
            // Check if course already exists
            $stmt = $db->prepare("SELECT id FROM courses WHERE slug = ?");
            $stmt->execute([$slug]);
            
            if ($stmt->rowCount() === 0) {
                $stmt = $db->prepare("
                    INSERT INTO courses (
                        title, slug, description, category_id, instructor_id,
                        price, duration, level, language,
                        what_you_learn, requirements, target_audience,
                        status, featured, created_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', 0, NOW())
                ");
                
                $stmt->execute([
                    $course['title'], $slug, $course['description'], $categoryId, $_SESSION['user_id'],
                    $course['price'], $course['duration'], $course['level'], $course['language'],
                    $course['what_you_learn'], $course['requirements'], $course['target_audience']
                ]);
                
                $added++;
            }
        }
        
        $_SESSION['success_message'] = "$added sample courses added successfully!";
        redirect('/admin/courses.php');
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Error adding courses: ' . $e->getMessage();
    }
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-magic me-2"></i>Quick Add Sample Courses</h2>
            <p class="text-muted mb-0">Add pre-configured sample courses to get started quickly</p>
        </div>
        <a href="courses.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Courses
        </a>
    </div>

    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Quick Start:</strong> Click the button below to add 5 sample courses to your platform. 
        This is perfect for testing and demonstration purposes. You can edit or delete them later.
    </div>

    <div class="row">
        <?php foreach ($sampleCourses as $index => $course): ?>
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="card-title mb-0"><?= htmlspecialchars($course['title']) ?></h5>
                        <?php if ($course['price'] == 0): ?>
                            <span class="badge bg-success">FREE</span>
                        <?php else: ?>
                            <span class="badge bg-primary">₹<?= number_format($course['price']) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <p class="card-text text-muted small"><?= htmlspecialchars($course['description']) ?></p>
                    
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i><?= $course['duration'] ?> hours
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">
                                <i class="fas fa-signal me-1"></i><?= ucfirst($course['level']) ?>
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">
                                <i class="fas fa-language me-1"></i><?= $course['language'] ?>
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="text-success">
                                <i class="fas fa-check-circle me-1"></i>Ready to publish
                            </small>
                        </div>
                    </div>
                    
                    <div class="border-top pt-3">
                        <small class="text-muted d-block mb-2"><strong>Includes:</strong></small>
                        <small class="text-muted">
                            <?= nl2br(htmlspecialchars(substr($course['what_you_learn'], 0, 150))) ?>...
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="card border-0 shadow-sm bg-light">
        <div class="card-body text-center py-5">
            <i class="fas fa-rocket fa-3x text-primary mb-3"></i>
            <h4 class="mb-3">Ready to Add These Courses?</h4>
            <p class="text-muted mb-4">
                This will add <?= count($sampleCourses) ?> professionally crafted sample courses to your platform.<br>
                You can edit, customize, or delete them anytime from the Courses management page.
            </p>
            
            <form method="POST" onsubmit="return confirm('Add all sample courses?');">
                <button type="submit" name="quick_add" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus-circle me-2"></i>Add All Sample Courses
                </button>
            </form>
            
            <div class="mt-4">
                <small class="text-muted">
                    <i class="fas fa-lightbulb me-1"></i>
                    <strong>Tip:</strong> After adding, you can upload custom thumbnails and adjust pricing for each course.
                </small>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
