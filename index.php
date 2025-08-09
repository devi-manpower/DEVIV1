<?php
require_once 'includes/functions.php';
require_once 'includes/database.php';

// Get featured jobs and latest news from database
$db = getDB();
$connection = $db->getConnection();

// Get featured jobs (limit 3)
$stmt = $connection->prepare("
    SELECT id, title, title_vn, company, company_vn, location, location_vn, 
           salary, salary_vn, description, description_vn, is_featured, created_at
    FROM jobs 
    WHERE status = 'active' AND is_featured = 1
    ORDER BY created_at DESC 
    LIMIT 3
");
$stmt->execute();
$featuredJobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get latest news (limit 3)
$stmt = $connection->prepare("
    SELECT id, title, title_vn, content, content_vn, excerpt, excerpt_vn, 
           category, image_url, featured, created_at
    FROM news 
    WHERE status = 'published'
    ORDER BY created_at DESC 
    LIMIT 3
");
$stmt->execute();
$latestNews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('hero-title'); ?> - <?php echo t('hero-subtitle'); ?></title>
    <meta name="description" content="<?php echo t('hero-description'); ?>">
    <meta name="keywords" content="DEVI Career Solutions, Personalvermittlung, IT Services, Geschäftsberatung, Sprachkurse, Coaching, Relocation, Vietnam, Deutschland">
    <meta name="author" content="DEVI Career Solutions GmbH">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://devi-career-solutions.de/">
    <meta property="og:title" content="<?php echo t('hero-title'); ?>">
    <meta property="og:description" content="<?php echo t('hero-description'); ?>">
    <meta property="og:image" content="https://devi-career-solutions.de/Logo.png">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://devi-career-solutions.de/">
    <meta property="twitter:title" content="<?php echo t('hero-title'); ?>">
    <meta property="twitter:description" content="<?php echo t('hero-description'); ?>">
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
    <section class="hero hero-full-height">
        <div class="hero-background">
            <div class="hero-overlay"></div>
            <div class="hero-pattern"></div>
        </div>
        
        <div class="container">
            <div class="hero-container">
                <div class="hero-content">
                    <div class="hero-badge">
                        <i class="fas fa-star"></i>
                        <span><?php echo t('hero-badge'); ?></span>
                    </div>
                    
                    <h1 class="hero-title"><?php echo t('hero-title'); ?></h1>
                    <p class="hero-subtitle"><?php echo t('hero-subtitle'); ?></p>
                    <p class="hero-description"><?php echo t('hero-description'); ?></p>
                    
                    <div class="hero-actions">
                        <a href="contact.php" class="btn btn-primary"><?php echo t('hero-cta-primary'); ?></a>
                        <a href="services.php" class="btn btn-secondary"><?php echo t('hero-cta-secondary'); ?></a>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <div class="hero-image-container">
                        <img src="Berlin 1.jpg" alt="DEVI Career Solutions" class="hero-main-image">
                        <div class="hero-image-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Animated Scroll Arrow -->
        <div class="scroll-arrow">
            <div class="scroll-arrow-container">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>


    <!-- About Preview Section -->
    <section class="about-preview">
        <div class="container">
            <div class="about-preview-content">
                <div class="about-preview-text">
                    <div class="about-header">
                        <div class="about-badge">
                            <i class="fas fa-users"></i>
                            <span><?php echo t('about-badge'); ?></span>
                        </div>
                        <h2 class="about-title"><?php echo t('about-title'); ?></h2>
                        <p class="about-subtitle"><?php echo t('about-subtitle'); ?></p>
                        <p class="about-description"><?php echo t('about-description'); ?></p>
                        
                        <div class="about-features">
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
                        
                        <div class="about-actions">
                            <a href="about.php" class="btn btn-primary"><?php echo t('about-cta'); ?></a>
                        </div>
                    </div>
                </div>
                
                <div class="about-preview-image">
                    <div class="about-visual">
                        <div class="about-image-container">
                            <img src="a_surreal_artistic_image_.jpg" alt="DEVI Team" class="about-main-image">
                            <div class="about-floating-elements">
                                <div class="floating-element element-1">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="floating-element element-2">
                                    <i class="fas fa-lightbulb"></i>
                                </div>
                                <div class="floating-element element-3">
                                    <i class="fas fa-rocket"></i>
                                </div>
                                <div class="floating-element element-4">
                                    <i class="fas fa-trophy"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Preview Section -->
    <section class="services-preview">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-cogs"></i>
                    <span><?php echo t('services-badge'); ?></span>
                </div>
                <h2 class="section-title"><?php echo t('services-title'); ?></h2>
                <p class="section-subtitle"><?php echo t('services-subtitle'); ?></p>
            </div>
            
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="service-content">
                        <h3><?php echo t('nav-service-1'); ?></h3>
                        <p><?php echo t('service-1-desc'); ?></p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> <?php echo t('service-1-feature-1'); ?></li>
                            <li><i class="fas fa-check"></i> <?php echo t('service-1-feature-2'); ?></li>
                            <li><i class="fas fa-check"></i> <?php echo t('service-1-feature-3'); ?></li>
                        </ul>
                        <a href="services/personalvermittlung.php" class="service-link">
                            <span>Mehr erfahren</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <div class="service-content">
                        <h3><?php echo t('nav-service-2'); ?></h3>
                        <p><?php echo t('service-2-desc'); ?></p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> <?php echo t('service-2-feature-1'); ?></li>
                            <li><i class="fas fa-check"></i> <?php echo t('service-2-feature-2'); ?></li>
                            <li><i class="fas fa-check"></i> <?php echo t('service-2-feature-3'); ?></li>
                        </ul>
                        <a href="services/it-services.php" class="service-link">
                            <span>Mehr erfahren</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="service-content">
                        <h3><?php echo t('nav-service-3'); ?></h3>
                        <p><?php echo t('service-3-desc'); ?></p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> <?php echo t('service-3-feature-1'); ?></li>
                            <li><i class="fas fa-check"></i> <?php echo t('service-3-feature-2'); ?></li>
                            <li><i class="fas fa-check"></i> <?php echo t('service-3-feature-3'); ?></li>
                        </ul>
                        <a href="services/geschaefte.php" class="service-link">
                            <span>Mehr erfahren</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-language"></i>
                    </div>
                    <div class="service-content">
                        <h3><?php echo t('nav-service-4'); ?></h3>
                        <p><?php echo t('service-4-desc'); ?></p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> <?php echo t('service-4-feature-1'); ?></li>
                            <li><i class="fas fa-check"></i> <?php echo t('service-4-feature-2'); ?></li>
                            <li><i class="fas fa-check"></i> <?php echo t('service-4-feature-3'); ?></li>
                        </ul>
                        <a href="services/sprachkurse.php" class="service-link">
                            <span>Mehr erfahren</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="service-content">
                        <h3><?php echo t('nav-service-5'); ?></h3>
                        <p><?php echo t('service-5-desc'); ?></p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> <?php echo t('service-5-feature-1'); ?></li>
                            <li><i class="fas fa-check"></i> <?php echo t('service-5-feature-2'); ?></li>
                            <li><i class="fas fa-check"></i> <?php echo t('service-5-feature-3'); ?></li>
                        </ul>
                        <a href="services/coaching.php" class="service-link">
                            <span>Mehr erfahren</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-plane"></i>
                    </div>
                    <div class="service-content">
                        <h3><?php echo t('nav-service-6'); ?></h3>
                        <p><?php echo t('service-6-desc'); ?></p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> <?php echo t('service-6-feature-1'); ?></li>
                            <li><i class="fas fa-check"></i> <?php echo t('service-6-feature-2'); ?></li>
                            <li><i class="fas fa-check"></i> <?php echo t('service-6-feature-3'); ?></li>
                        </ul>
                        <a href="services/relocation.php" class="service-link">
                            <span>Mehr erfahren</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="services-actions">
                <a href="services.php" class="btn btn-primary"><?php echo t('services-cta'); ?></a>
            </div>
        </div>
    </section>

    <!-- Featured Jobs Section -->
    <section class="featured-jobs">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-briefcase"></i>
                    <span>Featured Jobs</span>
                </div>
                <h2 class="section-title">Aktuelle Stellenangebote</h2>
                <p class="section-subtitle">Entdecken Sie die neuesten Karrieremöglichkeiten in Deutschland</p>
            </div>
            
            <div class="jobs-grid">
                <?php if (!empty($featuredJobs)): ?>
                    <?php foreach ($featuredJobs as $job): ?>
                        <div class="job-card">
                            <div class="job-header">
                                <div class="job-type">Vollzeit</div>
                                <div class="job-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?php echo htmlspecialchars($job['location']); ?></span>
                                </div>
                            </div>
                            <div class="job-content">
                                <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                                <p class="job-company"><?php echo htmlspecialchars($job['company']); ?></p>
                                <p class="job-description"><?php echo htmlspecialchars(substr($job['description'], 0, 120)) . '...'; ?></p>
                                <div class="job-tags">
                                    <?php 
                                    $tags = explode(',', $job['requirements']);
                                    foreach (array_slice($tags, 0, 3) as $tag): 
                                        $tag = trim($tag);
                                        if (!empty($tag)):
                                    ?>
                                        <span class="job-tag"><?php echo htmlspecialchars($tag); ?></span>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </div>
                            </div>
                            <div class="job-footer">
                                <div class="job-salary"><?php echo htmlspecialchars($job['salary']); ?></div>
                                <a href="job-detail.php?id=<?php echo $job['id']; ?>" class="btn btn-outline">Jetzt bewerben</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-jobs-message">
                        <p>Aktuell sind keine Featured Jobs verfügbar.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="jobs-actions">
                <a href="jobs.php" class="btn btn-primary">Alle Jobs anzeigen</a>
            </div>
        </div>
    </section>

    <!-- Latest News Section -->
    <section class="latest-news">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-newspaper"></i>
                    <span>Latest News</span>
                </div>
                <h2 class="section-title">Aktuelle Nachrichten</h2>
                <p class="section-subtitle">Bleiben Sie auf dem Laufenden mit den neuesten Entwicklungen</p>
            </div>
            
            <div class="news-grid">
                <?php if (!empty($latestNews)): ?>
                    <?php foreach ($latestNews as $news): ?>
                        <div class="news-card">
                            <div class="news-image">
                                <?php if (!empty($news['image_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($news['image_url']); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                                <?php else: ?>
                                    <img src="a_modern_office_se_image_.jpg" alt="<?php echo htmlspecialchars($news['title']); ?>">
                                <?php endif; ?>
                                <div class="news-date">
                                    <?php 
                                    $date = new DateTime($news['created_at']);
                                    ?>
                                    <span class="day"><?php echo $date->format('d'); ?></span>
                                    <span class="month"><?php echo $date->format('M'); ?></span>
                                </div>
                            </div>
                            <div class="news-content">
                                <div class="news-category"><?php echo htmlspecialchars($news['category']); ?></div>
                                <h3><?php echo htmlspecialchars($news['title']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($news['excerpt'], 0, 120)) . '...'; ?></p>
                                <a href="news-detail.php?id=<?php echo $news['id']; ?>" class="news-link">
                                    <span>Weiterlesen</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-news-message">
                        <p>Aktuell sind keine Nachrichten verfügbar.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="news-actions">
                <a href="news.php" class="btn btn-primary">Alle Nachrichten</a>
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
                    <a href="about.php" class="btn btn-secondary"><?php echo t('cta-secondary'); ?></a>
                </div>
                
                                 <div class="cta-stats">
                     <div class="cta-stat">
                         <div class="stat-number" data-target="60">0</div>
                         <div class="stat-label"><?php echo t('cta-stat-1'); ?></div>
                     </div>
                     <div class="cta-stat">
                         <div class="stat-number" data-target="15">0</div>
                         <div class="stat-label"><?php echo t('cta-stat-2'); ?></div>
                     </div>
                     <div class="cta-stat">
                         <div class="stat-number" data-target="87">0</div>
                         <div class="stat-label"><?php echo t('cta-stat-3'); ?></div>
                     </div>
                 </div>
            </div>
        </div>
    </section>
</main>



<!-- Scroll Arrow JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const scrollArrow = document.querySelector('.scroll-arrow');
    
    if (scrollArrow) {
        scrollArrow.addEventListener('click', function() {
            // Smooth scroll to the next section
            const nextSection = document.querySelector('.about-preview');
            if (nextSection) {
                nextSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
        
        // Hide scroll arrow when scrolled down
        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            if (scrollTop > 100) {
                scrollArrow.style.opacity = '0';
                scrollArrow.style.pointerEvents = 'none';
            } else {
                scrollArrow.style.opacity = '1';
                scrollArrow.style.pointerEvents = 'auto';
            }
        });
        
        // Add hover effect
        scrollArrow.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(-50%) translateY(-5px)';
        });
        
        scrollArrow.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(-50%) translateY(0)';
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/cookie-consent.php'; ?>
<script src="js/news.js"></script> 