# News CMS Integration

## Übersicht

Die News-Funktionalität ist jetzt vollständig mit dem CMS synchronisiert. Sowohl die News-Seite (`news.php`) als auch die Featured News auf der Startseite (`index.php`) laden automatisch News aus der Datenbank.

## Installation

### 1. Datenbank-Setup

Führen Sie das SQL-Script aus, um die News-Tabelle zu erstellen:

```sql
-- Führen Sie die Datei database/news-table.sql aus
-- oder kopieren Sie den Inhalt in Ihre MySQL-Datenbank
```

### 2. Dateien

Die folgenden Dateien wurden erstellt/aktualisiert:

- `includes/functions.php` - News-Funktionen hinzugefügt
- `api/news.php` - API-Endpoint für News
- `js/news.js` - JavaScript für News-Integration
- `database/news-table.sql` - Datenbankstruktur
- `news.php` - JavaScript eingebunden
- `index.php` - JavaScript eingebunden

## Funktionen

### News-Funktionen (PHP)

- `getNews($limit, $category, $featured)` - Alle News abrufen
- `getFeaturedNews($limit)` - Featured News abrufen
- `getLatestNews($limit)` - Neueste News abrufen
- `getNewsByCategory($category, $limit)` - News nach Kategorie
- `getNewsById($id)` - Einzelne News abrufen
- `getNewsCategories()` - Alle Kategorien abrufen
- `getRelatedNews($id, $category, $limit)` - Ähnliche News
- `formatNewsDate($date)` - Datum formatieren

### API-Endpoints

- `GET /api/news.php?action=featured&limit=3` - Featured News
- `GET /api/news.php?action=latest&limit=6` - Neueste News
- `GET /api/news.php?action=category&category=Karriere&limit=10` - News nach Kategorie
- `GET /api/news.php?action=single&id=1` - Einzelne News
- `GET /api/news.php?action=categories` - Alle Kategorien
- `GET /api/news.php?action=related&id=1&category=Karriere&limit=3` - Ähnliche News

### JavaScript-Funktionen

- `NewsManager` Klasse für News-Management
- Automatisches Laden von Featured News auf der Startseite
- Automatisches Laden aller News auf der News-Seite
- Dynamische News-Karten-Generierung

## Verwendung

### Auf der Startseite

Die Featured News werden automatisch geladen:

```html
<section class="latest-news">
    <div class="news-grid">
        <!-- News werden automatisch geladen -->
    </div>
</section>
```

### Auf der News-Seite

Alle News werden automatisch geladen:

```html
<div class="news-grid" id="news-container">
    <!-- News werden automatisch geladen -->
</div>
```

### Manuelles Laden

```javascript
// Featured News laden
newsManager.loadFeaturedNews(container, 3);

// Neueste News laden
newsManager.loadLatestNews(container, 6);

// News nach Kategorie laden
newsManager.loadNewsByCategory(container, 'Karriere', 10);
```

## Datenbankstruktur

### News-Tabelle

```sql
CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `title_vn` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `content_vn` text DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `excerpt_vn` text DEFAULT NULL,
  `category` varchar(100) DEFAULT 'Allgemein',
  `image_url` varchar(500) DEFAULT NULL,
  `featured` tinyint(1) DEFAULT 0,
  `status` enum('draft','published','archived') DEFAULT 'draft',
  `author_id` int(11) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `published_at` timestamp NULL DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(500) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `view_count` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
);
```

## CMS-Integration

### News im Admin-Panel verwalten

1. Gehen Sie zu `http://localhost/admin/index.php`
2. Wählen Sie "News" aus dem Menü
3. Erstellen, bearbeiten oder löschen Sie News-Einträge
4. Markieren Sie News als "Featured" für die Startseite
5. Setzen Sie den Status auf "Published" für die Veröffentlichung

### Bilinguale Unterstützung

- `title` / `title_vn` - Titel auf Deutsch/Vietnamesisch
- `content` / `content_vn` - Inhalt auf Deutsch/Vietnamesisch
- `excerpt` / `excerpt_vn` - Zusammenfassung auf Deutsch/Vietnamesisch

### Kategorien

Vordefinierte Kategorien:
- Karriere
- Bildung
- Relocation
- Partnerschaft
- Erfolg
- Industrie
- Allgemein

## Beispiel-News

Das System kommt mit 6 Beispiel-News-Einträgen:

1. **Die Zukunft der Arbeit in Deutschland** (Featured)
2. **Deutsch lernen für den Berufserfolg** (Featured)
3. **Umzug nach Deutschland: Ein kompletter Guide** (Featured)
4. **Neue Partnerschaft mit führendem IT-Unternehmen**
5. **Erfolgreiche Vermittlung: 50+ Fachkräfte in 2024**
6. **Industrie 4.0: Chancen für vietnamesische Ingenieure**

## Anpassungen

### CSS-Styling

Die News-Karten verwenden die bestehenden CSS-Klassen:
- `.news-card` - Hauptcontainer
- `.news-image` - Bildbereich
- `.news-content` - Inhaltsbereich
- `.news-category` - Kategorie-Badge
- `.news-link` - Weiterlesen-Link

### JavaScript-Anpassungen

Um das Verhalten zu ändern, bearbeiten Sie `js/news.js`:
- API-Endpoint ändern
- Anzahl der News pro Seite
- Karten-Layout anpassen
- Zusätzliche Funktionen hinzufügen

## Fehlerbehebung

### News werden nicht geladen

1. Überprüfen Sie die Datenbankverbindung
2. Stellen Sie sicher, dass die News-Tabelle existiert
3. Überprüfen Sie die Browser-Konsole auf JavaScript-Fehler
4. Testen Sie die API direkt: `http://localhost/api/news.php?action=featured`

### API-Fehler

1. Überprüfen Sie die Datei `api/news.php`
2. Stellen Sie sicher, dass `includes/functions.php` korrekt eingebunden ist
3. Überprüfen Sie die Datenbankverbindung in `includes/database.php`

### JavaScript-Fehler

1. Überprüfen Sie, ob `js/news.js` korrekt geladen wird
2. Stellen Sie sicher, dass die Container-Elemente existieren
3. Überprüfen Sie die Browser-Konsole auf Fehler

## Nächste Schritte

1. **News-Detail-Seite**: Erstellen Sie `news-detail.php` für einzelne News-Artikel
2. **Kategorie-Filter**: Implementieren Sie Filter-Funktionalität auf der News-Seite
3. **Pagination**: Fügen Sie Seitenzahlen für große News-Listen hinzu
4. **Suche**: Implementieren Sie eine News-Suchfunktion
5. **RSS-Feed**: Erstellen Sie einen RSS-Feed für News-Updates 