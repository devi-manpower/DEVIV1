<?php
require_once __DIR__ . '/../includes/database.php';

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "Repariere activity_log Tabelle...\n";
    
    // Tabelle löschen falls vorhanden
    $connection->exec("DROP TABLE IF EXISTS activity_log");
    echo "✓ Alte activity_log Tabelle gelöscht\n";
    
    // Activity log table neu erstellen
    $sql = "
    CREATE TABLE activity_log (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        action VARCHAR(100) NOT NULL,
        table_name VARCHAR(50),
        record_id INT,
        description TEXT,
        ip_address VARCHAR(45),
        user_agent TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_user_id (user_id),
        INDEX idx_action (action),
        INDEX idx_table (table_name),
        INDEX idx_created_at (created_at),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    )";
    
    $connection->exec($sql);
    echo "✓ Activity log Tabelle neu erstellt\n";
    
    // Einige Beispiel-Aktivitäten hinzufügen
    $stmt = $connection->prepare("
        INSERT INTO activity_log (action, table_name, record_id, description, created_at)
        VALUES 
        ('system_start', 'system', NULL, 'System gestartet', NOW()),
        ('pages_created', 'pages', NULL, 'Seiten-Tabelle befüllt', NOW()),
        ('news_created', 'news', 1, 'News-Artikel erstellt', NOW()),
        ('job_created', 'jobs', 1, 'Job-Angebot erstellt', NOW())
    ");
    $stmt->execute();
    echo "✓ Beispiel-Aktivitäten hinzugefügt\n";
    
    echo "\n✅ Activity log Tabelle erfolgreich repariert!\n";
    
} catch (Exception $e) {
    echo "❌ Fehler: " . $e->getMessage() . "\n";
}
?> 