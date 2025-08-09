<?php
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('news-title'); ?> - DEVI Career Solutions GmbH</title>
    <meta name="description" content="<?php echo t('news-meta-desc'); ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://devi-manpower.com/news.php">
    <meta property="og:title" content="<?php echo t('news-title'); ?> - DEVI Career Solutions GmbH">
    <meta property="og:description" content="<?php echo t('news-meta-desc'); ?>">
    <meta property="og:image" content="https://devi-manpower.com/Logo.png">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://devi-manpower.com/news.php">
    <meta property="twitter:title" content="<?php echo t('news-title'); ?> - DEVI Career Solutions GmbH">
    <meta property="twitter:description" content="<?php echo t('news-meta-desc'); ?>">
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
                        <i class="fas fa-newspaper"></i>
                        <span><?php echo t('news-badge'); ?></span>
                    </div>
                    
                    <h1 class="hero-title"><?php echo t('news-title'); ?></h1>
                    <p class="hero-subtitle"><?php echo t('news-subtitle'); ?></p>
                    <p class="hero-description"><?php echo t('news-description'); ?></p>
                    
                    <div class="hero-actions">
                        <a href="#news-container" class="btn btn-primary"><?php echo t('news-cta-primary'); ?></a>
                        <a href="contact.php" class="btn btn-secondary"><?php echo t('news-cta-secondary'); ?></a>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <div class="hero-image-container">
                        <img src="Berlin 1.jpg" alt="<?php echo t('news-hero-alt'); ?>" class="hero-main-image">
                        <div class="hero-image-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News Overview -->
    <section class="news-main-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-newspaper"></i>
                    <span><?php echo t('news-overview-badge'); ?></span>
                </div>
                <h2 class="section-title"><?php echo t('news-overview-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('news-overview-subtitle'); ?></p>
            </div>
            <div class="news-grid" id="news-container">
                <!-- News will be loaded dynamically -->
                <div class="loading-spinner">
                    <i class="fas fa-spinner fa-spin"></i>
                    <span><?php echo t('loading-news'); ?></span>
                </div>
            </div>
        </div>
    </section>

    <!-- News Categories -->
    <section class="news-categories-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-tags"></i>
                    <span><?php echo t('news-categories-badge'); ?></span>
                </div>
                <h2 class="section-title"><?php echo t('news-categories-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('news-categories-subtitle'); ?></p>
            </div>
            <div class="news-categories-grid">
                <div class="news-category-card">
                    <div class="news-category-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3><?php echo t('news-category-partnership-title'); ?></h3>
                    <p><?php echo t('news-category-partnership-desc'); ?></p>
                </div>
                <div class="news-category-card">
                    <div class="news-category-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3><?php echo t('news-category-success-title'); ?></h3>
                    <p><?php echo t('news-category-success-desc'); ?></p>
                </div>
                <div class="news-category-card">
                    <div class="news-category-icon">
                        <i class="fas fa-industry"></i>
                    </div>
                    <h3><?php echo t('news-category-industry-title'); ?></h3>
                    <p><?php echo t('news-category-industry-desc'); ?></p>
                </div>
                <div class="news-category-card">
                    <div class="news-category-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3><?php echo t('news-category-company-title'); ?></h3>
                    <p><?php echo t('news-category-company-desc'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-envelope"></i>
                    <span><?php echo t('newsletter-badge'); ?></span>
                </div>
                <h2 class="section-title"><?php echo t('newsletter-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('newsletter-desc'); ?></p>
            </div>
            <div class="newsletter-content">
                <form class="newsletter-form">
                    <div class="newsletter-input">
                        <input type="email" placeholder="<?php echo t('newsletter-placeholder'); ?>" required>
                        <button type="submit" class="btn btn-primary"><?php echo t('newsletter-subscribe'); ?></button>
                    </div>
                    <div class="newsletter-options">
                        <label>
                            <input type="checkbox" checked>
                            <span><?php echo t('newsletter-jobs'); ?></span>
                        </label>
                        <label>
                            <input type="checkbox" checked>
                            <span><?php echo t('newsletter-news'); ?></span>
                        </label>
                        <label>
                            <input type="checkbox">
                            <span><?php echo t('newsletter-events'); ?></span>
                        </label>
                    </div>
                </form>
            </div>
        </div>
    </section>



    <?php include 'includes/footer.php'; ?>
<?php include 'includes/cookie-consent.php'; ?>
    <script src="script.js"></script>
    <script src="js/news.js"></script>
</body>
</html> 