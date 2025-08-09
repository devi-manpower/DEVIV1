<?php
// Manual database initialization script for devidata
require_once '../includes/database.php';

echo "<h2>Manuelle Datenbank Initialisierung - devidata</h2>";

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "<p style='color: green;'>✅ Verbindung zur Datenbank erfolgreich!</p>";
    
    // Manual SQL statements
    $statements = [
        // Users table
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            role ENUM('admin', 'editor', 'viewer') DEFAULT 'editor',
            is_active BOOLEAN DEFAULT TRUE,
            last_login DATETIME NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",
        
        // Pages table
        "CREATE TABLE IF NOT EXISTS pages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            page_id VARCHAR(50) NOT NULL UNIQUE,
            title VARCHAR(255) NOT NULL,
            title_vn VARCHAR(255) NULL,
            content TEXT NULL,
            content_vn TEXT NULL,
            meta_description VARCHAR(500) NULL,
            meta_keywords VARCHAR(500) NULL,
            status ENUM('active', 'draft', 'archived') DEFAULT 'active',
            created_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
        )",
        
        // News table
        "CREATE TABLE IF NOT EXISTS news (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            title_vn VARCHAR(255) NULL,
            content TEXT NOT NULL,
            content_vn TEXT NULL,
            excerpt VARCHAR(500) NULL,
            excerpt_vn VARCHAR(500) NULL,
            category VARCHAR(100) NULL,
            image_url VARCHAR(255) NULL,
            featured BOOLEAN DEFAULT FALSE,
            status ENUM('published', 'draft', 'archived') DEFAULT 'draft',
            author_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            published_at DATETIME NULL,
            meta_title VARCHAR(255) NULL,
            meta_description VARCHAR(500) NULL,
            meta_keywords VARCHAR(500) NULL,
            slug VARCHAR(255) NULL,
            view_count INT DEFAULT 0,
            FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
        )",
        
        // Jobs table
        "CREATE TABLE IF NOT EXISTS jobs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            title_vn VARCHAR(255) NULL,
            company VARCHAR(255) NOT NULL,
            company_vn VARCHAR(255) NULL,
            location VARCHAR(255) NOT NULL,
            location_vn VARCHAR(255) NULL,
            salary VARCHAR(255) NULL,
            salary_vn VARCHAR(255) NULL,
            description TEXT NOT NULL,
            description_vn TEXT NULL,
            requirements TEXT NULL,
            requirements_vn TEXT NULL,
            benefits TEXT NULL,
            benefits_vn TEXT NULL,
            contact_email VARCHAR(255) NULL,
            contact_phone VARCHAR(50) NULL,
            status ENUM('active', 'draft', 'closed') DEFAULT 'draft',
            is_featured BOOLEAN DEFAULT FALSE,
            created_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
        )",
        
        // Applications table
        "CREATE TABLE IF NOT EXISTS applications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            job_id INT,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(50) NULL,
            nationality ENUM('vietnamese', 'german', 'other') DEFAULT 'vietnamese',
            education ENUM('high_school', 'diploma', 'bachelor', 'master', 'phd') NULL,
            experience_years INT NULL,
            experience_description TEXT NULL,
            availability ENUM('immediate', '1_month', '3_months', '6_months') DEFAULT 'immediate',
            cover_letter TEXT NULL,
            cv_filename VARCHAR(255) NULL,
            additional_files TEXT NULL,
            status ENUM('new', 'reviewed', 'accepted', 'rejected') DEFAULT 'new',
            notes TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE SET NULL
        )",
        
        // Media table
        "CREATE TABLE IF NOT EXISTS media (
            id INT AUTO_INCREMENT PRIMARY KEY,
            filename VARCHAR(255) NOT NULL,
            original_name VARCHAR(255) NOT NULL,
            file_type VARCHAR(100) NOT NULL,
            file_size INT NOT NULL,
            upload_path VARCHAR(500) NOT NULL,
            alt_text VARCHAR(255) NULL,
            alt_text_vn VARCHAR(255) NULL,
            uploaded_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
        )",
        
        // Settings table
        "CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) NOT NULL UNIQUE,
            value_de TEXT NULL,
            value_vn TEXT NULL,
            description VARCHAR(500) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",
        
        // Activity log table
        "CREATE TABLE IF NOT EXISTS activity_log (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            action VARCHAR(100) NOT NULL,
            entity_type VARCHAR(50) NULL,
            entity_id INT NULL,
            details TEXT NULL,
            ip_address VARCHAR(45) NULL,
            user_agent TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )"
    ];
    
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($statements as $index => $statement) {
        try {
            $connection->exec($statement);
            $successCount++;
            echo "<p style='color: green;'>✅ Tabelle " . ($index + 1) . " erfolgreich erstellt</p>";
        } catch (Exception $e) {
            $errorCount++;
            echo "<p style='color: red;'>❌ Fehler bei Tabelle " . ($index + 1) . ": " . $e->getMessage() . "</p>";
        }
    }
    
    // Create indexes
    $indexes = [
        "CREATE INDEX IF NOT EXISTS idx_pages_status ON pages(status)",
        "CREATE INDEX IF NOT EXISTS idx_news_status ON news(status)",
        "CREATE INDEX IF NOT EXISTS idx_news_published ON news(published_at)",
        "CREATE INDEX IF NOT EXISTS idx_jobs_status ON jobs(status)",
        "CREATE INDEX IF NOT EXISTS idx_applications_status ON applications(status)",
        "CREATE INDEX IF NOT EXISTS idx_applications_job_id ON applications(job_id)",
        "CREATE INDEX IF NOT EXISTS idx_activity_log_user_id ON activity_log(user_id)",
        "CREATE INDEX IF NOT EXISTS idx_activity_log_created_at ON activity_log(created_at)"
    ];
    
    foreach ($indexes as $index) {
        try {
            $connection->exec($index);
            echo "<p style='color: green;'>✅ Index erstellt</p>";
        } catch (Exception $e) {
            echo "<p style='color: orange;'>⚠️ Index bereits vorhanden oder Fehler: " . $e->getMessage() . "</p>";
        }
    }
    
    echo "<h3>Ergebnis:</h3>";
    echo "<p>Erfolgreich erstellt: $successCount Tabellen</p>";
    echo "<p>Fehler: $errorCount</p>";
    
    // Check if tables were created
    $stmt = $connection->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>Verfügbare Tabellen:</h3>";
    if (empty($tables)) {
        echo "<p style='color: orange;'>⚠️ Keine Tabellen gefunden</p>";
    } else {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Datenbankfehler: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='test-database-connection.php'>Datenbankverbindung testen</a></p>";
echo "<p><a href='create-admin-user.php'>Admin-Benutzer erstellen</a></p>";
echo "<p><a href='index.php'>Zurück zum Admin Panel</a></p>";
?> 