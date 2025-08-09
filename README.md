# DEVI Career Solutions GmbH - Website

Eine moderne, mehrsprachige Website für DEVI Career Solutions GmbH, ein Personaldienstleister, der vietnamesische Auszubildende und Fachkräfte nach Deutschland vermittelt.

## 🌟 Features

### Mehrsprachigkeit
- **Deutsch** und **Vietnamesisch** vollständig unterstützt
- Einfacher Sprachwechsel über den Globe-Button in der Navigation
- Automatische Speicherung der Sprachpräferenz

### Responsive Design
- Vollständig responsive für alle Geräte (Desktop, Tablet, Mobile)
- Moderne Mobile-Navigation mit Hamburger-Menü
- Optimiert für Touch-Geräte

### Moderne UI/UX
- Vietnamesische Farbpalette (Rot & Gold) mit deutschen Akzenten
- Smooth Scrolling Navigation
- Fade-in Animationen beim Scrollen
- Interaktive Hover-Effekte
- Professionelle Typografie mit Inter Font

### Funktionen
- **Hero Section** mit Call-to-Action Buttons
- **Dienstleistungen** in übersichtlichen Karten
- **Über uns** mit Statistiken und Firmengeschichte
- **Kontaktformular** mit Validierung
- **Footer** mit wichtigen Links und Informationen

## 🚀 Installation & Verwendung

### Einfache Installation
1. Alle Dateien in einen Webserver-Ordner kopieren
2. `index.html` im Browser öffnen
3. Die Website ist sofort einsatzbereit!

### Dateistruktur
```
DEVI/
├── index.html          # Hauptseite
├── styles.css          # Styling
├── script.js           # JavaScript-Funktionalität
└── README.md           # Diese Datei
```

### Lokale Entwicklung
```bash
# Einfacher HTTP-Server (Python)
python -m http.server 8000

# Oder mit Node.js
npx serve .

# Dann im Browser öffnen: http://localhost:8000
```

## 🎨 Design-System

### Farben
- **Primärfarbe**: Vietnamesisches Rot (#e31e24)
- **Sekundärfarbe**: Vietnamesisches Gold (#fdb913)
- **Akzentfarbe**: Deutsches Blau (#0066cc)
- **Text**: Dunkelgrau (#1a1a1a) und Hellgrau (#666666)

### Typografie
- **Font**: Inter (Google Fonts)
- **Gewichte**: 300, 400, 500, 600, 700
- **Responsive**: Automatische Anpassung der Schriftgrößen

### Komponenten
- **Buttons**: Primär (rot) und Sekundär (outline)
- **Cards**: Service-Karten mit Hover-Effekten
- **Forms**: Floating Labels mit Validierung
- **Navigation**: Fixed Header mit Blur-Effekt

## 📱 Responsive Breakpoints

- **Desktop**: > 768px
- **Tablet**: 768px - 480px
- **Mobile**: < 480px

## 🔧 Anpassungen

### Kontaktdaten ändern
In `index.html` die folgenden Bereiche anpassen:
```html
<!-- Telefon -->
<p>+49 123 456789</p>

<!-- E-Mail -->
<p>info@devi-career.de</p>

<!-- Adresse -->
<p>DEVI Career Solutions GmbH<br>Musterstraße 123<br>12345 Musterstadt, Deutschland</p>
```

### Farben anpassen
In `styles.css` die CSS-Variablen ändern:
```css
:root {
    --primary-color: #e31e24;    /* Vietnamesisches Rot */
    --secondary-color: #fdb913;  /* Vietnamesisches Gold */
    --accent-color: #0066cc;     /* Deutsches Blau */
}
```

### Texte bearbeiten
Alle Texte sind in `script.js` in den `translations` Objekten definiert:
```javascript
const translations = {
    de: {
        'hero-title': 'Vietnamesische Fachkräfte für Deutschland',
        // ... weitere deutsche Texte
    },
    vi: {
        'hero-title': 'Nhân lực Việt Nam cho Đức',
        // ... weitere vietnamesische Texte
    }
};
```

## 📧 Kontaktformular

Das Kontaktformular enthält:
- **Validierung**: Alle Felder müssen ausgefüllt werden
- **E-Mail-Validierung**: Überprüfung des E-Mail-Formats
- **Feedback**: Benutzerfreundliche Erfolgsmeldungen
- **Mehrsprachigkeit**: Meldungen in beiden Sprachen

### Backend-Integration
Für eine echte E-Mail-Funktionalität können Sie:
1. **PHP** mit `mail()` Funktion verwenden
2. **Node.js** mit Nodemailer
3. **Formspree** oder **Netlify Forms** für einfache Integration

## 🌐 SEO & Performance

### SEO-Optimiert
- Semantisches HTML5
- Meta-Tags für Beschreibung
- Strukturierte Daten möglich
- Optimierte Überschriften-Hierarchie

### Performance
- Minimale externe Abhängigkeiten
- Optimierte CSS und JavaScript
- Lazy Loading für Animationen
- Komprimierte Assets empfohlen

## 🔒 Sicherheit

- **XSS-Schutz**: Eingabevalidierung im Frontend
- **CSRF-Schutz**: Bei Backend-Integration erforderlich
- **HTTPS**: Für Produktionsumgebung empfohlen

## 📈 Analytics & Tracking

Für Website-Analytics können Sie hinzufügen:
- **Google Analytics 4**
- **Google Tag Manager**
- **Facebook Pixel**
- **LinkedIn Insight Tag**

## 🚀 Deployment

### Hosting-Optionen
- **Netlify**: Drag & Drop Deployment
- **Vercel**: Automatisches Deployment
- **GitHub Pages**: Kostenlos für öffentliche Repositories
- **Traditioneller Webhosting**: FTP-Upload

### Domain & SSL
- **Domain**: devi-career.de (empfohlen)
- **SSL-Zertifikat**: Kostenlos mit Let's Encrypt
- **CDN**: Cloudflare für bessere Performance

## 📞 Support

Bei Fragen oder Anpassungswünschen:
- **E-Mail**: info@devi-career.de
- **Telefon**: +49 123 456789

## 📄 Lizenz

© 2025 DEVI Career Solutions GmbH. Alle Rechte vorbehalten.

---

**Entwickelt für DEVI Career Solutions GmbH**  
*Ihr Partner für vietnamesische Fachkräfte in Deutschland* 