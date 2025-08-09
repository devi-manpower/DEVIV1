<?php
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('privacy-title'); ?> - DEVI Career Solutions GmbH</title>
    <meta name="description" content="<?php echo t('privacy-meta-desc'); ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://devi-manpower.com/privacy.php">
    <meta property="og:title" content="<?php echo t('privacy-title'); ?> - DEVI Career Solutions GmbH">
    <meta property="og:description" content="<?php echo t('privacy-meta-desc'); ?>">
    <meta property="og:image" content="https://devi-manpower.com/Logo.png">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://devi-manpower.com/privacy.php">
    <meta property="twitter:title" content="<?php echo t('privacy-title'); ?> - DEVI Career Solutions GmbH">
    <meta property="twitter:description" content="<?php echo t('privacy-meta-desc'); ?>">
    <meta property="twitter:image" content="https://devi-manpower.com/Logo.png">
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="Logo.png">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-background">
            <div class="hero-overlay"></div>
            <div class="hero-pattern"></div>
        </div>
        
        <div class="container">
            <div class="hero-container">
                <div class="hero-content">
                    <div class="hero-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span><?php echo t('privacy-badge'); ?></span>
                    </div>
                    
                    <h1 class="hero-title"><?php echo t('privacy-title'); ?></h1>
                    <p class="hero-subtitle"><?php echo t('privacy-subtitle'); ?></p>
                    <p class="hero-description"><?php echo t('privacy-description'); ?></p>
                </div>
                
                <div class="hero-visual">
                    <div class="hero-image-container">
                        <img src="Berlin 1.jpg" alt="<?php echo t('privacy-hero-alt'); ?>" class="hero-main-image">
                        <div class="hero-image-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Legal Content -->
    <section class="legal-content">
        <div class="container">
            <div class="legal-section">
                <h2>1. Datenschutz auf einen Blick</h2>
                <h3>Allgemeine Hinweise</h3>
                <p>Die folgenden Hinweise geben einen einfachen Überblick darüber, was mit Ihren personenbezogenen Daten 
                passiert, wenn Sie diese Website besuchen. Personenbezogene Daten sind alle Daten, mit denen Sie 
                persönlich identifiziert werden können. Ausführliche Informationen zum Thema Datenschutz entnehmen 
                Sie unserer unter diesem Text aufgeführten Datenschutzerklärung.</p>
            </div>

            <div class="legal-section">
                <h2>2. Datenerfassung auf dieser Website</h2>
                <h3>Wer ist verantwortlich für die Datenerfassung auf dieser Website?</h3>
                <p>Die Datenverarbeitung auf dieser Website erfolgt durch den Websitebetreiber. Dessen Kontaktdaten 
                können Sie dem Abschnitt "Hinweis zur Verantwortlichen Stelle" in dieser Datenschutzerklärung entnehmen.</p>
                
                <h3>Wie erfassen wir Ihre Daten?</h3>
                <p>Ihre Daten werden zum einen dadurch erhoben, dass Sie uns diese mitteilen. Hierbei kann es sich z. B. 
                um Daten handeln, die Sie in ein Kontaktformular eingeben.</p>
                
                <p>Andere Daten werden automatisch oder nach Ihrer Einwilligung beim Besuch der Website durch unsere 
                IT-Systeme erfasst. Das sind vor allem technische Daten (z. B. Internetbrowser, Betriebssystem oder 
                Uhrzeit des Seitenaufrufs). Die Erfassung dieser Daten erfolgt automatisch, sobald Sie diese Website betreten.</p>
            </div>

            <div class="legal-section">
                <h2>3. Hosting</h2>
                <p>Wir hosten die Inhalte unserer Website bei folgendem Anbieter:</p>
                <p><strong>All-Inkl</strong><br>
                Neue Medien Münnich<br>
                Hauptstraße 68<br>
                02742 Friedersdorf<br>
                Deutschland</p>
                
                <p>All-Inkl ist ein Dienst der All-Inkl.com - Neue Medien Münnich. Weitere Informationen finden Sie in 
                der Datenschutzerklärung von All-Inkl: <a href="https://all-inkl.com/datenschutz/" target="_blank">https://all-inkl.com/datenschutz/</a></p>
            </div>

            <div class="legal-section">
                <h2>4. Allgemeine Hinweise und Pflichtinformationen</h2>
                <h3>Datenschutz</h3>
                <p>Die Betreiber dieser Seiten nehmen den Schutz Ihrer persönlichen Daten sehr ernst. Wir behandeln 
                Ihre personenbezogenen Daten vertraulich und entsprechend den gesetzlichen Datenschutzvorschriften 
                sowie dieser Datenschutzerklärung.</p>
                
                <p>Wenn Sie diese Website benutzen, werden verschiedene personenbezogene Daten erhoben. 
                Personenbezogene Daten sind Daten, mit denen Sie persönlich identifiziert werden können. 
                Die vorliegende Datenschutzerklärung erläutert, welche Daten wir erheben und wofür wir sie nutzen. 
                Sie erläutert auch, wie und zu welchem Zweck das geschieht.</p>
            </div>

            <div class="legal-section">
                <h2>5. Datenerfassung auf dieser Website</h2>
                <h3>Kontaktformular</h3>
                <p>Wenn Sie uns per Kontaktformular Anfragen zukommen lassen, werden Ihre Angaben aus dem Anfrageformular 
                inklusive der von Ihnen dort angegebenen Kontaktdaten zwecks Bearbeitung der Anfrage und für den Fall 
                von Anschlussfragen bei uns gespeichert. Diese Daten geben wir nicht ohne Ihre Einwilligung weiter.</p>
                
                <p>Die Verarbeitung dieser Daten erfolgt auf Grundlage von Art. 6 Abs. 1 lit. b DSGVO, sofern Ihre 
                Anfrage mit der Erfüllung eines Vertrags zusammenhängt oder zur Durchführung vorvertraglicher Maßnahmen 
                erforderlich ist. In allen übrigen Fällen beruht die Verarbeitung auf unserem berechtigten Interesse 
                an der effektiven Bearbeitung der an uns gerichteten Anfragen (Art. 6 Abs. 1 lit. f DSGVO) oder auf 
                Ihrer Einwilligung (Art. 6 Abs. 1 lit. a DSGVO) sofern diese abgefragt wurde.</p>
                
                <p>Die von Ihnen im Kontaktformular eingegebenen Daten verbleiben bei uns, bis Sie uns zur Löschung 
                auffordern, Ihre Einwilligung zur Speicherung widerrufen oder der Zweck für die Datenspeicherung 
                entfällt (z. B. nach abgeschlossener Bearbeitung Ihrer Anfrage). Zwingende gesetzliche Bestimmungen 
                – insbesondere Aufbewahrungsfristen – bleiben unberührt.</p>
            </div>

            <div class="legal-section">
                <h2>6. Newsletter</h2>
                <p>Wenn Sie den auf der Website angebotenen Newsletter beziehen möchten, benötigen wir von Ihnen eine 
                E-Mail-Adresse sowie Informationen, welche uns die Überprüfung gestatten, dass Sie der Inhaber der 
                angegebenen E-Mail-Adresse sind und mit dem Empfang des Newsletters einverstanden sind (sog. 
                Double-Opt-In). Weitere Daten werden nicht bzw. nur auf freiwilliger Basis erhoben. Diese Daten 
                verwenden wir ausschließlich für den Versand der angeforderten Informationen.</p>
                
                <p>Die Verarbeitung der in das Newsletter-Anmeldeformular eingegebenen Daten erfolgt ausschließlich 
                auf Grundlage Ihrer Einwilligung (Art. 6 Abs. 1 lit. a DSGVO). Die erteilte Einwilligung zur 
                Speicherung der Daten, der E-Mail-Adresse sowie deren Nutzung zum Versand des Newsletters können 
                Sie jederzeit widerrufen, etwa über den "Austragen"-Link im Newsletter. Die Rechtmäßigkeit der 
                bereits erfolgten Datenverarbeitungsvorgänge bleibt vom Widerruf unberührt.</p>
            </div>

            <div class="legal-section">
                <h2>7. Plugins und Tools</h2>
                <h3>Google Fonts (lokales Hosting)</h3>
                <p>Diese Seite nutzt zur einheitlichen Darstellung von Schriftarten so genannte "Google Fonts", 
                die von der Google Ireland Limited bereitgestellt werden. Die Google Fonts sind lokal installiert. 
                Eine Verbindung zu Servern von Google findet dabei nicht statt.</p>
                
                <p>Weitere Informationen zu Google Fonts finden Sie unter <a href="https://developers.google.com/fonts/faq" target="_blank">https://developers.google.com/fonts/faq</a> 
                und in der Datenschutzerklärung von Google: <a href="https://policies.google.com/privacy?hl=de" target="_blank">https://policies.google.com/privacy?hl=de</a>.</p>
            </div>

            <div class="legal-section">
                <h2>8. Ihre Rechte</h2>
                <p>Sie haben folgende Rechte:</p>
                <ul>
                    <li>Recht auf Auskunft über Ihre bei uns gespeicherten personenbezogenen Daten</li>
                    <li>Recht auf Berichtigung unrichtiger oder unvollständiger Daten</li>
                    <li>Recht auf Löschung Ihrer bei uns gespeicherten Daten</li>
                    <li>Recht auf Einschränkung der Datenverarbeitung</li>
                    <li>Recht auf Datenübertragbarkeit</li>
                    <li>Widerspruchsrecht gegen die Verarbeitung Ihrer Daten bei uns</li>
                    <li>Recht auf Beschwerde bei einer Aufsichtsbehörde</li>
                </ul>
            </div>

            <div class="legal-section">
                <h2>9. Kontakt</h2>
                <p>Bei Fragen zur Erhebung, Verarbeitung oder Nutzung Ihrer personenbezogenen Daten wenden Sie sich bitte an:</p>
                <p><strong>DEVI Career Solutions GmbH</strong><br>
                Chemnitzer Str. 200<br>
                12621 Berlin<br>
                Deutschland<br>
                Telefon: +49 30 22 56 7459<br>
                E-Mail: contact@devi-manpower.com</p>
            </div>

            <div class="legal-section">
                <h2>10. Änderungen</h2>
                <p>Wir behalten uns vor, diese Datenschutzerklärung anzupassen, damit sie stets den aktuellen 
                rechtlichen Anforderungen entspricht oder um Änderungen unserer Leistungen in der Datenschutzerklärung 
                umzusetzen, z. B. bei der Einführung neuer Services.</p>
            </div>

            <div class="legal-section">
                <h2>Stand der Datenschutzerklärung</h2>
                <p>Diese Datenschutzerklärung gilt ab dem 01.01.2025.</p>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
<?php include 'includes/cookie-consent.php'; ?>
    <script src="script.js"></script>
</body>
</html> 