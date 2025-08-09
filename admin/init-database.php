<?php
// Database initialization script for devidata
require_once __DIR__ . '/../includes/database.php';

echo "<h2>Datenbank Initialisierung - devidata</h2>";

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "<p style='color: green;'>✅ Verbindung zur Datenbank erfolgreich!</p>";
    
    // Read and execute the database.sql file
    $sqlFile = __DIR__ . '/database.sql';
    if (file_exists($sqlFile)) {
        // Read file with proper encoding
        $sql = file_get_contents($sqlFile);
        
        // Remove BOM if present
        $sql = str_replace("\xEF\xBB\xBF", '', $sql);
        
        // Clean up the SQL
        $sql = preg_replace('/--.*$/m', '', $sql); // Remove comments
        $sql = preg_replace('/\s+/', ' ', $sql); // Normalize whitespace
        
        // Split SQL into individual statements
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        $successCount = 0;
        $errorCount = 0;
        
        foreach ($statements as $index => $statement) {
            if (!empty($statement) && strlen($statement) > 10) {
                try {
                    $connection->exec($statement);
                    $successCount++;
                    echo "<p style='color: green;'>✅ Statement " . ($index + 1) . " erfolgreich ausgeführt</p>";
                } catch (Exception $e) {
                    $errorCount++;
                    echo "<p style='color: red;'>❌ Fehler in Statement " . ($index + 1) . ": " . $e->getMessage() . "</p>";
                    echo "<p style='color: gray;'>Statement: " . htmlspecialchars(substr($statement, 0, 100)) . "...</p>";
                }
            }
        }
        
        echo "<h3>Ergebnis:</h3>";
        echo "<p>Erfolgreich ausgeführt: $successCount</p>";
        echo "<p>Fehler: $errorCount</p>";
        
        // Check if tables were created
        $stmt = $connection->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<h3>Erstellte Tabellen:</h3>";
        if (empty($tables)) {
            echo "<p style='color: orange;'>⚠️ Keine Tabellen gefunden</p>";
        } else {
            echo "<ul>";
            foreach ($tables as $table) {
                echo "<li>$table</li>";
            }
            echo "</ul>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ database.sql Datei nicht gefunden!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Datenbankfehler: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='test-database-connection.php'>Datenbankverbindung testen</a></p>";
echo "<p><a href='create-admin-user.php'>Admin-Benutzer erstellen</a></p>";
echo "<p><a href='index.php'>Zurück zum Admin Panel</a></p>";
?> 