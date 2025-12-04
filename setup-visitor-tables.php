<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔧 Setup Visitor Tracking Tables</h2>";
echo "<hr>";

require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connected<br><br>";

    // Read SQL file
    $sqlFile = __DIR__ . '/database/add-visitor-tables.sql';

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
                    echo "✅ Inserted into table: <strong>{$matches[1]}</strong><br>";
                }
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

    echo "<br><a href='admin/visitor-analytics.php'>📊 Go to Visitor Analytics</a><br>";
    echo "<a href='admin/index.php'>🏠 Back to Admin Panel</a><br>";

} catch (Exception $e) {
    echo "❌ Setup failed: " . $e->getMessage() . "<br>";
}
?>
