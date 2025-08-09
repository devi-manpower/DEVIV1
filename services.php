<?php
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('services-title'); ?> - DEVI Career Solutions GmbH</title>
    <meta name="description" content="<?php echo t('services-subtitle'); ?>">
    <meta name="keywords" content="DEVI Career Solutions, Dienstleistungen, Personalvermittlung, IT Services, Geschäftsberatung, Sprachkurse, Coaching, Relocation">
    <meta name="author" content="DEVI Career Solutions GmbH">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://devi-career-solutions.de/services.php">
    <meta property="og:title" content="<?php echo t('services-title'); ?>">
    <meta property="og:description" content="<?php echo t('services-subtitle'); ?>">
    <meta property="og:image" content="https://devi-career-solutions.de/Logo.png">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://devi-career-solutions.de/services.php">
    <meta property="twitter:title" content="<?php echo t('services-title'); ?>">
    <meta property="twitter:description" content="<?php echo t('services-subtitle'); ?>">
    <meta property="twitter:image" content="https://devi-career-solutions.de/Logo.png">

    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="Logo.png">
    

</head>
<body>
<?php include 'includes/header.php'; ?>



<!-- Main Content -->
<main>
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
                        <i class="fas fa-cogs"></i>
                        <span><?php echo t('services-badge'); ?></span>
                    </div>
                    
                    <h1 class="hero-title"><?php echo t('services-title'); ?></h1>
                    <p class="hero-subtitle"><?php echo t('services-subtitle'); ?></p>
                    <p class="hero-description">Von der Personalvermittlung bis zur Relocation-Unterstützung - wir begleiten Sie auf Ihrem Weg nach Deutschland.</p>
                    
                    <div class="hero-actions">
                        <a href="contact.php" class="btn btn-primary"><?php echo t('services-cta'); ?></a>
                        <a href="jobs.php" class="btn btn-secondary"><?php echo t('hero-cta-secondary'); ?></a>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <div class="hero-image-container">
                        <img src="a_modern_office_se_image_.jpg" alt="DEVI Services" class="hero-main-image">
                        <div class="hero-image-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Main Section -->
    <section class="services-main-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-cogs"></i>
                    <span><?php echo t('services-badge'); ?></span>
                </div>
                <h2 class="section-title"><?php echo t('services-title'); ?></h2>
                <p class="section-subtitle">Entdecken Sie unsere umfassenden Lösungen für Ihre Karriere in Deutschland</p>
            </div>
            
            <div class="services-main-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3><?php echo t('service-1-title'); ?></h3>
                    <p><?php echo t('service-1-desc'); ?></p>
                    <a href="services/personalvermittlung.php" class="service-link">Mehr erfahren <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3><?php echo t('service-2-title'); ?></h3>
                    <p><?php echo t('service-2-desc'); ?></p>
                    <a href="services/it-services.php" class="service-link">Mehr erfahren <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3><?php echo t('service-3-title'); ?></h3>
                    <p><?php echo t('service-3-desc'); ?></p>
                    <a href="services/geschaefte.php" class="service-link">Mehr erfahren <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-language"></i>
                    </div>
                    <h3><?php echo t('service-4-title'); ?></h3>
                    <p><?php echo t('service-4-desc'); ?></p>
                    <a href="services/sprachkurse.php" class="service-link">Mehr erfahren <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3><?php echo t('service-5-title'); ?></h3>
                    <p><?php echo t('service-5-desc'); ?></p>
                    <a href="services/coaching.php" class="service-link">Mehr erfahren <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-plane"></i>
                    </div>
                    <h3><?php echo t('service-6-title'); ?></h3>
                    <p><?php echo t('service-6-desc'); ?></p>
                    <a href="services/relocation.php" class="service-link">Mehr erfahren <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="services-advantages-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-star"></i>
                    <span><?php echo t('services-badge'); ?></span>
                </div>
                <h2 class="section-title"><?php echo t('services-advantages-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('services-advantages-subtitle'); ?></p>
            </div>
            
            <div class="services-advantages-grid">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3><?php echo t('services-advantage-1-title'); ?></h3>
                    <p><?php echo t('services-advantage-1-desc'); ?></p>
                </div>
                
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h3><?php echo t('services-advantage-2-title'); ?></h3>
                    <p><?php echo t('services-advantage-2-desc'); ?></p>
                </div>
                
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3><?php echo t('services-advantage-3-title'); ?></h3>
                    <p><?php echo t('services-advantage-3-desc'); ?></p>
                </div>
                
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3><?php echo t('services-advantage-4-title'); ?></h3>
                    <p><?php echo t('services-advantage-4-desc'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="services-process-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-cogs"></i>
                    <span><?php echo t('services-badge'); ?></span>
                </div>
                <h2 class="section-title"><?php echo t('services-process-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('services-process-subtitle'); ?></p>
            </div>
            
            <div class="services-process-steps">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Beratung</h3>
                        <p>Erstes Gespräch zur Analyse Ihrer Anforderungen und Ziele</p>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Planung</h3>
                        <p>Entwicklung einer maßgeschneiderten Strategie für Ihren Erfolg</p>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Umsetzung</h3>
                        <p>Professionelle Durchführung aller vereinbarten Maßnahmen</p>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h3>Betreuung</h3>
                        <p>Kontinuierliche Unterstützung und Nachbetreuung</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-background">
            <div class="cta-overlay"></div>
            <div class="cta-pattern"></div>
        </div>
        
        <div class="container">
            <div class="cta-content">
                <div class="cta-header">
                    <div class="cta-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h2>Bereit für den nächsten Schritt?</h2>
                    <p>Lassen Sie uns gemeinsam Ihre Karriere in Deutschland gestalten.</p>
                </div>
                
                <div class="cta-buttons">
                    <a href="contact.php" class="btn btn-primary">Kontakt aufnehmen</a>
                    <a href="jobs.php" class="btn btn-secondary">Jobs ansehen</a>
                </div>
            </div>
        </div>
    </section>
</main>



<?php include 'includes/footer.php'; ?>
<?php include 'includes/cookie-consent.php'; ?>
<script src="script.js"></script>
</body>
</html> 