<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔧 Creating Teacher Accounts</h2>";
echo "<hr>";

require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connected<br><br>";

    // Teacher accounts to create
    $teachers = [
        [
            'name' => 'Priya Sharma',
            'email' => 'priya.teacher@aditiyoga.com',
            'password' => 'teacher123', // Will be hashed
            'phone' => '+91-9876543210',
            'user_type' => 'teacher'
        ],
        [
            'name' => 'Rajesh Kumar',
            'email' => 'rajesh.teacher@aditiyoga.com',
            'password' => 'teacher123',
            'phone' => '+91-9876543211',
            'user_type' => 'teacher'
        ],
        [
            'name' => 'Anjali Patel',
            'email' => 'anjali.teacher@aditiyoga.com',
            'password' => 'teacher123',
            'phone' => '+91-9876543212',
            'user_type' => 'teacher'
        ]
    ];

    echo "<h3>Creating Teacher Accounts...</h3>";

    foreach ($teachers as $teacher) {
        try {
            // Check if teacher already exists
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$teacher['email']]);
            $existing = $stmt->fetch();

            if ($existing) {
                echo "⚠️ Teacher account already exists: <strong>{$teacher['email']}</strong><br>";
                continue;
            }

            // Create teacher account
            $hashedPassword = password_hash($teacher['password'], PASSWORD_DEFAULT);
            $stmt = $db->prepare("
                INSERT INTO users (name, email, password, phone, role, user_type, status, email_verified)
                VALUES (?, ?, ?, ?, 'teacher', ?, 'active', 1)
            ");
            $stmt->execute([
                $teacher['name'],
                $teacher['email'],
                $hashedPassword,
                $teacher['phone'],
                $teacher['user_type']
            ]);

            echo "✅ Created teacher account: <strong>{$teacher['name']}</strong> ({$teacher['email']})<br>";
            echo "   📧 Email: {$teacher['email']}<br>";
            echo "   🔒 Password: {$teacher['password']}<br><br>";

        } catch (PDOException $e) {
            echo "❌ Error creating account for {$teacher['email']}: " . $e->getMessage() . "<br>";
        }
    }

    echo "<hr>";
    echo "<h3>Teacher Login URLs:</h3>";
    echo "<ul>";
    echo "<li><a href='http://localhost/aditi-yoga/teacher/login.php' target='_blank'>Teacher Login Page</a></li>";
    echo "<li><a href='http://localhost/aditi-yoga/teacher/index.php' target='_blank'>Teacher Dashboard</a> (login required)</li>";
    echo "</ul>";

    echo "<h3>Created Teacher Accounts:</h3>";
    echo "<div class='alert alert-info'>";
    echo "<strong>Login Credentials:</strong><br><br>";
    foreach ($teachers as $teacher) {
        echo "<strong>{$teacher['name']}</strong><br>";
        echo "Email: {$teacher['email']}<br>";
        echo "Password: {$teacher['password']}<br><br>";
    }
    echo "</div>";

    echo "<div class='alert alert-success'>";
    echo "<strong>🎉 Teacher panel setup completed!</strong><br>";
    echo "Teachers can now login at: <a href='http://localhost/aditi-yoga/teacher/login.php'>http://localhost/aditi-yoga/teacher/login.php</a>";
    echo "</div>";

} catch (Exception $e) {
    echo "❌ Setup failed: " . $e->getMessage() . "<br>";
}
?>
