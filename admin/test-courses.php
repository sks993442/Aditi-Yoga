<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 Courses Page Diagnostic</h2>";
echo "<hr>";

// Test 1: Config file
echo "<h3>Test 1: Loading Config</h3>";
try {
    require_once '../config/config.php';
    echo "✅ Config loaded successfully<br>";
    echo "Site URL: " . SITE_URL . "<br>";
    echo "Site Name: " . SITE_NAME . "<br><br>";
} catch (Exception $e) {
    echo "❌ Error loading config: " . $e->getMessage() . "<br><br>";
    die();
}

// Test 2: Database connection
echo "<h3>Test 2: Database Connection</h3>";
try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connected successfully<br><br>";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br><br>";
    die();
}

// Test 3: Check tables exist
echo "<h3>Test 3: Checking Tables</h3>";
$tables = ['courses', 'categories', 'enrollments'];
foreach ($tables as $table) {
    try {
        $stmt = $db->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Table '$table' exists<br>";
        } else {
            echo "❌ Table '$table' does NOT exist<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error checking table '$table': " . $e->getMessage() . "<br>";
    }
}
echo "<br>";

// Test 4: Check courses count
echo "<h3>Test 4: Courses Data</h3>";
try {
    $stmt = $db->query("SELECT COUNT(*) FROM courses");
    $count = $stmt->fetchColumn();
    echo "Total courses in database: <strong>$count</strong><br>";
    
    if ($count > 0) {
        echo "✅ Courses exist<br>";
        
        // Show sample courses
        $stmt = $db->query("SELECT id, title, price, status FROM courses LIMIT 5");
        $courses = $stmt->fetchAll();
        
        echo "<table border='1' cellpadding='5' style='margin-top: 10px;'>";
        echo "<tr><th>ID</th><th>Title</th><th>Price</th><th>Status</th></tr>";
        foreach ($courses as $course) {
            echo "<tr>";
            echo "<td>" . $course['id'] . "</td>";
            echo "<td>" . htmlspecialchars($course['title']) . "</td>";
            echo "<td>₹" . number_format($course['price'], 2) . "</td>";
            echo "<td>" . $course['status'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "⚠️ No courses in database<br>";
        echo "<a href='course-quick-add.php' style='display: inline-block; margin-top: 10px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Add Sample Courses</a>";
    }
} catch (Exception $e) {
    echo "❌ Error querying courses: " . $e->getMessage() . "<br>";
}
echo "<br>";

// Test 5: Check categories
echo "<h3>Test 5: Categories Data</h3>";
try {
    $stmt = $db->query("SELECT COUNT(*) FROM categories WHERE type = 'course'");
    $count = $stmt->fetchColumn();
    echo "Course categories: <strong>$count</strong><br>";
    
    if ($count > 0) {
        echo "✅ Categories exist<br>";
        
        $stmt = $db->query("SELECT id, name FROM categories WHERE type = 'course' LIMIT 5");
        $categories = $stmt->fetchAll();
        
        echo "<ul>";
        foreach ($categories as $cat) {
            echo "<li>" . htmlspecialchars($cat['name']) . " (ID: " . $cat['id'] . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "⚠️ No course categories found<br>";
        echo "<p>Creating default category...</p>";
        
        try {
            $stmt = $db->prepare("INSERT INTO categories (name, slug, type, icon, description) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute(['Yoga Courses', 'yoga-courses', 'course', 'fas fa-om', 'General yoga courses']);
            echo "✅ Default category created<br>";
        } catch (Exception $e) {
            echo "❌ Error creating category: " . $e->getMessage() . "<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ Error checking categories: " . $e->getMessage() . "<br>";
}
echo "<br>";

// Test 6: Check admin session
echo "<h3>Test 6: Admin Session</h3>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
    echo "✅ User is logged in<br>";
    echo "User ID: " . ($_SESSION['user_id'] ?? 'Not set') . "<br>";
    echo "User Name: " . ($_SESSION['user_name'] ?? 'Not set') . "<br>";
    echo "Role: " . ($_SESSION['role'] ?? 'Not set') . "<br>";
    
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        echo "✅ User is admin<br>";
    } else {
        echo "❌ User is NOT admin<br>";
    }
} else {
    echo "❌ User is NOT logged in<br>";
    echo "<a href='login.php'>Go to Login</a><br>";
}
echo "<br>";

// Test 7: File permissions
echo "<h3>Test 7: File Permissions</h3>";
$uploadDir = '../uploads/courses/';
if (!file_exists($uploadDir)) {
    echo "⚠️ Upload directory does not exist. Creating...<br>";
    mkdir($uploadDir, 0777, true);
    echo "✅ Directory created<br>";
} else {
    echo "✅ Upload directory exists<br>";
}

if (is_writable($uploadDir)) {
    echo "✅ Upload directory is writable<br>";
} else {
    echo "❌ Upload directory is NOT writable<br>";
}
echo "<br>";

// Test 8: Test courses page query
echo "<h3>Test 8: Testing Courses Page Query</h3>";
try {
    $stmt = $db->prepare("
        SELECT c.*, cat.name as category_name,
               (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as enrollment_count
        FROM courses c
        LEFT JOIN categories cat ON c.category_id = cat.id
        ORDER BY c.created_at DESC
        LIMIT 10
    ");
    $stmt->execute();
    $courses = $stmt->fetchAll();
    
    echo "✅ Query executed successfully<br>";
    echo "Courses returned: " . count($courses) . "<br>";
} catch (Exception $e) {
    echo "❌ Query failed: " . $e->getMessage() . "<br>";
}
echo "<br>";

// Summary
echo "<hr>";
echo "<h3>📋 Summary</h3>";
echo "<div style='background: #f0f9ff; padding: 20px; border-radius: 8px; border: 2px solid #0ea5e9;'>";
echo "<h4>Next Steps:</h4>";
echo "<ol>";
echo "<li><a href='courses.php' style='font-size: 18px;'><strong>Go to Courses Page</strong></a></li>";
if ($count == 0) {
    echo "<li><a href='course-quick-add.php' style='font-size: 18px;'><strong>Add Sample Courses</strong></a></li>";
}
echo "<li><a href='course-add.php'>Create New Course</a></li>";
echo "</ol>";
echo "</div>";

echo "<br>";
echo "<div style='background: #fef3c7; padding: 15px; border-radius: 8px; border: 2px solid #f59e0b;'>";
echo "<strong>⚠️ If you see errors above:</strong><br>";
echo "1. Make sure MySQL is running in XAMPP<br>";
echo "2. Import database/schema.sql in phpMyAdmin<br>";
echo "3. Check database credentials in config/database.php<br>";
echo "4. Make sure you're logged in as admin<br>";
echo "</div>";
?>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 20px;
    background: #f5f5f5;
    max-width: 1000px;
    margin: 0 auto;
}
h2, h3 {
    color: #333;
}
table {
    background: white;
    border-collapse: collapse;
}
th {
    background: #007bff;
    color: white;
}
</style>
