<?php
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/functions.php';

echo "<h2>API Test</h2>";

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    // Test 1: Check if we have news data
    echo "<h3>1. News Data Test</h3>";
    $stmt = $connection->prepare("SELECT * FROM news LIMIT 1");
    $stmt->execute();
    $news = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($news) {
        echo "<p style='color: green;'>✅ News data found:</p>";
        echo "<pre>" . print_r($news, true) . "</pre>";
        
        // Test getNewsById function
        echo "<h3>2. getNewsById Function Test</h3>";
        $newsById = getNewsById($news['id']);
        if ($newsById) {
            echo "<p style='color: green;'>✅ getNewsById works:</p>";
            echo "<pre>" . print_r($newsById, true) . "</pre>";
        } else {
            echo "<p style='color: red;'>❌ getNewsById failed</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ No news data found</p>";
    }
    
    // Test 2: Check if we have job data
    echo "<h3>3. Job Data Test</h3>";
    $stmt = $connection->prepare("SELECT * FROM jobs LIMIT 1");
    $stmt->execute();
    $job = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($job) {
        echo "<p style='color: green;'>✅ Job data found:</p>";
        echo "<pre>" . print_r($job, true) . "</pre>";
        
        // Test getJobById function
        echo "<h3>4. getJobById Function Test</h3>";
        $jobById = getJobById($job['id']);
        if ($jobById) {
            echo "<p style='color: green;'>✅ getJobById works:</p>";
            echo "<pre>" . print_r($jobById, true) . "</pre>";
        } else {
            echo "<p style='color: red;'>❌ getJobById failed</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ No job data found</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='index.php'>Zurück zum Admin Panel</a></p>";
?> 