<?php
// Script to create default admin user in devidata database
require_once '../includes/database.php';

echo "<h2>Admin Benutzer erstellen - devidata</h2>";

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "<p style='color: green;'>✅ Verbindung zur Datenbank erfolgreich!</p>";
    
    // Check if users table exists
    $stmt = $connection->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color: red;'>❌ Users-Tabelle existiert nicht. Bitte führen Sie zuerst die Datenbankinitialisierung aus.</p>";
        echo "<p><a href='init-database.php'>Datenbank initialisieren</a></p>";
        exit();
    }
    
    // Check if admin user already exists
    $stmt = $connection->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
    $stmt->execute(['admin@devi-manpower.com', 'admin@devi-manpower.com']);
    
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: orange;'>⚠️ Admin-Benutzer existiert bereits!</p>";
        
        // Update existing admin user with correct password
        $password_hash = password_hash('Phoenix2025!', PASSWORD_DEFAULT);
        $stmt = $connection->prepare("
            UPDATE users 
            SET password_hash = ?, full_name = ?, role = 'admin', is_active = 1, updated_at = NOW()
            WHERE email = ? OR username = ?
        ");
        $stmt->execute([$password_hash, 'DEVI Administrator', 'admin@devi-manpower.com', 'admin@devi-manpower.com']);
        
        echo "<p style='color: green;'>✅ Admin-Benutzer aktualisiert!</p>";
    } else {
        // Create new admin user
        $password_hash = password_hash('Phoenix2025!', PASSWORD_DEFAULT);
        $stmt = $connection->prepare("
            INSERT INTO users (username, email, password_hash, full_name, role, is_active, created_at, updated_at)
            VALUES (?, ?, ?, ?, 'admin', 1, NOW(), NOW())
        ");
        $stmt->execute(['admin@devi-manpower.com', 'admin@devi-manpower.com', $password_hash, 'DEVI Administrator']);
        
        echo "<p style='color: green;'>✅ Admin-Benutzer erfolgreich erstellt!</p>";
    }
    
    // Display admin credentials
    echo "<h3>Admin-Anmeldedaten:</h3>";
    echo "<p><strong>E-Mail/Username:</strong> admin@devi-manpower.com</p>";
    echo "<p><strong>Passwort:</strong> Phoenix2025!</p>";
    
    // Verify the user was created/updated
    $stmt = $connection->prepare("SELECT id, username, email, full_name, role, is_active, created_at FROM users WHERE email = ?");
    $stmt->execute(['admin@devi-manpower.com']);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<h3>Benutzerdetails:</h3>";
        echo "<ul>";
        echo "<li><strong>ID:</strong> {$user['id']}</li>";
        echo "<li><strong>Username:</strong> {$user['username']}</li>";
        echo "<li><strong>E-Mail:</strong> {$user['email']}</li>";
        echo "<li><strong>Name:</strong> {$user['full_name']}</li>";
        echo "<li><strong>Rolle:</strong> {$user['role']}</li>";
        echo "<li><strong>Aktiv:</strong> " . ($user['is_active'] ? 'Ja' : 'Nein') . "</li>";
        echo "<li><strong>Erstellt:</strong> {$user['created_at']}</li>";
        echo "</ul>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Fehler: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='test-database-connection.php'>Datenbankverbindung testen</a></p>";
echo "<p><a href='login.php'>Zum Login</a></p>";
echo "<p><a href='index.php'>Zum Admin Panel</a></p>";
?> 