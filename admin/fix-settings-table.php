<?php
require_once __DIR__ . '/../includes/database.php';

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "Repariere settings-Tabelle...\n";
    
    // Tabelle löschen falls vorhanden
    $connection->exec("DROP TABLE IF EXISTS settings");
    echo "✓ Alte settings-Tabelle gelöscht\n";
    
    // Settings table neu erstellen
    $sql = "
    CREATE TABLE settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
        description TEXT,
        category VARCHAR(50) DEFAULT 'general',
        is_public BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_key (setting_key),
        INDEX idx_category (category)
    )";
    
    $connection->exec($sql);
    echo "✓ Settings-Tabelle neu erstellt\n";
    
    echo "\n✅ Settings-Tabelle erfolgreich repariert!\n";
    
} catch (Exception $e) {
    echo "❌ Fehler: " . $e->getMessage() . "\n";
}
?> 