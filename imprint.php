<?php
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('imprint-title'); ?> - DEVI Career Solutions GmbH</title>
    <meta name="description" content="<?php echo t('imprint-meta-desc'); ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://devi-manpower.com/imprint.php">
    <meta property="og:title" content="<?php echo t('imprint-title'); ?> - DEVI Career Solutions GmbH">
    <meta property="og:description" content="<?php echo t('imprint-meta-desc'); ?>">
    <meta property="og:image" content="https://devi-manpower.com/Logo.png">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://devi-manpower.com/imprint.php">
    <meta property="twitter:title" content="<?php echo t('imprint-title'); ?> - DEVI Career Solutions GmbH">
    <meta property="twitter:description" content="<?php echo t('imprint-meta-desc'); ?>">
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
                        <i class="fas fa-gavel"></i>
                        <span><?php echo t('imprint-badge'); ?></span>
                    </div>
                    
                    <h1 class="hero-title"><?php echo t('imprint-title'); ?></h1>
                    <p class="hero-subtitle"><?php echo t('imprint-subtitle'); ?></p>
                    <p class="hero-description"><?php echo t('imprint-description'); ?></p>
                </div>
                
                <div class="hero-visual">
                    <div class="hero-image-container">
                        <img src="Berlin 1.jpg" alt="<?php echo t('imprint-hero-alt'); ?>" class="hero-main-image">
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
                <h2>Angaben gemäß § 5 TMG</h2>
                <div class="company-info">
                    <p><strong>DEVI Career Solutions GmbH</strong></p>
                    <p>Chemnitzer Str. 200<br>
                    12621 Berlin<br>
                    Deutschland</p>
                </div>
            </div>

            <div class="legal-section">
                <h2>Vertreten durch</h2>
                <p>Tobias Vu<br>
                Geschäftsführer</p>
            </div>

            <div class="legal-section">
                <h2>Kontakt</h2>
                <div class="contact-info">
                    <p><strong>Telefon:</strong> +49 30 22 56 7459</p>
                    <p><strong>E-Mail:</strong> contact@devi-manpower.com</p>
                    <p><strong>Website:</strong> www.devi-manpower.com</p>
                </div>
            </div>

            <div class="legal-section">
                <h2>Registereintrag</h2>
                <p>Eintragung im Handelsregister<br>
                Registergericht: Amtsgericht Berlin-Charlottenburg<br>
                Registernummer: HRB 452032</p>
            </div>

            <div class="legal-section">
                <h2>Umsatzsteuer-ID</h2>
                <p>Umsatzsteuer-Identifikationsnummer gemäß § 27 a Umsatzsteuergesetz:<br>
                DE123456789</p>
            </div>

            <div class="legal-section">
                <h2>Berufsbezeichnung und berufsrechtliche Regelungen</h2>
                <p><strong>Berufsbezeichnung:</strong> Personalvermittler</p>
                <p><strong>Zuständige Kammer:</strong> IHK Berlin</p>
                <p><strong>Verliehen durch:</strong> Deutschland</p>
            </div>

            <div class="legal-section">
                <h2>Redaktionell verantwortlich</h2>
                <p>Tobias Vu<br>
                DEVI Career Solutions GmbH<br>
                Chemnitzer Str. 200<br>
                12621 Berlin</p>
            </div>

            <div class="legal-section">
                <h2>EU-Streitschlichtung</h2>
                <p>Die Europäische Kommission stellt eine Plattform zur Online-Streitbeilegung (OS) bereit: 
                <a href="https://ec.europa.eu/consumers/odr/" target="_blank">https://ec.europa.eu/consumers/odr/</a>.<br>
                Unsere E-Mail-Adresse finden Sie oben im Impressum.</p>
            </div>

            <div class="legal-section">
                <h2>Verbraucherstreitbeilegung/Universalschlichtungsstelle</h2>
                <p>Wir sind nicht bereit oder verpflichtet, an Streitbeilegungsverfahren vor einer 
                Verbraucherschlichtungsstelle teilzunehmen.</p>
            </div>

            <div class="legal-section">
                <h2>Haftung für Inhalte</h2>
                <p>Als Diensteanbieter sind wir gemäß § 7 Abs.1 TMG für eigene Inhalte auf diesen Seiten nach den 
                allgemeinen Gesetzen verantwortlich. Nach §§ 8 bis 10 TMG sind wir als Diensteanbieter jedoch nicht 
                unter der Verpflichtung, übermittelte oder gespeicherte fremde Informationen zu überwachen oder nach 
                Umständen zu forschen, die auf eine rechtswidrige Tätigkeit hinweisen.</p>
                
                <p>Verpflichtungen zur Entfernung oder Sperrung der Nutzung von Informationen nach den allgemeinen 
                Gesetzen bleiben hiervon unberührt. Eine diesbezügliche Haftung ist jedoch erst ab dem Zeitpunkt 
                der Kenntnis einer konkreten Rechtsverletzung möglich. Bei Bekanntwerden von entsprechenden 
                Rechtsverletzungen werden wir diese Inhalte umgehend entfernen.</p>
            </div>

            <div class="legal-section">
                <h2>Haftung für Links</h2>
                <p>Unser Angebot enthält Links zu externen Websites Dritter, auf deren Inhalte wir keinen Einfluss haben. 
                Deshalb können wir für diese fremden Inhalte auch keine Gewähr übernehmen. Für die Inhalte der 
                verlinkten Seiten ist stets der jeweilige Anbieter oder Betreiber der Seiten verantwortlich. Die 
                verlinkten Seiten wurden zum Zeitpunkt der Verlinkung auf mögliche Rechtsverstöße überprüft. 
                Rechtswidrige Inhalte waren zum Zeitpunkt der Verlinkung nicht erkennbar.</p>
                
                <p>Eine permanente inhaltliche Kontrolle der verlinkten Seiten ist jedoch ohne konkrete Anhaltspunkte 
                einer Rechtsverletzung nicht zumutbar. Bei Bekanntwerden von Rechtsverletzungen werden wir derartige 
                Links umgehend entfernen.</p>
            </div>

            <div class="legal-section">
                <h2>Urheberrecht</h2>
                <p>Die durch die Seitenbetreiber erstellten Inhalte und Werke auf diesen Seiten unterliegen dem deutschen 
                Urheberrecht. Die Vervielfältigung, Bearbeitung, Verbreitung und jede Art der Verwertung außerhalb der 
                Grenzen des Urheberrechtes bedürfen der schriftlichen Zustimmung des jeweiligen Autors bzw. Erstellers. 
                Downloads und Kopien dieser Seite sind nur für den privaten, nicht kommerziellen Gebrauch gestattet.</p>
                
                <p>Soweit die Inhalte auf dieser Seite nicht vom Betreiber erstellt wurden, werden die Urheberrechte 
                Dritter beachtet. Insbesondere werden Inhalte Dritter als solche gekennzeichnet. Sollten Sie trotzdem 
                auf eine Urheberrechtsverletzung aufmerksam werden, bitten wir um einen entsprechenden Hinweis. Bei 
                Bekanntwerden von Rechtsverletzungen werden wir derartige Inhalte umgehend entfernen.</p>
            </div>

            <div class="legal-section">
                <h2>Bildnachweise</h2>
                <p>Die auf dieser Website verwendeten Bilder stammen von:</p>
                <ul>
                    <li>Font Awesome (Icons)</li>
                    <li>Eigene Erstellung</li>
                    <li>Stock-Fotos (falls verwendet)</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>DEVI Career Solutions GmbH</h3>
                    <p>Ihr Partner für vietnamesische Facharbeiter in Deutschland</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4><?php echo t('footer-services-title'); ?></h4>
                    <ul>
                        <li><a href="services.php#personalvermittlung"><?php echo t('nav-personalvermittlung'); ?></a></li>
                        <li><a href="services.php#it-services"><?php echo t('nav-it-services'); ?></a></li>
                        <li><a href="services.php#geschaefte"><?php echo t('nav-geschaefte'); ?></a></li>
                        <li><a href="services.php#sprachzentren"><?php echo t('nav-sprachkurse'); ?></a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4><?php echo t('footer-pages-title'); ?></h4>
                    <ul>
                        <li><a href="index.php"><?php echo t('nav-home'); ?></a></li>
                        <li><a href="about.php"><?php echo t('nav-about'); ?></a></li>
                        <li><a href="services.php"><?php echo t('nav-services'); ?></a></li>
                        <li><a href="jobs.php"><?php echo t('nav-jobs'); ?></a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4><?php echo t('footer-contact-title'); ?></h4>
                    <p>+49 30 22 56 7459</p>
                    <p>contact@devi-manpower.com</p>
                    <p><?php echo t('footer-address'); ?></p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 DEVI Career Solutions GmbH. <?php echo t('footer-rights'); ?></p>
                <div class="footer-links">
                    <a href="privacy.php"><?php echo t('footer-privacy'); ?></a>
                    <a href="terms.php"><?php echo t('footer-terms'); ?></a>
                    <a href="imprint.php"><?php echo t('footer-imprint'); ?></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html> 