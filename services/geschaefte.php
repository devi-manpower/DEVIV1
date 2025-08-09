<?php
require_once '../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('service-3-title'); ?> - DEVI Career Solutions GmbH</title>
    <meta name="description" content="<?php echo t('service-3-subtitle'); ?>">
    <meta name="keywords" content="Geschäftsanbahnung, Deutschland, Vietnam, Business Development, International Partnerships, DEVI Career Solutions">
    <meta name="author" content="DEVI Career Solutions GmbH">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo t('service-3-title'); ?> - DEVI Career Solutions GmbH">
    <meta property="og:description" content="<?php echo t('service-3-subtitle'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:image" content="../Logo.png">
    
    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo t('service-3-title'); ?> - DEVI Career Solutions GmbH">
    <meta name="twitter:description" content="<?php echo t('service-3-subtitle'); ?>">
    <meta name="twitter:image" content="../Logo.png">
    
    <link rel="stylesheet" href="../styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="../Logo.png">
</head>
<body>
    <?php include '../includes/header-services.php'; ?>

    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-background"></div>
            <div class="hero-overlay"></div>
            <div class="hero-pattern"></div>
            <div class="hero-container">
                <div class="hero-content">
                    <div class="hero-badge"><?php echo t('service-3-badge'); ?></div>
                    <h1 class="hero-title"><?php echo t('service-3-title'); ?></h1>
                    <p class="hero-subtitle"><?php echo t('service-3-subtitle'); ?></p>
                    <p class="hero-description"><?php echo t('service-3-desc'); ?></p>
                    <div class="hero-actions">
                        <a href="../contact.php" class="btn btn-primary"><?php echo t('service-3-cta-primary'); ?></a>
                        <a href="#services" class="btn btn-secondary"><?php echo t('service-3-cta-secondary'); ?></a>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="hero-image-container">
                        <div class="hero-image-overlay"></div>
                        <img src="../a_modern_office_se_image_.jpg" alt="<?php echo t('service-3-title'); ?>" class="hero-main-image">
                    </div>
                </div>
            </div>
        </section>

        <!-- Header Stats -->
        <section class="header-stats">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number" data-target="<?php echo t('service-3-stat-1'); ?>">0</div>
                        <div class="stat-label"><?php echo t('service-3-stat-1-label'); ?></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-target="<?php echo t('service-3-stat-2'); ?>">0</div>
                        <div class="stat-label"><?php echo t('service-3-stat-2-label'); ?></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-target="<?php echo t('service-3-stat-3'); ?>">0</div>
                        <div class="stat-label"><?php echo t('service-3-stat-3-label'); ?></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-target="<?php echo t('service-3-stat-4'); ?>">0</div>
                        <div class="stat-label"><?php echo t('service-3-stat-4-label'); ?></div>
                    </div>
            </div>
        </div>
    </section>

        <!-- Intro Features -->
        <section class="intro-features" id="services">
        <div class="container">
                <div class="section-header">
                    <div class="section-badge"><?php echo t('service-3-features-badge'); ?></div>
                    <h2 class="section-title"><?php echo t('service-3-features-title'); ?></h2>
                    <p class="section-subtitle"><?php echo t('service-3-features-subtitle'); ?></p>
                </div>
                
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3><?php echo t('service-3-feature-1-title'); ?></h3>
                        <p><?php echo t('service-3-feature-1-desc'); ?></p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3><?php echo t('service-3-feature-2-title'); ?></h3>
                        <p><?php echo t('service-3-feature-2-desc'); ?></p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3><?php echo t('service-3-feature-3-title'); ?></h3>
                        <p><?php echo t('service-3-feature-3-desc'); ?></p>
                </div>
            </div>
        </div>
    </section>

        <!-- Service Process -->
        <section class="service-process">
        <div class="container">
            <div class="section-header">
                    <div class="section-badge"><?php echo t('service-3-process-badge'); ?></div>
                    <h2 class="section-title"><?php echo t('service-3-process-title'); ?></h2>
                    <p class="section-subtitle"><?php echo t('service-3-process-subtitle'); ?></p>
            </div>
                
                <div class="process-steps">
                    <div class="process-step">
                        <div class="step-number">1</div>
                        <h3><?php echo t('service-3-process-1-title'); ?></h3>
                        <p><?php echo t('service-3-process-1-desc'); ?></p>
                    </div>
                    
                    <div class="process-step">
                        <div class="step-number">2</div>
                        <h3><?php echo t('service-3-process-2-title'); ?></h3>
                        <p><?php echo t('service-3-process-2-desc'); ?></p>
                    </div>
                    
                    <div class="process-step">
                        <div class="step-number">3</div>
                        <h3><?php echo t('service-3-process-3-title'); ?></h3>
                        <p><?php echo t('service-3-process-3-desc'); ?></p>
                    </div>
                    
                    <div class="process-step">
                        <div class="step-number">4</div>
                        <h3><?php echo t('service-3-process-4-title'); ?></h3>
                        <p><?php echo t('service-3-process-4-desc'); ?></p>
                </div>
            </div>
        </div>
    </section>

        <!-- Business Services -->
        <section class="business-services">
        <div class="container">
            <div class="section-header">
                    <div class="section-badge"><?php echo t('service-3-business-badge'); ?></div>
                    <h2 class="section-title"><?php echo t('service-3-business-title'); ?></h2>
                    <p class="section-subtitle"><?php echo t('service-3-business-subtitle'); ?></p>
                </div>
                
                <div class="business-services-grid">
                    <div class="business-service-card">
                        <div class="business-service-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h3><?php echo t('service-3-business-1-title'); ?></h3>
                        <p><?php echo t('service-3-business-1-desc'); ?></p>
                        </div>
                    
                    <div class="business-service-card">
                        <div class="business-service-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3><?php echo t('service-3-business-2-title'); ?></h3>
                        <p><?php echo t('service-3-business-2-desc'); ?></p>
            </div>
            
                    <div class="business-service-card">
                        <div class="business-service-icon">
                            <i class="fas fa-coins"></i>
                        </div>
                        <h3><?php echo t('service-3-business-3-title'); ?></h3>
                        <p><?php echo t('service-3-business-3-desc'); ?></p>
                    </div>
                    
                    <div class="business-service-card">
                        <div class="business-service-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h3><?php echo t('service-3-business-4-title'); ?></h3>
                        <p><?php echo t('service-3-business-4-desc'); ?></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-background"></div>
            <div class="cta-overlay"></div>
            <div class="cta-pattern"></div>
            <div class="container">
                <div class="cta-header">
                    <div class="cta-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h2><?php echo t('service-3-cta-title'); ?></h2>
                    <p><?php echo t('service-3-cta-desc'); ?></p>
                </div>
                <div class="cta-buttons">
                    <a href="../contact.php" class="btn btn-primary"><?php echo t('service-3-cta-primary'); ?></a>
                    <a href="../jobs.php" class="btn btn-secondary"><?php echo t('service-3-cta-secondary'); ?></a>
                </div>
            </div>
        </section>
    </main>

    <?php include '../includes/footer-services.php'; ?> 