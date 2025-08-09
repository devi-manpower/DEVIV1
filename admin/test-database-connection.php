<?php
// Test script to verify database connection to devidata
require_once '../includes/database.php';

echo "<h2>Datenbankverbindung Test - devidata</h2>";

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "<p style='color: green;'>✅ Datenbankverbindung erfolgreich!</p>";
    
    // Test query to check if tables exist
    $stmt = $connection->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>Verfügbare Tabellen:</h3>";
    if (empty($tables)) {
        echo "<p style='color: orange;'>⚠️ Keine Tabellen gefunden. Möglicherweise muss die Datenbank noch initialisiert werden.</p>";
    } else {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    }
    
    // Test if news table exists and has data
    if (in_array('news', $tables)) {
        $stmt = $connection->query("SELECT COUNT(*) as count FROM news");
        $result = $stmt->fetch();
        echo "<p>News-Tabelle: {$result['count']} Einträge gefunden</p>";
    }
    
    // Test if users table exists and has data
    if (in_array('users', $tables)) {
        $stmt = $connection->query("SELECT COUNT(*) as count FROM users");
        $result = $stmt->fetch();
        echo "<p>Users-Tabelle: {$result['count']} Einträge gefunden</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Datenbankfehler: " . $e->getMessage() . "</p>";
    echo "<p>Bitte überprüfen Sie:</p>";
    echo "<ul>";
    echo "<li>XAMPP läuft und MySQL ist gestartet</li>";
    echo "<li>Datenbank 'devidata' existiert</li>";
    echo "<li>Benutzer 'root' hat Zugriff auf die Datenbank</li>";
    echo "</ul>";
}

echo "<hr>";
echo "<p><a href='index.php'>Zurück zum Admin Panel</a></p>";
?> 