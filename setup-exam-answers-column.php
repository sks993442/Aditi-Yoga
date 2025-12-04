<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔧 Add Exam Answers Column</h2>";
echo "<hr>";

require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connected<br><br>";

    // Read SQL file
    $sqlFile = __DIR__ . '/database/add-exam-answers-column.sql';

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
            if (stripos($statement, 'ALTER TABLE') !== false) {
                echo "✅ Altered table exam_attempts - added answers column<br>";
            } elseif (stripos($statement, 'SELECT') !== false) {
                $result = $db->query($statement)->fetch();
                if ($result) {
                    echo "✅ " . $result['Status'] . "<br>";
                }
            }

        } catch (PDOException $e) {
            $errors++;
            echo "❌ Error executing: " . substr($statement, 0, 50) . "...<br>";
            echo "   Error: " . $e->getMessage() . "<br><br>";
        }
    }

    echo "<hr>";
    echo "<h3>Summary:</h3>";
    echo "✅ Successful statements: <strong>$success</strong><br>";
    if ($errors > 0) {
        echo "❌ Failed statements: <strong>$errors</strong><br>";
    } else {
        echo "🎉 All statements executed successfully!<br>";
    }

    echo "<br><a href='admin/exam-results.php'>📊 Go to Exam Results</a><br>";
    echo "<a href='admin/index.php'>🏠 Back to Admin Panel</a><br>";

} catch (Exception $e) {
    echo "❌ Setup failed: " . $e->getMessage() . "<br>";
}
?>
