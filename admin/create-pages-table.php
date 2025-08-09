<?php
require_once __DIR__ . '/../includes/database.php';

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "Erstelle pages-Tabelle...\n";
    
    // Pages table erstellen
    $sql = "
    CREATE TABLE IF NOT EXISTS pages (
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
    echo "✓ Pages-Tabelle erstellt/aktualisiert\n";
    
    // Tabelle leeren
    $connection->exec("DELETE FROM pages");
    echo "✓ Bestehende Daten gelöscht\n";
    
    echo "\n✅ Pages-Tabelle erfolgreich erstellt!\n";
    
} catch (Exception $e) {
    echo "❌ Fehler: " . $e->getMessage() . "\n";
}
?> 