<?php
$pageTitle = 'Fix Courses Schema - Admin Tool';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

function tableExists(PDO $db, $table) {
    $stmt = $db->prepare('SHOW TABLES LIKE ?');
    $stmt->execute([$table]);
    return (bool) $stmt->fetchColumn();
}

function columnExists(PDO $db, $table, $column) {
    $stmt = $db->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
    $stmt->execute([$column]);
    return (bool) $stmt->fetch();
}

$messages = [];
$errors = [];

try {
    if (!tableExists($db, 'courses')) {
        $db->exec("
        CREATE TABLE courses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(255) UNIQUE NOT NULL,
            description TEXT,
            category_id INT,
            instructor_id INT,
            price DECIMAL(10,2) DEFAULT 0,
            duration INT DEFAULT 0,
            level ENUM('beginner','intermediate','advanced','all') DEFAULT 'beginner',
            language VARCHAR(50) DEFAULT 'English',
            thumbnail VARCHAR(255),
            what_you_learn TEXT,
            requirements TEXT,
            target_audience TEXT,
            status ENUM('active','inactive') DEFAULT 'inactive',
            featured TINYINT(1) DEFAULT 0,
            enrollment_count INT DEFAULT 0,
            rating DECIMAL(3,1) DEFAULT 0.0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_category (category_id),
            INDEX idx_instructor (instructor_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
        $messages[] = 'Courses table was missing and has been created with the required schema.';
    } else {
        $columns = [
            'title'            => "ALTER TABLE courses ADD COLUMN title VARCHAR(255) NOT NULL",
            'slug'             => "ALTER TABLE courses ADD COLUMN slug VARCHAR(255) UNIQUE NOT NULL",
            'description'      => "ALTER TABLE courses ADD COLUMN description TEXT",
            'category_id'      => "ALTER TABLE courses ADD COLUMN category_id INT",
            'instructor_id'    => "ALTER TABLE courses ADD COLUMN instructor_id INT",
            'price'            => "ALTER TABLE courses ADD COLUMN price DECIMAL(10,2) DEFAULT 0",
            'duration'         => "ALTER TABLE courses ADD COLUMN duration INT DEFAULT 0",
            'level'            => "ALTER TABLE courses ADD COLUMN level ENUM('beginner','intermediate','advanced','all') DEFAULT 'beginner'",
            'language'         => "ALTER TABLE courses ADD COLUMN language VARCHAR(50) DEFAULT 'English'",
            'thumbnail'        => "ALTER TABLE courses ADD COLUMN thumbnail VARCHAR(255)",
            'what_you_learn'   => "ALTER TABLE courses ADD COLUMN what_you_learn TEXT",
            'requirements'     => "ALTER TABLE courses ADD COLUMN requirements TEXT",
            'target_audience'  => "ALTER TABLE courses ADD COLUMN target_audience TEXT",
            'status'           => "ALTER TABLE courses ADD COLUMN status ENUM('active','inactive') DEFAULT 'inactive'",
            'featured'         => "ALTER TABLE courses ADD COLUMN featured TINYINT(1) DEFAULT 0",
            'enrollment_count' => "ALTER TABLE courses ADD COLUMN enrollment_count INT DEFAULT 0",
            'rating'           => "ALTER TABLE courses ADD COLUMN rating DECIMAL(3,1) DEFAULT 0.0",
            'created_at'       => "ALTER TABLE courses ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP",
            'updated_at'       => "ALTER TABLE courses ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
        ];

        foreach ($columns as $column => $sql) {
            if (!columnExists($db, 'courses', $column)) {
                $db->exec($sql);
                $messages[] = "Added missing column: {$column}";
            }
        }

        try { $db->exec('CREATE INDEX idx_category ON courses (category_id)'); } catch (PDOException $ignored) {}
        try { $db->exec('CREATE INDEX idx_instructor ON courses (instructor_id)'); } catch (PDOException $ignored) {}
    }
} catch (PDOException $e) {
    $errors[] = $e->getMessage();
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-tools me-2"></i>Fix Courses Table Schema</h2>
            <p class="text-muted mb-0">Run this once to add any missing columns used by the admin course pages.</p>
        </div>
        <a href="courses.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Courses
        </a>
    </div>

    <?php if ($errors): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Something went wrong:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($messages): ?>
        <div class="alert alert-success" role="alert">
            <strong>Updates applied:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($messages as $message): ?>
                    <li><?= htmlspecialchars($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <div class="alert alert-info" role="alert">
            The courses table already contains all required columns. No changes were necessary.
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3"><i class="fas fa-check-circle text-success me-2"></i>Columns ensured by this tool</h5>
            <p class="mb-2">title, slug, description, category_id, instructor_id, price, duration, level, language, thumbnail,<br>
                what_you_learn, requirements, target_audience, status, featured, enrollment_count, rating, created_at, updated_at
            </p>
            <p class="mb-0 text-muted">
                After running this page, head back to <a href="course-add.php">Add Course</a> and publish your course again.
            </p>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>