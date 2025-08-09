<?php
/**
 * Update News Table Script
 * Adds missing fields to the news table
 */

require_once '../includes/database.php';

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "<h2>News Table Update</h2>";
    
    // Check if fields exist and add them if they don't
    $fields_to_add = [
        'category' => "ALTER TABLE news ADD COLUMN category VARCHAR(100) DEFAULT 'Allgemein' AFTER excerpt_vn",
        'image_url' => "ALTER TABLE news ADD COLUMN image_url VARCHAR(500) NULL AFTER category",
        'featured' => "ALTER TABLE news ADD COLUMN featured BOOLEAN DEFAULT FALSE AFTER image_url",
        'view_count' => "ALTER TABLE news ADD COLUMN view_count INT DEFAULT 0 AFTER published_at"
    ];
    
    foreach ($fields_to_add as $field_name => $sql) {
        try {
            // Check if field exists
            $stmt = $connection->prepare("SHOW COLUMNS FROM news LIKE ?");
            $stmt->execute([$field_name]);
            $exists = $stmt->fetch();
            
            if (!$exists) {
                $connection->exec($sql);
                echo "<p style='color: green;'>✅ Field '$field_name' added successfully</p>";
            } else {
                echo "<p style='color: blue;'>ℹ️ Field '$field_name' already exists</p>";
            }
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Error adding field '$field_name': " . $e->getMessage() . "</p>";
        }
    }
    
    // Remove old featured_image field if it exists
    try {
        $stmt = $connection->prepare("SHOW COLUMNS FROM news LIKE 'featured_image'");
        $stmt->execute();
        $exists = $stmt->fetch();
        
        if ($exists) {
            $connection->exec("ALTER TABLE news DROP COLUMN featured_image");
            echo "<p style='color: green;'>✅ Old 'featured_image' field removed</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: orange;'>⚠️ Could not remove featured_image field: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
    echo "<p><strong>News table structure:</strong></p>";
    
    // Show current table structure
    $stmt = $connection->prepare("DESCRIBE news");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($column['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Default']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Extra']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}
?>

<hr>
<p><a href="index.php">Zurück zum Admin Panel</a></p> 