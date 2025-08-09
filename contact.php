<?php
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('contact-title'); ?> - DEVI Career Solutions GmbH</title>
    <meta name="description" content="<?php echo t('contact-meta-desc'); ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://devi-manpower.com/contact.php">
    <meta property="og:title" content="<?php echo t('contact-title'); ?> - DEVI Career Solutions GmbH">
    <meta property="og:description" content="<?php echo t('contact-meta-desc'); ?>">
    <meta property="og:image" content="https://devi-manpower.com/Logo.png">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://devi-manpower.com/contact.php">
    <meta property="twitter:title" content="<?php echo t('contact-title'); ?> - DEVI Career Solutions GmbH">
    <meta property="twitter:description" content="<?php echo t('contact-meta-desc'); ?>">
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
                        <i class="fas fa-envelope"></i>
                        <span><?php echo t('contact-badge'); ?></span>
                    </div>
                    
                    <h1 class="hero-title"><?php echo t('contact-title'); ?></h1>
                    <p class="hero-subtitle"><?php echo t('contact-subtitle'); ?></p>
                    <p class="hero-description"><?php echo t('contact-description'); ?></p>
                    
                    <div class="hero-actions">
                        <a href="#contact-form" class="btn btn-primary"><?php echo t('contact-cta-primary'); ?></a>
                        <a href="services.php" class="btn btn-secondary"><?php echo t('contact-cta-secondary'); ?></a>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <div class="hero-image-container">
                        <img src="Berlin 1.jpg" alt="<?php echo t('contact-hero-alt'); ?>" class="hero-main-image">
                        <div class="hero-image-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="contact-form-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge"><?php echo t('contact-form-badge'); ?></span>
                <h2 class="section-title"><?php echo t('contact-form-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('contact-form-desc'); ?></p>
            </div>
            
            <div class="contact-content">
                <div class="contact-text">
                    <div class="contact-features">
                        <div class="contact-feature">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo t('contact-feature-1'); ?></span>
                        </div>
                        <div class="contact-feature">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo t('contact-feature-2'); ?></span>
                        </div>
                        <div class="contact-feature">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo t('contact-feature-3'); ?></span>
                        </div>
                        <div class="contact-feature">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo t('contact-feature-4'); ?></span>
                        </div>
                    </div>
                </div>
                
                <form class="contact-form" id="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <input type="text" id="first-name" name="first-name" required>
                            <label for="first-name"><?php echo t('form-first-name'); ?></label>
                        </div>
                        <div class="form-group">
                            <input type="text" id="last-name" name="last-name" required>
                            <label for="last-name"><?php echo t('form-last-name'); ?></label>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <input type="email" id="email" name="email" required>
                            <label for="email"><?php echo t('form-email'); ?></label>
                        </div>
                        <div class="form-group">
                            <input type="tel" id="phone" name="phone">
                            <label for="phone"><?php echo t('form-phone'); ?></label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <select id="inquiry-type" name="inquiry-type" required>
                            <option value=""><?php echo t('inquiry-select'); ?></option>
                            <option value="job-search"><?php echo t('inquiry-job'); ?></option>
                            <option value="training"><?php echo t('inquiry-training'); ?></option>
                            <option value="workshops"><?php echo t('inquiry-workshops'); ?></option>
                            <option value="language-courses"><?php echo t('inquiry-language'); ?></option>
                            <option value="partnership"><?php echo t('inquiry-partnership'); ?></option>
                            <option value="other"><?php echo t('inquiry-other'); ?></option>
                        </select>
                        <label for="inquiry-type"><?php echo t('form-inquiry-type'); ?></label>
                    </div>
                    
                    <div class="form-group">
                        <input type="text" id="subject" name="subject" required>
                        <label for="subject"><?php echo t('form-subject'); ?></label>
                    </div>
                    
                    <div class="form-group">
                        <textarea id="message" name="message" rows="6" required></textarea>
                        <label for="message"><?php echo t('form-message'); ?></label>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <div class="checkbox-label">
                            <input type="checkbox" id="privacy" name="privacy" required>
                            <label for="privacy">
                                <span><?php echo t('form-privacy'); ?> <a href="privacy.php" target="_blank"><?php echo t('footer-privacy'); ?></a> *</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <div class="checkbox-label">
                            <input type="checkbox" id="newsletter" name="newsletter">
                            <label for="newsletter">
                                <span><?php echo t('form-newsletter'); ?></span>
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary"><?php echo t('form-submit'); ?></button>
                </form>
            </div>
        </div>
    </section>

    <!-- Contact Info -->
    <section class="contact-info-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge"><?php echo t('contact-info-badge'); ?></span>
                <h2 class="section-title"><?php echo t('contact-info-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('contact-info-subtitle'); ?></p>
            </div>
            <div class="contact-info-grid">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3><?php echo t('contact-phone-title'); ?></h3>
                    <p class="contact-main">+49 30 22 56 7321</p>
                    <p class="contact-secondary"><?php echo t('contact-phone-hours'); ?></p>
                </div>
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3><?php echo t('contact-email-title'); ?></h3>
                    <p class="contact-main">contact@devi-manpower.com</p>
                    <p class="contact-secondary"><?php echo t('contact-email-response'); ?></p>
                </div>
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3><?php echo t('contact-address-title'); ?></h3>
                    <p class="contact-main"><?php echo t('contact-address-de'); ?></p>
                </div>
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3><?php echo t('contact-address-title-vn'); ?></h3>
                    <p class="contact-main"><?php echo t('contact-address-vn'); ?></p>
                </div>
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3><?php echo t('contact-address-title-us'); ?></h3>
                    <p class="contact-main"><?php echo t('contact-address-us'); ?></p>
                </div>
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3><?php echo t('contact-hours-title'); ?></h3>
                    <p class="contact-main"><?php echo t('contact-hours'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge"><?php echo t('faq-badge'); ?></span>
                <h2 class="section-title"><?php echo t('faq-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('faq-subtitle'); ?></p>
            </div>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3><?php echo t('faq-1-question'); ?></h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p><?php echo t('faq-1-answer'); ?></p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3><?php echo t('faq-2-question'); ?></h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p><?php echo t('faq-2-answer'); ?></p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3><?php echo t('faq-3-question'); ?></h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p><?php echo t('faq-3-answer'); ?></p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3><?php echo t('faq-4-question'); ?></h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p><?php echo t('faq-4-answer'); ?></p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3><?php echo t('faq-5-question'); ?></h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p><?php echo t('faq-5-answer'); ?></p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3><?php echo t('faq-6-question'); ?></h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p><?php echo t('faq-6-answer'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>







    <?php include 'includes/footer.php'; ?>
<?php include 'includes/cookie-consent.php'; ?>
    <script src="script.js"></script>
</body>
</html> 