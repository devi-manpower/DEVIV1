<?php
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('about-title'); ?> - DEVI Career Solutions GmbH</title>
    <meta name="description" content="<?php echo t('about-description'); ?>">
    <meta name="keywords" content="DEVI Career Solutions, Über uns, Personalvermittlung, Vietnam, Deutschland, Karriere">
    <meta name="author" content="DEVI Career Solutions GmbH">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://devi-career-solutions.de/about.php">
    <meta property="og:title" content="<?php echo t('about-title'); ?>">
    <meta property="og:description" content="<?php echo t('about-description'); ?>">
    <meta property="og:image" content="https://devi-career-solutions.de/Logo.png">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://devi-career-solutions.de/about.php">
    <meta property="twitter:title" content="<?php echo t('about-title'); ?>">
    <meta property="twitter:description" content="<?php echo t('about-description'); ?>">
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
                        <i class="fas fa-users"></i>
                        <span><?php echo t('about-badge'); ?></span>
                    </div>
                    
                    <h1 class="hero-title"><?php echo t('about-title'); ?></h1>
                    <p class="hero-subtitle"><?php echo t('about-subtitle'); ?></p>
                    <p class="hero-description"><?php echo t('about-description'); ?></p>
                    
                    <div class="hero-actions">
                        <a href="contact.php" class="btn btn-primary"><?php echo t('about-cta'); ?></a>
                        <a href="services.php" class="btn btn-secondary"><?php echo t('hero-cta-secondary'); ?></a>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <div class="hero-image-container">
                        <img src="a_beautiful_landsc_image_.jpg" alt="DEVI Team" class="hero-main-image">
                        <div class="hero-image-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number" data-target="500">0</div>
                    <div class="stat-label"><?php echo t('stats-placements'); ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="100">0</div>
                    <div class="stat-label"><?php echo t('stats-companies'); ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="98">0</div>
                    <div class="stat-label"><?php echo t('stats-satisfaction'); ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="10">0</div>
                    <div class="stat-label"><?php echo t('stats-years'); ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Main Sections -->
    <section class="about-main-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-users"></i>
                    <span><?php echo t('about-badge'); ?></span>
                </div>
                <h2 class="section-title"><?php echo t('about-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('about-subtitle'); ?></p>
            </div>
            
            <div class="about-main-grid">
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3><?php echo t('about-mission-title'); ?></h3>
                    <p><?php echo t('about-mission-desc'); ?></p>
                </div>
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3><?php echo t('about-vision-title'); ?></h3>
                    <p><?php echo t('about-vision-desc'); ?></p>
                </div>
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3><?php echo t('about-story-title'); ?></h3>
                    <p><?php echo t('about-story-desc'); ?></p>
                </div>
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3><?php echo t('about-team-title'); ?></h3>
                    <p><?php echo t('about-team-desc'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Features Section -->
    <section class="about-features-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-star"></i>
                    <span><?php echo t('about-badge'); ?></span>
                </div>
                <h2 class="section-title"><?php echo t('about-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('about-subtitle'); ?></p>
            </div>
            
            <div class="about-features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div class="feature-text">
                        <h4><?php echo t('about-feature-1-title'); ?></h4>
                        <p><?php echo t('about-feature-1-desc'); ?></p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="feature-text">
                        <h4><?php echo t('about-feature-2-title'); ?></h4>
                        <p><?php echo t('about-feature-2-desc'); ?></p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <div class="feature-text">
                        <h4><?php echo t('about-feature-3-title'); ?></h4>
                        <p><?php echo t('about-feature-3-desc'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="about-process-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-cogs"></i>
                    <span><?php echo t('about-badge'); ?></span>
                </div>
                <h2 class="section-title"><?php echo t('about-process-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('about-process-desc'); ?></p>
            </div>
            
            <div class="process-steps">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3><?php echo t('about-process-1-title'); ?></h3>
                        <p><?php echo t('about-process-1-desc'); ?></p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3><?php echo t('about-process-2-title'); ?></h3>
                        <p><?php echo t('about-process-2-desc'); ?></p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3><?php echo t('about-process-3-title'); ?></h3>
                        <p><?php echo t('about-process-3-desc'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-heart"></i>
                    <span><?php echo t('about-badge'); ?></span>
                </div>
                <h2 class="section-title"><?php echo t('about-values-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('about-values-subtitle'); ?></p>
            </div>
            
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3><?php echo t('about-value-1-title'); ?></h3>
                    <p><?php echo t('about-value-1-desc'); ?></p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3><?php echo t('about-value-2-title'); ?></h3>
                    <p><?php echo t('about-value-2-desc'); ?></p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3><?php echo t('about-value-3-title'); ?></h3>
                    <p><?php echo t('about-value-3-desc'); ?></p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3><?php echo t('about-value-4-title'); ?></h3>
                    <p><?php echo t('about-value-4-desc'); ?></p>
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
                    <h2><?php echo t('cta-title'); ?></h2>
                    <p><?php echo t('cta-description'); ?></p>
                </div>
                
                <div class="cta-features">
                    <div class="cta-feature">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo t('cta-feature-1'); ?></span>
                    </div>
                    <div class="cta-feature">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo t('cta-feature-2'); ?></span>
                    </div>
                    <div class="cta-feature">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo t('cta-feature-3'); ?></span>
                    </div>
                </div>
                
                <div class="cta-buttons">
                    <a href="contact.php" class="btn btn-primary"><?php echo t('cta-primary'); ?></a>
                    <a href="services.php" class="btn btn-secondary"><?php echo t('cta-secondary'); ?></a>
                </div>
                
                <div class="cta-stats">
                    <div class="cta-stat">
                        <div class="stat-number" data-target="500">0</div>
                        <div class="stat-label"><?php echo t('cta-stat-1'); ?></div>
                    </div>
                    <div class="cta-stat">
                        <div class="stat-number" data-target="100">0</div>
                        <div class="stat-label"><?php echo t('cta-stat-2'); ?></div>
                    </div>
                    <div class="cta-stat">
                        <div class="stat-number" data-target="98">0</div>
                        <div class="stat-label"><?php echo t('cta-stat-3'); ?></div>
                    </div>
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