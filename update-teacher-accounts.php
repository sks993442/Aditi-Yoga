<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔧 Update Existing Teacher Accounts</h2>";
echo "<hr>";

require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connected<br><br>";

    // Get all existing teachers
    $stmt = $db->query("SELECT id, name, email FROM users WHERE role = 'teacher'");
    $teachers = $stmt->fetchAll();

    echo "<h3>Updating " . count($teachers) . " teacher accounts...</h3>";

    foreach ($teachers as $teacher) {
        // Check if teacher profile exists
        $stmt = $db->prepare("SELECT id FROM teacher_profiles WHERE user_id = ?");
        $stmt->execute([$teacher['id']]);
        $profileExists = $stmt->fetch();

        if (!$profileExists) {
            // Create teacher profile for existing teacher
            $stmt = $db->prepare("
                INSERT INTO teacher_profiles (user_id, specialization, experience, bio, status, approved_at)
                VALUES (?, 'General Yoga', 'Experienced yoga instructor', 'Passionate about teaching yoga and helping students on their wellness journey.', 'approved', NOW())
            ");
            $stmt->execute([$teacher['id']]);
            echo "✅ Created profile for: <strong>{$teacher['name']}</strong> ({$teacher['email']})<br>";
        } else {
            // Update existing profile to approved status
            $stmt = $db->prepare("
                UPDATE teacher_profiles
                SET status = 'approved', approved_at = NOW()
                WHERE user_id = ? AND status != 'approved'
            ");
            $stmt->execute([$teacher['id']]);
            echo "✅ Updated profile for: <strong>{$teacher['name']}</strong> ({$teacher['email']})<br>";
        }

        // Ensure user status is active
        $stmt = $db->prepare("UPDATE users SET status = 'active' WHERE id = ?");
        $stmt->execute([$teacher['id']]);
    }

    echo "<hr>";
    echo "<h3>Summary:</h3>";
    echo "✅ All existing teacher accounts have been updated with approved profiles.<br>";
    echo "🎉 Teachers can now login to their panel!<br><br>";

    echo "<h3>Teacher Login:</h3>";
    echo "<ul>";
    echo "<li><a href='teacher/login.php' target='_blank'>Teacher Login Page</a></li>";
    echo "<li><a href='teacher/index.php' target='_blank'>Teacher Dashboard</a> (requires login)</li>";
    echo "</ul>";

    echo "<h3>Existing Teacher Accounts:</h3>";
    echo "<div class='alert alert-info'>";
    echo "<strong>Ready to login:</strong><br><br>";
    foreach ($teachers as $teacher) {
        echo "<strong>{$teacher['name']}</strong> - {$teacher['email']}<br>";
    }
    echo "</div>";

} catch (Exception $e) {
    echo "❌ Update failed: " . $e->getMessage() . "<br>";
}
?>
