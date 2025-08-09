<?php
require_once __DIR__ . '/../includes/database.php';

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "Repariere pages-Tabelle...\n";
    
    // Tabelle löschen falls vorhanden
    $connection->exec("DROP TABLE IF EXISTS pages");
    echo "✓ Alte pages-Tabelle gelöscht\n";
    
    // Pages table neu erstellen
    $sql = "
    CREATE TABLE pages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        title_vn VARCHAR(255),
        content TEXT,
        content_vn TEXT,
        slug VARCHAR(255) UNIQUE NOT NULL,
        meta_title VARCHAR(255),
        meta_description TEXT,
        status ENUM('published', 'draft', 'archived') DEFAULT 'draft',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_slug (slug),
        INDEX idx_status (status)
    )";
    
    $connection->exec($sql);
    echo "✓ Pages-Tabelle neu erstellt\n";
    
    echo "\n✅ Pages-Tabelle erfolgreich repariert!\n";
    
} catch (Exception $e) {
    echo "❌ Fehler: " . $e->getMessage() . "\n";
}
?> 