# DEVI CMS - Zweisprachige Jobs-Funktionalität

## Übersicht

Das DEVI CMS unterstützt jetzt vollständig zweisprachige Job-Stellenangebote in **Deutsch** und **Vietnamesisch**. Diese Funktion wurde speziell für die Vermittlung vietnamesischer Fachkräfte nach Deutschland entwickelt.

## Implementierte Features

### 1. Zweisprachige Job-Felder

**Deutsche Felder:**
- Stellentitel (Deutsch)
- Unternehmen (Deutsch)
- Standort (Deutsch)
- Gehalt (Deutsch)
- Beschreibung (Deutsch)
- Anforderungen (Deutsch)
- Vorteile (Deutsch)

**Vietnamesische Felder:**
- Stellentitel (Vietnamesisch)
- Unternehmen (Vietnamesisch)
- Standort (Vietnamesisch)
- Gehalt (Vietnamesisch)
- Beschreibung (Vietnamesisch)
- Anforderungen (Vietnamesisch)
- Vorteile (Vietnamesisch)

**Gemeinsame Felder:**
- Kontakt-E-Mail
- Kontakt-Telefon
- Status (Aktiv/Entwurf/Geschlossen)
- Hervorgehoben (Featured)

### 2. Admin-Panel Erweiterungen

#### Jobs-Verwaltung
- **Zweisprachige Eingabeformulare** mit separaten Bereichen für jede Sprache
- **Sprach-Toggle** für einfache Navigation zwischen den Sprachen
- **Validierung** aller Pflichtfelder in beiden Sprachen
- **Vorschau** der Jobs in beiden Sprachen

#### Jobs-Liste
- **Zweisprachige Anzeige** mit deutschen und vietnamesischen Informationen
- **Hervorgehobene Jobs** mit spezieller Kennzeichnung
- **Status-Badges** für aktive, entworfene und geschlossene Stellen
- **Responsive Design** für alle Bildschirmgrößen

### 3. Datenbank-Schema

Die `jobs`-Tabelle wurde erweitert um vietnamesische Felder:

```sql
CREATE TABLE jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,                    -- Deutsch
    title_vn VARCHAR(255) NULL,                     -- Vietnamesisch
    company VARCHAR(255) NOT NULL,                  -- Deutsch
    company_vn VARCHAR(255) NULL,                   -- Vietnamesisch
    location VARCHAR(255) NOT NULL,                 -- Deutsch
    location_vn VARCHAR(255) NULL,                  -- Vietnamesisch
    salary VARCHAR(255) NULL,                       -- Deutsch
    salary_vn VARCHAR(255) NULL,                    -- Vietnamesisch
    description TEXT NOT NULL,                      -- Deutsch
    description_vn TEXT NULL,                       -- Vietnamesisch
    requirements TEXT NULL,                         -- Deutsch
    requirements_vn TEXT NULL,                      -- Vietnamesisch
    benefits TEXT NULL,                             -- Deutsch
    benefits_vn TEXT NULL,                          -- Vietnamesisch
    contact_email VARCHAR(255) NULL,
    contact_phone VARCHAR(50) NULL,
    status ENUM('active', 'draft', 'closed') DEFAULT 'draft',
    is_featured BOOLEAN DEFAULT FALSE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## Verwendung

### 1. Neuen Job erstellen

1. **Admin-Panel öffnen**: `http://localhost/admin/index.php`
2. **Jobs-Sektion** auswählen
3. **"Neuer Job"** Button klicken
4. **Deutsche Felder** ausfüllen (alle Pflichtfelder)
5. **Vietnamesische Felder** ausfüllen (alle Pflichtfelder)
6. **Gemeinsame Felder** ergänzen (optional)
7. **Speichern**

### 2. Job bearbeiten

1. **Job aus der Liste** auswählen
2. **Zweisprachige Felder** bearbeiten
3. **Änderungen speichern**

### 3. Job-Status verwalten

- **Aktiv**: Job ist öffentlich sichtbar
- **Entwurf**: Job ist nur im Admin-Panel sichtbar
- **Geschlossen**: Job ist archiviert

### 4. Jobs hervorheben

- **Checkbox "Als hervorgehoben markieren"** aktivieren
- Hervorgehobene Jobs werden speziell gekennzeichnet

## Test-Dateien

### 1. Zweisprachige Jobs-Demo
**URL**: `http://localhost/admin/test-bilingual-jobs.php`

**Features:**
- Sprach-Toggle zwischen Deutsch und Vietnamesisch
- Live-Vorschau der Jobs in beiden Sprachen
- Responsive Design
- Interaktive Job-Karten

### 2. Admin-Panel Integration
**URL**: `http://localhost/admin/index.php`

**Features:**
- Vollständige Jobs-Verwaltung
- Zweisprachige Eingabeformulare
- Jobs-Liste mit zweisprachigen Informationen

## Technische Details

### 1. Frontend (JavaScript)

**Erweiterte Funktionen:**
- `editJob()`: Lädt Job-Daten in zweisprachige Formulare
- `clearJobForm()`: Leert alle Felder (deutsch und vietnamesisch)
- `switchLanguage()`: Wechselt zwischen Sprachen in der Demo

### 2. Backend (PHP)

**Erweiterte Funktionen:**
- `saveJob()`: Verarbeitet zweisprachige Job-Daten
- `getJobs()`: Lädt Jobs mit vietnamesischen Feldern
- Validierung aller Pflichtfelder in beiden Sprachen

### 3. CSS-Styling

**Neue Styles:**
- `.language-section`: Container für Sprachbereiche
- `.job-subtitle`: Vietnamesische Untertitel
- `.featured-badge`: Kennzeichnung hervorgehobener Jobs
- `.checkbox-label`: Styling für Checkboxen

## Beispiel-Jobs

### Softwareentwickler (m/w/d)
- **Deutsch**: "Softwareentwickler (m/w/d)"
- **Vietnamesisch**: "Lập trình viên phần mềm (m/w/d)"
- **Unternehmen**: TechCorp GmbH
- **Standort**: München
- **Gehalt**: 4.500 - 5.400 € monatlich brutto

### Krankenpfleger (m/w/d)
- **Deutsch**: "Krankenpfleger (m/w/d)"
- **Vietnamesisch**: "Điều dưỡng viên (m/w/d)"
- **Unternehmen**: Charité Universitätsmedizin
- **Standort**: Berlin
- **Gehalt**: 3.800 - 4.600 € monatlich brutto

## Responsive Design

Die zweisprachige Jobs-Funktionalität ist vollständig responsive:

- **Desktop**: Zweispaltige Anzeige mit vollständigen Informationen
- **Tablet**: Angepasste Layouts für mittlere Bildschirme
- **Mobile**: Einspaltige Anzeige mit optimierten Touch-Interfaces

## Browser-Unterstützung

- **Chrome**: Vollständig unterstützt
- **Firefox**: Vollständig unterstützt
- **Safari**: Vollständig unterstützt
- **Edge**: Vollständig unterstützt
- **Mobile Browser**: Vollständig unterstützt

## Zukünftige Erweiterungen

1. **Automatische Übersetzung** mit KI-Unterstützung
2. **Mehrsprachige PDF-Exporte** für Job-Stellenangebote
3. **Sprach-spezifische Bewerbungsformulare**
4. **Mehrsprachige E-Mail-Benachrichtigungen**
5. **Sprach-Filter** für Job-Suchen

## Support

Bei Fragen oder Problemen mit der zweisprachigen Jobs-Funktionalität:

1. **Dokumentation prüfen**: Diese README-Datei
2. **Test-Dateien verwenden**: `test-bilingual-jobs.php`
3. **Admin-Panel prüfen**: `index.php` Jobs-Sektion
4. **Datenbank-Schema prüfen**: `database.sql`

---

**DEVI CMS - Zweisprachige Jobs-Funktionalität**  
*Entwickelt für die Vermittlung vietnamesischer Fachkräfte nach Deutschland* 