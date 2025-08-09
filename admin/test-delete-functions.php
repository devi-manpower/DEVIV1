<?php
/**
 * Test Delete Functions Script
 * Tests the delete functionality for News, Jobs, and Media
 */

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/functions.php';

echo "<h2>Test Delete Functions</h2>";

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    // Test 1: Check if tables exist and have data
    echo "<h3>1. Checking Database Tables</h3>";
    
    $tables = ['news', 'jobs', 'media'];
    foreach ($tables as $table) {
        $stmt = $connection->prepare("SELECT COUNT(*) as count FROM $table");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p><strong>$table:</strong> " . $result['count'] . " records</p>";
    }
    
    // Test 2: Check if delete functions exist
    echo "<h3>2. Checking Delete Functions</h3>";
    
    if (function_exists('deleteNews')) {
        echo "<p style='color: green;'>✅ deleteNews function exists</p>";
    } else {
        echo "<p style='color: red;'>❌ deleteNews function missing</p>";
    }
    
    if (function_exists('deleteJob')) {
        echo "<p style='color: green;'>✅ deleteJob function exists</p>";
    } else {
        echo "<p style='color: red;'>❌ deleteJob function missing</p>";
    }
    
    if (function_exists('deleteMedia')) {
        echo "<p style='color: green;'>✅ deleteMedia function exists</p>";
    } else {
        echo "<p style='color: red;'>❌ deleteMedia function missing</p>";
    }
    
    // Test 3: Check if action handlers exist in index.php
    echo "<h3>3. Checking Action Handlers</h3>";
    
    $index_content = file_get_contents(__DIR__ . '/index.php');
    if (strpos($index_content, "case 'delete_news':") !== false) {
        echo "<p style='color: green;'>✅ delete_news action handler exists</p>";
    } else {
        echo "<p style='color: red;'>❌ delete_news action handler missing</p>";
    }
    
    if (strpos($index_content, "case 'delete_job':") !== false) {
        echo "<p style='color: green;'>✅ delete_job action handler exists</p>";
    } else {
        echo "<p style='color: red;'>❌ delete_job action handler missing</p>";
    }
    
    if (strpos($index_content, "case 'delete_media':") !== false) {
        echo "<p style='color: green;'>✅ delete_media action handler exists</p>";
    } else {
        echo "<p style='color: red;'>❌ delete_media action handler missing</p>";
    }
    
    // Test 4: Check if JavaScript functions exist
    echo "<h3>4. Checking JavaScript Functions</h3>";
    
    $js_content = file_get_contents(__DIR__ . '/admin.js');
    if (strpos($js_content, "function deleteNews(") !== false) {
        echo "<p style='color: green;'>✅ deleteNews JavaScript function exists</p>";
    } else {
        echo "<p style='color: red;'>❌ deleteNews JavaScript function missing</p>";
    }
    
    if (strpos($js_content, "function deleteJob(") !== false) {
        echo "<p style='color: green;'>✅ deleteJob JavaScript function exists</p>";
    } else {
        echo "<p style='color: red;'>❌ deleteJob JavaScript function missing</p>";
    }
    
    if (strpos($js_content, "function deleteMedia(") !== false) {
        echo "<p style='color: green;'>✅ deleteMedia JavaScript function exists</p>";
    } else {
        echo "<p style='color: red;'>❌ deleteMedia JavaScript function missing</p>";
    }
    
    // Test 5: Check if CSRF token is generated
    echo "<h3>5. Checking CSRF Protection</h3>";
    
    if (function_exists('generateCSRFToken')) {
        $token = generateCSRFToken();
        echo "<p style='color: green;'>✅ CSRF token generated: " . substr($token, 0, 10) . "...</p>";
    } else {
        echo "<p style='color: red;'>❌ generateCSRFToken function missing</p>";
    }
    
    // Test 6: Check uploads directory
    echo "<h3>6. Checking Uploads Directory</h3>";
    
    $uploads_dir = '../uploads/';
    if (is_dir($uploads_dir)) {
        echo "<p style='color: green;'>✅ Uploads directory exists</p>";
        if (is_writable($uploads_dir)) {
            echo "<p style='color: green;'>✅ Uploads directory is writable</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ Uploads directory is not writable</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ Uploads directory does not exist</p>";
        if (mkdir($uploads_dir, 0755, true)) {
            echo "<p style='color: green;'>✅ Uploads directory created</p>";
        } else {
            echo "<p style='color: red;'>❌ Could not create uploads directory</p>";
        }
    }
    
    // Test 7: Show sample data for testing
    echo "<h3>7. Sample Data for Testing</h3>";
    
    foreach ($tables as $table) {
        $stmt = $connection->prepare("SELECT * FROM $table LIMIT 3");
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($results)) {
            echo "<p><strong>$table sample data:</strong></p>";
            echo "<ul>";
            foreach ($results as $row) {
                $id = $row['id'];
                $title = $row['title'] ?? $row['filename'] ?? 'No title';
                echo "<li>ID: $id - $title</li>";
            }
            echo "</ul>";
        } else {
            echo "<p style='color: orange;'>⚠️ No data in $table table</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}
?>

<hr>
<h3>Manual Testing Instructions</h3>
<ol>
    <li>Go to <a href="index.php" target="_blank">Admin Panel</a></li>
    <li>Navigate to "News verwalten" section</li>
    <li>Try to delete a news article using the delete button</li>
    <li>Navigate to "Jobs verwalten" section</li>
    <li>Try to delete a job using the delete button</li>
    <li>Navigate to "Medien verwalten" section</li>
    <li>Try to delete a media file using the delete button</li>
    <li>Check browser console for any JavaScript errors</li>
</ol>

<p><strong>Expected Behavior:</strong></p>
<ul>
    <li>Delete buttons should be visible for each item</li>
    <li>Clicking delete should show a confirmation dialog</li>
    <li>After confirmation, the item should be removed from the list</li>
    <li>A success notification should appear</li>
    <li>The item should be permanently deleted from the database</li>
</ul>

<hr>
<p><a href="index.php">Zurück zum Admin Panel</a></p> 