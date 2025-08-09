<?php
require_once __DIR__ . '/../includes/database.php';

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "Repariere Tabellen sicher...\n";
    
    // Foreign Key Checks deaktivieren
    $connection->exec("SET FOREIGN_KEY_CHECKS = 0");
    
    // Applications table reparieren (zuerst, da es von jobs abhängt)
    echo "Repariere applications-Tabelle...\n";
    $connection->exec("DROP TABLE IF EXISTS applications");
    
    $sql = "
    CREATE TABLE applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        job_id INT NOT NULL,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50),
        message TEXT,
        resume_filename VARCHAR(255),
        status ENUM('new', 'reviewed', 'accepted', 'rejected') DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_job_id (job_id),
        INDEX idx_status (status),
        INDEX idx_email (email)
    )";
    
    $connection->exec($sql);
    echo "✓ Applications-Tabelle neu erstellt\n";
    
    // Users table reparieren
    echo "Repariere users-Tabelle...\n";
    $connection->exec("DROP TABLE IF EXISTS users");
    
    $sql = "
    CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        role ENUM('admin', 'editor', 'viewer') DEFAULT 'editor',
        status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
        last_login DATETIME NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_email (email),
        INDEX idx_username (username),
        INDEX idx_status (status)
    )";
    
    $connection->exec($sql);
    echo "✓ Users-Tabelle neu erstellt\n";
    
    // Foreign Key Checks wieder aktivieren
    $connection->exec("SET FOREIGN_KEY_CHECKS = 1");
    
    // Admin-Benutzer hinzufügen
    $password_hash = password_hash('Phoenix2025!', PASSWORD_DEFAULT);
    $stmt = $connection->prepare("
        INSERT INTO users (username, email, password_hash, first_name, last_name, role, status)
        VALUES ('admin', 'admin@devi-manpower.com', ?, 'Admin', 'User', 'admin', 'active')
    ");
    $stmt->execute([$password_hash]);
    echo "✓ Admin-Benutzer hinzugefügt\n";
    
    // Beispiel-Bewerbungen hinzufügen (nur wenn Jobs existieren)
    $stmt = $connection->prepare("SELECT COUNT(*) FROM jobs");
    $stmt->execute();
    $jobCount = $stmt->fetchColumn();
    
    if ($jobCount > 0) {
        $stmt = $connection->prepare("
            INSERT INTO applications (job_id, first_name, last_name, email, phone, message, status)
            VALUES 
            (1, 'Nguyen', 'Van Minh', 'minh.nguyen@email.com', '+84 123 456 789', 'Ich interessiere mich sehr für diese Position.', 'new'),
            (2, 'Tran', 'Thi Lan', 'lan.tran@email.com', '+84 987 654 321', 'Ich habe bereits Erfahrung in diesem Bereich.', 'reviewed')
        ");
        $stmt->execute();
        echo "✓ Beispiel-Bewerbungen hinzugefügt\n";
    } else {
        echo "⚠️ Keine Jobs vorhanden, Bewerbungen übersprungen\n";
    }
    
    echo "\n✅ Alle Tabellen erfolgreich repariert!\n";
    
} catch (Exception $e) {
    echo "❌ Fehler: " . $e->getMessage() . "\n";
}
?> 