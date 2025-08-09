<?php
require_once __DIR__ . '/../includes/database.php';

echo "<h2>Daten löschen</h2>";

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    // Clear news table
    $stmt = $connection->prepare("DELETE FROM news");
    $stmt->execute();
    echo "<p style='color: green;'>✅ News-Tabelle geleert</p>";
    
    // Clear jobs table
    $stmt = $connection->prepare("DELETE FROM jobs");
    $stmt->execute();
    echo "<p style='color: green;'>✅ Jobs-Tabelle geleert</p>";
    
    // Reset auto increment
    $stmt = $connection->prepare("ALTER TABLE news AUTO_INCREMENT = 1");
    $stmt->execute();
    $stmt = $connection->prepare("ALTER TABLE jobs AUTO_INCREMENT = 1");
    $stmt->execute();
    
    echo "<p style='color: green;'>✅ Auto-Increment zurückgesetzt</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Fehler: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='add-sample-data.php'>Sample Data hinzufügen</a></p>";
echo "<p><a href='index.php'>Zurück zum Admin Panel</a></p>";
?> 