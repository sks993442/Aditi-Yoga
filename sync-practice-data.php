<?php
require_once 'config/config.php';

echo "<h1>Practice Data Synchronization</h1>";
echo "<p>Syncing data from practice_library to individual tables (asanas, pranayama, meditation)</p>";
echo "<hr>";

$db = Database::getInstance()->getConnection();

try {
    // Check if practice_library table exists and has data
    $stmt = $db->query("SELECT COUNT(*) as total FROM practice_library");
    $count = $stmt->fetch();
    
    echo "<h2>Source Data (practice_library table)</h2>";
    echo "Total items: <strong>{$count['total']}</strong><br><br>";
    
    if ($count['total'] == 0) {
        echo "<p style='color: orange;'>⚠️ No data found in practice_library table. Please add data from admin panel first.</p>";
        echo "<p><a href='admin/practice-library.php'>Go to Admin Practice Library</a></p>";
        exit;
    }
    
    // Fetch all items from practice_library
    $stmt = $db->query("SELECT * FROM practice_library");
    $items = $stmt->fetchAll();
    
    $synced = ['asanas' => 0, 'pranayama' => 0, 'meditation' => 0];
    $errors = [];
    
    foreach ($items as $item) {
        try {
            $type = strtolower($item['type']);
            
            if ($type === 'asana' || $type === 'asanas') {
                // Sync to asanas table
                $checkStmt = $db->prepare("SELECT id FROM asanas WHERE name_english = ?");
                $checkStmt->execute([$item['title']]);
                
                if ($checkStmt->rowCount() == 0) {
                    $insertStmt = $db->prepare("
                        INSERT INTO asanas (
                            name_english, name_sanskrit, slug, category, level,
                            description, benefits, contraindications, instructions,
                            image_url, video_url, status
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')
                    ");
                    
                    $slug = generateSlug($item['title']);
                    $category = 'general'; // Default category
                    $image_url = !empty($item['image']) ? UPLOAD_URL . '/practice/' . $item['image'] : null;
                    
                    $insertStmt->execute([
                        $item['title'],
                        $item['sanskrit_name'],
                        $slug,
                        $category,
                        $item['level'],
                        $item['description'],
                        $item['benefits'],
                        $item['contraindications'],
                        $item['instructions'],
                        $image_url,
                        $item['video_url']
                    ]);
                    
                    $synced['asanas']++;
                }
                
            } elseif ($type === 'pranayama') {
                // Sync to pranayama table
                $checkStmt = $db->prepare("SELECT id FROM pranayama WHERE name_english = ?");
                $checkStmt->execute([$item['title']]);
                
                if ($checkStmt->rowCount() == 0) {
                    $insertStmt = $db->prepare("
                        INSERT INTO pranayama (
                            name_english, name_sanskrit, slug,
                            description, benefits, instructions,
                            audio_url, status
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')
                    ");
                    
                    $slug = generateSlug($item['title']);
                    
                    $insertStmt->execute([
                        $item['title'],
                        $item['sanskrit_name'],
                        $slug,
                        $item['description'],
                        $item['benefits'],
                        $item['instructions'],
                        $item['video_url'] // Using video_url as audio_url
                    ]);
                    
                    $synced['pranayama']++;
                }
                
            } elseif ($type === 'meditation') {
                // Sync to meditation table
                $checkStmt = $db->prepare("SELECT id FROM meditation WHERE title = ?");
                $checkStmt->execute([$item['title']]);
                
                if ($checkStmt->rowCount() == 0) {
                    $insertStmt = $db->prepare("
                        INSERT INTO meditation (
                            title, slug, description, script,
                            duration_minutes, audio_url, status
                        ) VALUES (?, ?, ?, ?, ?, ?, 'active')
                    ");
                    
                    $slug = generateSlug($item['title']);
                    
                    $insertStmt->execute([
                        $item['title'],
                        $slug,
                        $item['description'],
                        $item['instructions'], // Using instructions as script
                        $item['duration'],
                        $item['video_url'] // Using video_url as audio_url
                    ]);
                    
                    $synced['meditation']++;
                }
            }
            
        } catch (Exception $e) {
            $errors[] = "Error syncing '{$item['title']}': " . $e->getMessage();
        }
    }
    
    echo "<h2>Synchronization Results</h2>";
    echo "<ul>";
    echo "<li><strong>Asanas synced:</strong> {$synced['asanas']}</li>";
    echo "<li><strong>Pranayama synced:</strong> {$synced['pranayama']}</li>";
    echo "<li><strong>Meditation synced:</strong> {$synced['meditation']}</li>";
    echo "</ul>";
    
    if (!empty($errors)) {
        echo "<h3 style='color: red;'>Errors:</h3>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li style='color: red;'>{$error}</li>";
        }
        echo "</ul>";
    }
    
    $totalSynced = array_sum($synced);
    if ($totalSynced > 0) {
        echo "<p style='color: green; font-size: 18px;'>✅ Successfully synced {$totalSynced} items!</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ No new items to sync (items may already exist)</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h2>Next Steps</h2>";
echo "<ol>";
echo "<li><a href='clear-cache.php'>Clear cache</a></li>";
echo "<li><a href='asanas.php'>View Asanas Page</a></li>";
echo "<li><a href='pranayama.php'>View Pranayama Page</a></li>";
echo "<li><a href='meditation.php'>View Meditation Page</a></li>";
echo "<li><a href='practice-library.php'>View Practice Library</a></li>";
echo "</ol>";

echo "<hr>";
echo "<p><strong>Note:</strong> This sync only copies data. To keep them in sync automatically, you should update the admin panel to save directly to the individual tables.</p>";
?>
