<?php
require_once '../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('service-6-title'); ?> - DEVI Career Solutions GmbH</title>
    <meta name="description" content="<?php echo t('service-6-meta-desc'); ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo t('service-6-title'); ?> - DEVI Career Solutions GmbH">
    <meta property="og:description" content="<?php echo t('service-6-meta-desc'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://devi-manpower.com/services/relocation.php">
    <meta property="og:image" content="https://devi-manpower.com/images/relocation-hero.jpg">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo t('service-6-title'); ?> - DEVI Career Solutions GmbH">
    <meta name="twitter:description" content="<?php echo t('service-6-meta-desc'); ?>">
    <meta name="twitter:image" content="https://devi-manpower.com/images/relocation-hero.jpg">
    
    <link rel="stylesheet" href="../styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header-services.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-background"></div>
        <div class="hero-overlay"></div>
        <div class="hero-pattern"></div>
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge"><?php echo t('service-6-badge'); ?></div>
                <h1 class="hero-title"><?php echo t('service-6-title'); ?></h1>
                <p class="hero-subtitle"><?php echo t('service-6-subtitle'); ?></p>
                <p class="hero-description"><?php echo t('service-6-description'); ?></p>
                <div class="hero-actions">
                    <a href="../contact.php" class="btn btn-primary"><?php echo t('service-6-cta-primary'); ?></a>
                    <a href="#services" class="btn btn-secondary"><?php echo t('service-6-cta-secondary'); ?></a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-image-container">
                    <div class="hero-image-overlay"></div>
                    <img src="../a_takeoff_scene_fe_image_.jpg" alt="<?php echo t('service-6-hero-alt'); ?>" class="hero-main-image">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="header-stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number" data-target="300">0</div>
                    <div class="stat-label"><?php echo t('service-6-stat-1-label'); ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="98">0</div>
                    <div class="stat-label"><?php echo t('service-6-stat-2-label'); ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="15">0</div>
                    <div class="stat-label"><?php echo t('service-6-stat-3-label'); ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="24">0</div>
                    <div class="stat-label"><?php echo t('service-6-stat-4-label'); ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php echo t('service-6-features-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('service-6-features-subtitle'); ?></p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3><?php echo t('service-6-feature-1-title'); ?></h3>
                    <p><?php echo t('service-6-feature-1-desc'); ?></p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <h3><?php echo t('service-6-feature-2-title'); ?></h3>
                    <p><?php echo t('service-6-feature-2-desc'); ?></p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3><?php echo t('service-6-feature-3-title'); ?></h3>
                    <p><?php echo t('service-6-feature-3-desc'); ?></p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3><?php echo t('service-6-feature-4-title'); ?></h3>
                    <p><?php echo t('service-6-feature-4-desc'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- AI Services Section (Relocation Process) -->
    <section class="ai-services-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php echo t('service-6-process-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('service-6-process-subtitle'); ?></p>
            </div>
            <div class="ai-services-grid">
                <div class="ai-service-card">
                    <div class="ai-service-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3><?php echo t('service-6-step-1-title'); ?></h3>
                    <p><?php echo t('service-6-step-1-desc'); ?></p>
                </div>
                <div class="ai-service-card">
                    <div class="ai-service-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3><?php echo t('service-6-step-2-title'); ?></h3>
                    <p><?php echo t('service-6-step-2-desc'); ?></p>
                </div>
                <div class="ai-service-card">
                    <div class="ai-service-icon">
                        <i class="fas fa-plane"></i>
                    </div>
                    <h3><?php echo t('service-6-step-3-title'); ?></h3>
                    <p><?php echo t('service-6-step-3-desc'); ?></p>
                </div>
                <div class="ai-service-card">
                    <div class="ai-service-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3><?php echo t('service-6-step-4-title'); ?></h3>
                    <p><?php echo t('service-6-step-4-desc'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2><?php echo t('service-6-cta-title'); ?></h2>
                <p><?php echo t('service-6-cta-desc'); ?></p>
                <div class="cta-buttons">
                    <a href="../contact.php" class="btn btn-primary">
                        <i class="fas fa-envelope"></i>
                        <?php echo t('service-6-cta-contact'); ?>
                    </a>
                    <a href="../jobs.php" class="btn btn-secondary">
                        <i class="fas fa-search"></i>
                        <?php echo t('service-6-cta-jobs'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include '../includes/footer-services.php'; ?> 