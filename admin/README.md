# DEVI CMS - Content Management System

Ein vollständiges Content Management System für DEVI Career Solutions, entwickelt für die Verwaltung von vietnamesischen Fachkräften und deren Vermittlung nach Deutschland.

## 🚀 Features

### Dashboard
- Übersicht über alle wichtigen Statistiken
- Letzte Aktivitäten
- Schnellzugriff auf häufig verwendete Funktionen
- Responsive Design für alle Geräte

### Seitenverwaltung
- Vollständige Bearbeitung aller Website-Seiten
- Zweisprachige Inhalte (Deutsch/Vietnamesisch)
- Live-Vorschau während der Bearbeitung
- Auto-Save-Funktion
- Status-Management (Aktiv, Entwurf, Archiviert)

### News-Management
- Erstellen und Bearbeiten von News-Artikeln
- Zweisprachige Inhalte
- Bild-Upload für Featured Images
- Veröffentlichungsplanung
- Kategorisierung und Tags

### Job-Portal
- Vollständige Stellenangebot-Verwaltung
- Zweisprachige Job-Beschreibungen
- Gehaltsangaben und Anforderungen
- Kontaktinformationen für Bewerbungen
- Status-Management (Aktiv, Entwurf, Geschlossen)

### Bewerbungsverwaltung
- Übersicht aller eingehenden Bewerbungen
- Status-Tracking (Neu, Überprüft, Angenommen, Abgelehnt)
- Filterung nach verschiedenen Kriterien
- Detaillierte Bewerberprofile
- E-Mail-Kommunikation mit Bewerbern
- CV- und Dokumentenverwaltung

### Medienverwaltung
- Drag & Drop Datei-Upload
- Unterstützung für Bilder, PDFs und Dokumente
- Automatische Bildoptimierung
- Datei-Kategorisierung
- URL-Kopier-Funktion
- Sicherheitsvalidierung

### Einstellungen
- Website-Konfiguration
- Kontaktinformationen
- CMS-Einstellungen
- Backup-Konfiguration
- Benutzer-Management

## 🛠️ Technische Details

### Systemanforderungen
- PHP 7.4 oder höher
- MySQL 5.7 oder MariaDB 10.2
- Apache/Nginx Webserver
- Mindestens 512MB RAM
- 1GB freier Speicherplatz

### Installation

1. **Datenbank einrichten:**
   ```sql
   -- Datenbank erstellen
   CREATE DATABASE devidata CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   
   -- Tabellen importieren
   mysql -u username -p devidata < database.sql
   ```

2. **Konfiguration anpassen:**
   ```php
   // admin/config.php bearbeiten
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'devidata');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

3. **Uploads-Verzeichnis erstellen:**
   ```bash
   mkdir uploads
   chmod 755 uploads
   ```

4. **Standard-Anmeldedaten:**
   - Benutzername: `admin`
   - Passwort: `admin123`

### Sicherheitsfeatures

- **CSRF-Schutz:** Alle Formulare sind mit CSRF-Tokens geschützt
- **SQL-Injection-Schutz:** Prepared Statements für alle Datenbankabfragen
- **XSS-Schutz:** Automatische Eingabebereinigung
- **Datei-Upload-Sicherheit:** Validierung von Dateitypen und -größen
- **Session-Management:** Sichere Session-Handhabung
- **Passwort-Hashing:** Bcrypt-Verschlüsselung

### Datenbankstruktur

Das CMS verwendet eine relationale Datenbank mit folgenden Haupttabellen:

- **users:** Benutzerverwaltung und Authentifizierung
- **pages:** Website-Seiten und Inhalte
- **news:** News-Artikel und Blog-Posts
- **jobs:** Stellenangebote
- **applications:** Bewerbungen und Bewerberdaten
- **media:** Datei- und Medienverwaltung
- **settings:** Systemkonfiguration
- **activity_log:** Aktivitätsprotokollierung

## 📱 Responsive Design

Das Admin-Panel ist vollständig responsive und funktioniert optimal auf:
- Desktop-Computern
- Tablets
- Smartphones
- Verschiedenen Browsern (Chrome, Firefox, Safari, Edge)

## 🔧 Anpassungen

### Themes und Styling
Das Design kann über die `admin.css` Datei angepasst werden. Das System verwendet:
- CSS Grid und Flexbox für Layouts
- CSS Custom Properties für Farben
- Moderne CSS-Features für Animationen

### Erweiterte Funktionen
Das CMS kann erweitert werden um:
- E-Mail-Newsletter
- Erweiterte Analytics
- API-Integrationen
- Mehrsprachigkeit (zusätzliche Sprachen)
- Workflow-Management
- Erweiterte Benutzerrollen

## 📊 Performance-Optimierung

- **Datenbank-Indizes:** Optimierte Abfragen für bessere Performance
- **Caching:** Intelligentes Caching für häufig abgerufene Daten
- **Bildoptimierung:** Automatische Komprimierung von Uploads
- **Lazy Loading:** Nachladung von Inhalten bei Bedarf
- **Minifizierung:** Komprimierte CSS- und JavaScript-Dateien

## 🔍 Monitoring und Logging

Das System protokolliert automatisch:
- Benutzeraktivitäten
- Systemfehler
- Sicherheitsereignisse
- Performance-Metriken

## 📈 Skalierbarkeit

Das CMS ist für Wachstum ausgelegt:
- Modulare Architektur
- Erweiterbare Datenbankstruktur
- API-ready für externe Integrationen
- Cloud-kompatibel

## 🆘 Support

Bei Fragen oder Problemen:
1. Überprüfen Sie die Log-Dateien
2. Kontaktieren Sie den Systemadministrator
3. Dokumentation in der `docs/` Ordner

## 📝 Changelog

### Version 1.0.0 (Aktuell)
- Vollständiges Admin-Panel
- Zweisprachige Inhaltsverwaltung
- Bewerbungsverwaltung
- Medienverwaltung
- Responsive Design
- Sicherheitsfeatures

## 📄 Lizenz

Dieses CMS wurde speziell für DEVI Career Solutions entwickelt.

---

**Entwickelt für DEVI Career Solutions GmbH**
*Vermittlung vietnamesischer Fachkräfte nach Deutschland* 