# DEVI CMS - Datenbank Setup Anleitung

## Übersicht

Das DEVI CMS verwendet die MySQL-Datenbank `devidata` unter XAMPP. Diese Anleitung führt Sie durch die vollständige Einrichtung der Datenbankverbindung.

## Voraussetzungen

- XAMPP installiert und gestartet
- MySQL-Service läuft
- Apache-Service läuft

## Schritt-für-Schritt Setup

### 1. XAMPP starten

1. Öffnen Sie XAMPP Control Panel
2. Starten Sie Apache und MySQL
3. Vergewissern Sie sich, dass beide Services grün markiert sind

### 2. Datenbankverbindung testen

Besuchen Sie: `http://localhost/admin/test-database-connection.php`

Dieser Test zeigt:
- ✅ Verbindung zur Datenbank erfolgreich
- Verfügbare Tabellen
- Anzahl der Einträge in wichtigen Tabellen

### 3. Datenbank initialisieren (falls nötig)

Falls keine Tabellen vorhanden sind, besuchen Sie:
`http://localhost/admin/init-database.php`

Dies erstellt:
- Alle notwendigen Tabellen (users, pages, news, jobs, applications, media, settings, activity_log)
- Indizes für optimale Performance
- Grundlegende Datenbankstruktur

### 4. Admin-Benutzer erstellen

Besuchen Sie: `http://localhost/admin/create-admin-user.php`

Dies erstellt den Standard-Admin-Benutzer:
- **E-Mail/Username:** admin@devi-manpower.com
- **Passwort:** Phoenix2025!

### 5. Admin Panel testen

Besuchen Sie: `http://localhost/admin/login.php`

Melden Sie sich mit den Admin-Anmeldedaten an.

## Datenbankkonfiguration

### Aktuelle Einstellungen

```php
// includes/database.php
$host = 'localhost';
$dbname = 'devidata';
$username = 'root';
$password = '';
$charset = 'utf8mb4';
```

### Admin Config

```php
// admin/config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'devidata');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
```

## Datenbankstruktur

### Haupttabellen

1. **users** - Benutzerverwaltung
   - id, username, email, password_hash, full_name, role, is_active, last_login, created_at, updated_at

2. **pages** - Website-Seiten
   - id, page_id, title, title_vn, content, content_vn, meta_description, meta_keywords, status, created_by, created_at, updated_at

3. **news** - News-Artikel
   - id, title, title_vn, content, content_vn, excerpt, excerpt_vn, category, image_url, featured, status, author_id, created_at, updated_at, published_at, view_count

4. **jobs** - Stellenangebote
   - id, title, title_vn, company, company_vn, location, location_vn, salary, salary_vn, description, description_vn, requirements, requirements_vn, benefits, benefits_vn, contact_email, contact_phone, status, is_featured, created_by, created_at, updated_at

5. **applications** - Bewerbungen
   - id, job_id, name, email, phone, nationality, education, experience_years, experience_description, availability, cover_letter, cv_filename, additional_files, status, notes, created_at, updated_at

6. **media** - Medienverwaltung
   - id, filename, original_name, file_type, file_size, upload_path, alt_text, alt_text_vn, uploaded_by, created_at

7. **settings** - Systemeinstellungen
   - id, setting_key, value_de, value_vn, description, created_at, updated_at

8. **activity_log** - Aktivitätsprotokoll
   - id, user_id, action, entity_type, entity_id, details, ip_address, user_agent, created_at

## Fehlerbehebung

### Häufige Probleme

1. **"Database connection failed"**
   - XAMPP MySQL-Service nicht gestartet
   - Falsche Datenbankeinstellungen
   - Datenbank 'devidata' existiert nicht

2. **"Access denied for user 'root'"**
   - MySQL-Passwort gesetzt (Standard: leer)
   - Benutzerrechte prüfen

3. **"Table doesn't exist"**
   - Datenbankinitialisierung ausführen
   - SQL-Datei manuell importieren

### Manuelle Datenbankerstellung

Falls die automatische Initialisierung nicht funktioniert:

1. Öffnen Sie phpMyAdmin: `http://localhost/phpmyadmin`
2. Erstellen Sie eine neue Datenbank: `devidata`
3. Importieren Sie die Datei: `admin/database.sql`

### SQL-Befehle für manuelle Ausführung

```sql
-- Datenbank erstellen
CREATE DATABASE IF NOT EXISTS devidata CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE devidata;

-- Admin-Benutzer erstellen
INSERT INTO users (username, email, password_hash, full_name, role, is_active, created_at, updated_at)
VALUES ('admin@devi-manpower.com', 'admin@devi-manpower.com', '$2y$10$...', 'DEVI Administrator', 'admin', 1, NOW(), NOW());
```

## Sicherheit

### Empfohlene Maßnahmen

1. **MySQL-Passwort setzen**
   ```sql
   ALTER USER 'root'@'localhost' IDENTIFIED BY 'sicheres_passwort';
   ```

2. **Datenbankbenutzer erstellen**
   ```sql
   CREATE USER 'devi_user'@'localhost' IDENTIFIED BY 'sicheres_passwort';
   GRANT ALL PRIVILEGES ON devidata.* TO 'devi_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

3. **Konfiguration anpassen**
   ```php
   define('DB_USER', 'devi_user');
   define('DB_PASS', 'sicheres_passwort');
   ```

## Backup und Wiederherstellung

### Backup erstellen
```bash
mysqldump -u root -p devidata > backup_$(date +%Y%m%d_%H%M%S).sql
```

### Backup wiederherstellen
```bash
mysql -u root -p devidata < backup_20241201_143022.sql
```

## Support

Bei Problemen:

1. Prüfen Sie die XAMPP-Logs: `C:\xampp\mysql\data\mysql_error.log`
2. Testen Sie die Datenbankverbindung: `http://localhost/admin/test-database-connection.php`
3. Überprüfen Sie die PHP-Fehler: `C:\xampp\php\logs\php_error_log`

## Nächste Schritte

Nach erfolgreicher Datenbankeinrichtung:

1. Admin Panel testen: `http://localhost/admin/`
2. News-Verwaltung prüfen
3. Jobs-Verwaltung testen
4. Seitenverwaltung überprüfen
5. Medienverwaltung testen 