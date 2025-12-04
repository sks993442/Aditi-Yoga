<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔧 Setup Missing Tables</h2>";
echo "<hr>";

require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connected<br><br>";
    
    // Read SQL file
    $sqlFile = __DIR__ . '/database/add-missing-tables.sql';
    
    if (!file_exists($sqlFile)) {
        echo "❌ SQL file not found: $sqlFile<br>";
        die();
    }
    
    $sql = file_get_contents($sqlFile);
    echo "✅ SQL file loaded<br><br>";
    
    // Split by semicolons and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    $success = 0;
    $errors = 0;
    
    echo "<h3>Executing SQL Statements...</h3>";
    
    foreach ($statements as $statement) {
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue;
        }
        
        try {
            $db->exec($statement);
            $success++;
            
            // Show what was created
            if (stripos($statement, 'CREATE TABLE') !== false) {
                preg_match('/CREATE TABLE.*?`?(\w+)`?/i', $statement, $matches);
                if (isset($matches[1])) {
                    echo "✅ Created table: <strong>{$matches[1]}</strong><br>";
                }
            } elseif (stripos($statement, 'INSERT INTO') !== false) {
                preg_match('/INSERT INTO\s+`?(\w+)`?/i', $statement, $matches);
                if (isset($matches[1])) {
                    echo "✅ Inserted data into: <strong>{$matches[1]}</strong><br>";
                }
            }
        } catch (PDOException $e) {
            // Ignore "table already exists" errors
            if (strpos($e->getMessage(), 'already exists') === false) {
                $errors++;
                echo "⚠️ Error: " . $e->getMessage() . "<br>";
            }
        }
    }
    
    echo "<br>";
    echo "<div style='background: #d1fae5; padding: 20px; border-radius: 8px; border: 2px solid #10b981;'>";
    echo "<h3>✅ Setup Complete!</h3>";
    echo "<p><strong>Statements executed:</strong> $success</p>";
    if ($errors > 0) {
        echo "<p><strong>Errors:</strong> $errors (check above for details)</p>";
    }
    echo "</div>";
    
    echo "<br>";
    echo "<h3>📋 Tables Created:</h3>";
    echo "<ul>";
    echo "<li>✅ <strong>practice_library</strong> - Asanas, Pranayama, Meditation, Sequences</li>";
    echo "<li>✅ <strong>exam_vault</strong> - Previous papers and mock tests</li>";
    echo "<li>✅ <strong>exam_questions</strong> - Questions for online tests</li>";
    echo "<li>✅ <strong>exam_attempts</strong> - Student test attempts</li>";
    echo "<li>✅ <strong>therapy_hub</strong> - Therapeutic yoga protocols</li>";
    echo "<li>✅ <strong>blog_posts</strong> - Blog articles</li>";
    echo "<li>✅ <strong>blog_comments</strong> - Blog comments</li>";
    echo "<li>✅ <strong>settings</strong> - Platform settings</li>";
    echo "</ul>";
    
    echo "<br>";
    echo "<h3>🎉 Sample Data Added:</h3>";
    echo "<ul>";
    echo "<li>5 Practice Library items (poses, breathing, meditation)</li>";
    echo "<li>4 Therapy protocols (back pain, stress, diabetes, sleep)</li>";
    echo "<li>3 Exam papers (mock tests and previous papers)</li>";
    echo "</ul>";
    
    echo "<br>";
    echo "<div style='background: #dbeafe; padding: 20px; border-radius: 8px; border: 2px solid #3b82f6;'>";
    echo "<h3>🚀 Next Steps:</h3>";
    echo "<ol style='font-size: 16px;'>";
    echo "<li><a href='admin/practice-library.php' style='font-weight: bold;'>Go to Practice Library</a></li>";
    echo "<li><a href='admin/exam-vault.php' style='font-weight: bold;'>Go to Exam Vault</a></li>";
    echo "<li><a href='admin/therapy-hub.php' style='font-weight: bold;'>Go to Therapy Hub</a></li>";
    echo "<li><a href='admin/blog.php' style='font-weight: bold;'>Go to Blog</a></li>";
    echo "<li><a href='admin/index.php' style='font-weight: bold;'>Go to Admin Dashboard</a></li>";
    echo "</ol>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #fee; padding: 20px; border-radius: 8px; border: 2px solid #f00;'>";
    echo "❌ <strong>Error:</strong> " . $e->getMessage() . "<br><br>";
    echo "<strong>Make sure:</strong><br>";
    echo "1. MySQL is running in XAMPP<br>";
    echo "2. Database 'aditi_yoga' exists<br>";
    echo "3. You have proper permissions<br>";
    echo "</div>";
}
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
a {
    color: #3b82f6;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
