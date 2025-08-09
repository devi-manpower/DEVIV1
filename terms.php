<?php
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('terms-title'); ?> - DEVI Career Solutions GmbH</title>
    <meta name="description" content="<?php echo t('terms-meta-desc'); ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://devi-manpower.com/terms.php">
    <meta property="og:title" content="<?php echo t('terms-title'); ?> - DEVI Career Solutions GmbH">
    <meta property="og:description" content="<?php echo t('terms-meta-desc'); ?>">
    <meta property="og:image" content="https://devi-manpower.com/Logo.png">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://devi-manpower.com/terms.php">
    <meta property="twitter:title" content="<?php echo t('terms-title'); ?> - DEVI Career Solutions GmbH">
    <meta property="twitter:description" content="<?php echo t('terms-meta-desc'); ?>">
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
                        <i class="fas fa-file-contract"></i>
                        <span><?php echo t('terms-badge'); ?></span>
                    </div>
                    
                    <h1 class="hero-title"><?php echo t('terms-title'); ?></h1>
                    <p class="hero-subtitle"><?php echo t('terms-subtitle'); ?></p>
                    <p class="hero-description"><?php echo t('terms-description'); ?></p>
                </div>
                
                <div class="hero-visual">
                    <div class="hero-image-container">
                        <img src="Berlin 1.jpg" alt="<?php echo t('terms-hero-alt'); ?>" class="hero-main-image">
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
                <h2><?php echo t('terms-section-1-title'); ?></h2>
                <p><?php echo t('terms-section-1-content'); ?></p>
            </div>

            <div class="legal-section">
                <h2><?php echo t('terms-section-2-title'); ?></h2>
                <p><?php echo t('terms-section-2-content'); ?></p>
            </div>

            <div class="legal-section">
                <h2><?php echo t('terms-section-3-title'); ?></h2>
                <p><?php echo t('terms-section-3-content'); ?></p>
            </div>

            <div class="legal-section">
                <h2><?php echo t('terms-section-4-title'); ?></h2>
                <p><?php echo t('terms-section-4-content'); ?></p>
            </div>

            <div class="legal-section">
                <h2><?php echo t('terms-section-5-title'); ?></h2>
                <p><?php echo t('terms-section-5-content'); ?></p>
            </div>

            <div class="legal-section">
                <h2><?php echo t('terms-section-6-title'); ?></h2>
                <p><?php echo t('terms-section-6-content'); ?></p>
            </div>

            <div class="legal-section">
                <h2><?php echo t('terms-section-7-title'); ?></h2>
                <p><?php echo t('terms-section-7-content'); ?></p>
            </div>

            <div class="legal-section">
                <h2><?php echo t('terms-section-8-title'); ?></h2>
                <p><?php echo t('terms-section-8-content'); ?></p>
            </div>

            <div class="legal-section">
                <h2><?php echo t('terms-section-9-title'); ?></h2>
                <p><?php echo t('terms-section-9-content'); ?></p>
            </div>

            <div class="legal-section">
                <h2><?php echo t('terms-section-10-title'); ?></h2>
                <p><?php echo t('terms-section-10-content'); ?></p>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
<?php include 'includes/cookie-consent.php'; ?>
    <script src="script.js"></script>
</body>
</html> 