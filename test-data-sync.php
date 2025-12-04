<?php
require_once 'config/config.php';

echo "<h1>Data Synchronization Test</h1>";
echo "<p>Testing if admin panel updates are visible to user panel</p>";
echo "<hr>";

$db = Database::getInstance()->getConnection();

// Test 1: Check courses
echo "<h2>1. Courses Test</h2>";
$stmt = $db->query("SELECT COUNT(*) as total FROM courses");
$courseCount = $stmt->fetch();
echo "Total courses in database: <strong>{$courseCount['total']}</strong><br>";

$stmt = $db->query("SELECT COUNT(*) as active FROM courses WHERE status = 'active'");
$activeCourses = $stmt->fetch();
echo "Active courses: <strong>{$activeCourses['active']}</strong><br>";

if ($activeCourses['active'] > 0) {
    echo "<span style='color: green;'>✅ Courses should be visible on user panel</span><br>";
    $stmt = $db->query("SELECT id, title, status, created_at FROM courses ORDER BY created_at DESC LIMIT 5");
    $courses = $stmt->fetchAll();
    echo "<ul>";
    foreach ($courses as $course) {
        echo "<li>{$course['title']} - Status: {$course['status']} - Created: {$course['created_at']}</li>";
    }
    echo "</ul>";
} else {
    echo "<span style='color: red;'>❌ No active courses found</span><br>";
}

echo "<hr>";

// Test 2: Check asanas
echo "<h2>2. Asanas Test</h2>";
$stmt = $db->query("SELECT COUNT(*) as total FROM asanas");
$asanaCount = $stmt->fetch();
echo "Total asanas in database: <strong>{$asanaCount['total']}</strong><br>";

$stmt = $db->query("SELECT COUNT(*) as active FROM asanas WHERE status = 'active'");
$activeAsanas = $stmt->fetch();
echo "Active asanas: <strong>{$activeAsanas['active']}</strong><br>";

if ($activeAsanas['active'] > 0) {
    echo "<span style='color: green;'>✅ Asanas should be visible on user panel</span><br>";
    $stmt = $db->query("SELECT id, name_english, status, created_at FROM asanas ORDER BY id DESC LIMIT 5");
    $asanas = $stmt->fetchAll();
    echo "<ul>";
    foreach ($asanas as $asana) {
        $created = isset($asana['created_at']) ? $asana['created_at'] : 'N/A';
        echo "<li>{$asana['name_english']} - Status: {$asana['status']} - Created: {$created}</li>";
    }
    echo "</ul>";
} else {
    echo "<span style='color: red;'>❌ No active asanas found</span><br>";
}

echo "<hr>";

// Test 3: Check pranayama
echo "<h2>3. Pranayama Test</h2>";
$stmt = $db->query("SELECT COUNT(*) as total FROM pranayama");
$pranayamaCount = $stmt->fetch();
echo "Total pranayama in database: <strong>{$pranayamaCount['total']}</strong><br>";

$stmt = $db->query("SELECT COUNT(*) as active FROM pranayama WHERE status = 'active'");
$activePranayama = $stmt->fetch();
echo "Active pranayama: <strong>{$activePranayama['active']}</strong><br>";

if ($activePranayama['active'] > 0) {
    echo "<span style='color: green;'>✅ Pranayama should be visible on user panel</span><br>";
} else {
    echo "<span style='color: red;'>❌ No active pranayama found</span><br>";
}

echo "<hr>";

// Test 4: Check meditation
echo "<h2>4. Meditation Test</h2>";
$stmt = $db->query("SELECT COUNT(*) as total FROM meditation");
$meditationCount = $stmt->fetch();
echo "Total meditation in database: <strong>{$meditationCount['total']}</strong><br>";

$stmt = $db->query("SELECT COUNT(*) as active FROM meditation WHERE status = 'active'");
$activeMeditation = $stmt->fetch();
echo "Active meditation: <strong>{$activeMeditation['active']}</strong><br>";

if ($activeMeditation['active'] > 0) {
    echo "<span style='color: green;'>✅ Meditation should be visible on user panel</span><br>";
} else {
    echo "<span style='color: red;'>❌ No active meditation found</span><br>";
}

echo "<hr>";

// Test 5: Check blog posts
echo "<h2>5. Blog Posts Test</h2>";
$stmt = $db->query("SELECT COUNT(*) as total FROM blog_posts");
$blogCount = $stmt->fetch();
echo "Total blog posts in database: <strong>{$blogCount['total']}</strong><br>";

$stmt = $db->query("SELECT COUNT(*) as published FROM blog_posts WHERE status = 'published'");
$publishedBlogs = $stmt->fetch();
echo "Published blog posts: <strong>{$publishedBlogs['published']}</strong><br>";

if ($publishedBlogs['published'] > 0) {
    echo "<span style='color: green;'>✅ Blog posts should be visible on user panel</span><br>";
} else {
    echo "<span style='color: red;'>❌ No published blog posts found</span><br>";
}

echo "<hr>";

// Test 6: Cache check
echo "<h2>6. Cache Check</h2>";
if (function_exists('opcache_get_status')) {
    $opcache = opcache_get_status();
    if ($opcache && $opcache['opcache_enabled']) {
        echo "<span style='color: orange;'>⚠️ OPcache is enabled - This might cache PHP files</span><br>";
        echo "<strong>Solution:</strong> Clear OPcache or disable it in development<br>";
        echo "<code>opcache_reset();</code> or restart Apache<br>";
    } else {
        echo "<span style='color: green;'>✅ OPcache is disabled</span><br>";
    }
} else {
    echo "<span style='color: green;'>✅ OPcache not available</span><br>";
}

echo "<hr>";

// Test 7: Database connection info
echo "<h2>7. Database Connection Info</h2>";
echo "Database: <strong>" . DB_NAME . "</strong><br>";
echo "Host: <strong>" . DB_HOST . "</strong><br>";
echo "Connection: <strong>Active</strong><br>";

echo "<hr>";
echo "<h2>Recommendations</h2>";
echo "<ul>";
echo "<li><strong>Clear browser cache:</strong> Press Ctrl+Shift+R (or Cmd+Shift+R on Mac) to hard refresh</li>";
echo "<li><strong>Check admin panel:</strong> Make sure you're saving data with status = 'active'</li>";
echo "<li><strong>Restart Apache:</strong> If using OPcache, restart your XAMPP Apache server</li>";
echo "<li><strong>Check URLs:</strong> Make sure you're accessing the correct URLs</li>";
echo "</ul>";

echo "<hr>";
echo "<p><a href='index.php'>Go to Homepage</a> | <a href='admin/index.php'>Go to Admin Panel</a></p>";
?>
