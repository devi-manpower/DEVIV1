<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEVI Career Solutions GmbH</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="header-content container">
            <a href="index.php" class="logo">
                <img src="Logo.png" alt="DEVI Logo">
                <span class="logo-text">DEVI Career Solutions</span>
            </a>
            <nav class="nav-menu">
                <li><a href="index.php" class="nav-link" data-lang-key="nav-home">Startseite</a></li>
                <li><a href="about.php" class="nav-link" data-lang-key="nav-about">Über uns</a></li>
                <li class="services-dropdown">
                    <a href="services.php" class="nav-link" data-lang-key="nav-services">Dienstleistungen <i class="fas fa-chevron-down"></i></a>
                    <div class="services-dropdown-content">
                        <a href="services/personalvermittlung.php"><i class="fas fa-user-tie"></i> <span data-lang-key="nav-services-personalvermittlung">Personalvermittlung</span></a>
                        <a href="services/sprachkurse.php"><i class="fas fa-language"></i> <span data-lang-key="nav-services-sprachkurse">Sprachkurse & Vorbereitung</span></a>
                        <a href="services/relocation.php"><i class="fas fa-plane"></i> <span data-lang-key="nav-services-relocation">Relocation & Integration</span></a>
                        <a href="services/coaching.php"><i class="fas fa-chalkboard-teacher"></i> <span data-lang-key="nav-services-coaching">Coaching & Beratung</span></a>
                        <a href="services/it-services.php"><i class="fas fa-laptop-code"></i> <span data-lang-key="nav-services-it">IT-Dienstleistungen</span></a>
                        <a href="services/geschaefte.php"><i class="fas fa-handshake"></i> <span data-lang-key="nav-services-geschaefte">Geschäftsberatung</span></a>
                    </div>
                </li>
                <li><a href="jobs.php" class="nav-link" data-lang-key="nav-jobs">Jobs</a></li>
                <li><a href="news.php" class="nav-link" data-lang-key="nav-news">News</a></li>
                <li><a href="contact.php" class="nav-link" data-lang-key="nav-contact">Kontakt</a></li>
            </nav>
            <div class="header-actions">
                <button id="language-toggle-button" class="language-toggle">VI</button>
                <button class="mobile-menu-toggle" id="mobile-menu-toggle" onclick="toggleMobileMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobile-menu">
        <div class="mobile-menu-content">
            <button class="mobile-menu-close" onclick="closeMobileMenu()">&times;</button>
            <ul class="mobile-nav-menu">
                <li><a href="index.php" class="mobile-nav-link" data-lang-key="nav-home">Startseite</a></li>
                <li><a href="about.php" class="mobile-nav-link" data-lang-key="nav-about">Über uns</a></li>
                <li class="mobile-dropdown">
                    <button class="mobile-dropdown-btn" data-lang-key="nav-services">Dienstleistungen <i class="fas fa-chevron-down"></i></button>
                    <ul class="mobile-dropdown-menu">
                        <li><a href="services/personalvermittlung.php" data-lang-key="nav-services-personalvermittlung">Personalvermittlung</a></li>
                        <li><a href="services/sprachkurse.php" data-lang-key="nav-services-sprachkurse">Sprachkurse & Vorbereitung</a></li>
                        <li><a href="services/relocation.php" data-lang-key="nav-services-relocation">Relocation & Integration</a></li>
                        <li><a href="services/coaching.php" data-lang-key="nav-services-coaching">Coaching & Beratung</a></li>
                        <li><a href="services/it-services.php" data-lang-key="nav-services-it">IT-Dienstleistungen</a></li>
                        <li><a href="services/geschaefte.php" data-lang-key="nav-services-geschaefte">Geschäftsberatung</a></li>
                    </ul>
                </li>
                <li><a href="jobs.php" class="mobile-nav-link" data-lang-key="nav-jobs">Jobs</a></li>
                <li><a href="news.php" class="mobile-nav-link" data-lang-key="nav-news">News</a></li>
                <li><a href="contact.php" class="mobile-nav-link" data-lang-key="nav-contact">Kontakt</a></li>
            </ul>
            <div class="mobile-menu-footer">
                <button id="mobile-language-toggle" class="mobile-language-toggle">VI</button>
            </div>
        </div>
    </div>
</header>