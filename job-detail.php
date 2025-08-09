<?php
require_once 'includes/dynamic-content.php';

$jobId = $_GET['id'] ?? 0;
$currentLang = getCurrentLanguage();

// Job-Daten laden
$job = null;
if ($jobId) {
    try {
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, title, title_vn, company, company_vn, location, location_vn, 
                   salary, salary_vn, description, description_vn, requirements, requirements_vn,
                   benefits, benefits_vn, is_featured, created_at, updated_at
            FROM jobs 
            WHERE id = ? AND status = 'active'
        ");
        $stmt->execute([$jobId]);
        $job = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($job) {
            // View-Counter erhöhen (optional)
            $stmt = $connection->prepare("UPDATE jobs SET view_count = COALESCE(view_count, 0) + 1 WHERE id = ?");
            $stmt->execute([$jobId]);
        }
    } catch (Exception $e) {
        error_log("Error loading job: " . $e->getMessage());
    }
}

// Ähnliche Jobs laden
$similarJobs = [];
if ($job) {
    try {
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, title, title_vn, company, company_vn, location, location_vn, 
                   salary, salary_vn, is_featured, created_at
            FROM jobs 
            WHERE status = 'active' AND id != ? 
            AND (location = ? OR location_vn = ?)
            ORDER BY is_featured DESC, created_at DESC 
            LIMIT 3
        ");
        $stmt->execute([$jobId, $job['location'], $job['location_vn']]);
        $similarJobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error loading similar jobs: " . $e->getMessage());
    }
}

// Einstellungen laden
$settings = getFrontendSettings();

// 404 wenn Job nicht gefunden
if (!$job) {
    http_response_code(404);
    include '404.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $currentLang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($currentLang === 'vn' ? $job['title_vn'] : $job['title']); ?> - DEVI Career Solutions</title>
    <meta name="description" content="<?php echo htmlspecialchars(substr($currentLang === 'vn' ? $job['description_vn'] : $job['description'], 0, 160)); ?>">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo htmlspecialchars($currentLang === 'vn' ? $job['title_vn'] : $job['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars(substr($currentLang === 'vn' ? $job['description_vn'] : $job['description'], 0, 200)); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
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
                        <i class="fas fa-briefcase"></i>
                        <span><?php echo $currentLang === 'vn' ? 'Việc làm' : 'Jobs'; ?></span>
                    </div>
                    
                    <h1 class="hero-title"><?php echo htmlspecialchars($currentLang === 'vn' ? $job['title_vn'] : $job['title']); ?></h1>
                    <p class="hero-subtitle"><?php echo htmlspecialchars($currentLang === 'vn' ? $job['company_vn'] : $job['company']); ?></p>
                    <p class="hero-description"><?php echo htmlspecialchars($currentLang === 'vn' ? $job['location_vn'] : $job['location']); ?> • <?php echo htmlspecialchars($currentLang === 'vn' ? $job['salary_vn'] : $job['salary']); ?></p>
                    
                    <div class="hero-actions">
                        <a href="#apply-section" class="btn btn-primary"><?php echo t('apply_now'); ?></a>
                        <a href="jobs.php" class="btn btn-secondary"><?php echo t('back_to_jobs'); ?></a>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <div class="hero-image-container">
                        <img src="a_picturesque_land_image_.jpg" alt="Job Opportunity" class="hero-main-image">
                        <div class="hero-image-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Detail Section -->
    <section class="job-detail-section">
        <div class="container">
            <div class="job-detail-container">
                <!-- Main Content -->
                <div class="job-detail-main">
                    <article class="job-article">
                        <!-- Job Header -->
                        <header class="job-header">
                            <?php if ($job['is_featured']): ?>
                                <div class="featured-badge">
                                    <i class="fas fa-star"></i> <?php echo t('featured'); ?>
                                </div>
                            <?php endif; ?>
                            
                            <h1 class="job-title">
                                <?php echo htmlspecialchars($currentLang === 'vn' ? $job['title_vn'] : $job['title']); ?>
                            </h1>
                            
                            <div class="job-meta">
                                <div class="job-company">
                                    <i class="fas fa-building"></i>
                                    <span><?php echo htmlspecialchars($currentLang === 'vn' ? $job['company_vn'] : $job['company']); ?></span>
                                </div>
                                
                                <div class="job-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?php echo htmlspecialchars($currentLang === 'vn' ? $job['location_vn'] : $job['location']); ?></span>
                                </div>
                                
                                <?php if (!empty($job['salary']) || !empty($job['salary_vn'])): ?>
                                    <div class="job-salary">
                                        <i class="fas fa-euro-sign"></i>
                                        <span><?php echo htmlspecialchars($currentLang === 'vn' ? $job['salary_vn'] : $job['salary']); ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="job-date">
                                    <i class="fas fa-calendar"></i>
                                    <span><?php echo t('posted'); ?>: <?php echo date('d.m.Y', strtotime($job['created_at'])); ?></span>
                                </div>
                            </div>
                        </header>

                        <!-- Job Description -->
                        <div class="job-content">
                            <div class="job-description">
                                <h2><?php echo t('job_description'); ?></h2>
                                <div class="content-text">
                                    <?php echo nl2br(htmlspecialchars($currentLang === 'vn' ? $job['description_vn'] : $job['description'])); ?>
                                </div>
                            </div>

                            <?php if (!empty($job['requirements']) || !empty($job['requirements_vn'])): ?>
                                <div class="job-requirements">
                                    <h2><?php echo t('requirements'); ?></h2>
                                    <div class="content-text">
                                        <?php echo nl2br(htmlspecialchars($currentLang === 'vn' ? $job['requirements_vn'] : $job['requirements'])); ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($job['benefits']) || !empty($job['benefits_vn'])): ?>
                                <div class="job-benefits">
                                    <h2><?php echo t('benefits'); ?></h2>
                                    <div class="content-text">
                                        <?php echo nl2br(htmlspecialchars($currentLang === 'vn' ? $job['benefits_vn'] : $job['benefits'])); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Job Actions -->
                        <footer class="job-actions">
                            <div class="action-buttons">
                                <a href="apply.php?job_id=<?php echo $job['id']; ?>" class="btn btn-primary btn-large">
                                    <i class="fas fa-paper-plane"></i> <?php echo t('apply_now'); ?>
                                </a>
                                <a href="jobs.php" class="btn btn-outline">
                                    <i class="fas fa-arrow-left"></i> <?php echo t('back_to_jobs'); ?>
                                </a>
                            </div>
                            
                            <div class="job-share">
                                <span><?php echo t('share_job'); ?>:</span>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                                   target="_blank" class="share-link linkedin" title="LinkedIn">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                                   target="_blank" class="share-link facebook" title="Facebook">
                                    <i class="fab fa-facebook"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($currentLang === 'vn' ? $job['title_vn'] : $job['title']); ?>&url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                                   target="_blank" class="share-link twitter" title="Twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="mailto:?subject=<?php echo urlencode($currentLang === 'vn' ? $job['title_vn'] : $job['title']); ?>&body=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                                   class="share-link email" title="E-Mail">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            </div>
                        </footer>
                    </article>
                </div>

                <!-- Sidebar -->
                <aside class="job-sidebar">
                    <!-- Quick Apply -->
                    <div class="sidebar-widget quick-apply">
                        <h3 class="widget-title"><?php echo t('quick_apply'); ?></h3>
                        <form class="quick-apply-form" action="api/frontend-api.php" method="POST">
                            <input type="hidden" name="action" value="submit_application">
                            <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                            
                            <div class="form-group">
                                <input type="text" name="first_name" placeholder="<?php echo t('first_name'); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <input type="text" name="last_name" placeholder="<?php echo t('last_name'); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <input type="email" name="email" placeholder="<?php echo t('email'); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <input type="tel" name="phone" placeholder="<?php echo t('phone'); ?>">
                            </div>
                            
                            <div class="form-group">
                                <textarea name="message" placeholder="<?php echo t('cover_letter'); ?>" rows="4"></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-full">
                                <i class="fas fa-paper-plane"></i> <?php echo t('submit_application'); ?>
                            </button>
                        </form>
                    </div>

                    <!-- Job Summary -->
                    <div class="sidebar-widget job-summary">
                        <h3 class="widget-title"><?php echo t('job_summary'); ?></h3>
                        <div class="summary-list">
                            <div class="summary-item">
                                <span class="label"><?php echo t('company'); ?>:</span>
                                <span class="value"><?php echo htmlspecialchars($currentLang === 'vn' ? $job['company_vn'] : $job['company']); ?></span>
                            </div>
                            
                            <div class="summary-item">
                                <span class="label"><?php echo t('location'); ?>:</span>
                                <span class="value"><?php echo htmlspecialchars($currentLang === 'vn' ? $job['location_vn'] : $job['location']); ?></span>
                            </div>
                            
                            <?php if (!empty($job['salary']) || !empty($job['salary_vn'])): ?>
                                <div class="summary-item">
                                    <span class="label"><?php echo t('salary'); ?>:</span>
                                    <span class="value"><?php echo htmlspecialchars($currentLang === 'vn' ? $job['salary_vn'] : $job['salary']); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="summary-item">
                                <span class="label"><?php echo t('posted'); ?>:</span>
                                <span class="value"><?php echo date('d.m.Y', strtotime($job['created_at'])); ?></span>
                            </div>
                            
                            <?php if ($job['updated_at'] && $job['updated_at'] !== $job['created_at']): ?>
                                <div class="summary-item">
                                    <span class="label"><?php echo t('updated'); ?>:</span>
                                    <span class="value"><?php echo date('d.m.Y', strtotime($job['updated_at'])); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Similar Jobs -->
                    <?php if (!empty($similarJobs)): ?>
                        <div class="sidebar-widget similar-jobs">
                            <h3 class="widget-title"><?php echo t('similar_jobs'); ?></h3>
                            <div class="similar-jobs-list">
                                <?php foreach ($similarJobs as $similarJob): ?>
                                    <div class="similar-job-item">
                                        <h4 class="similar-job-title">
                                            <a href="job-detail.php?id=<?php echo $similarJob['id']; ?>">
                                                <?php echo htmlspecialchars($currentLang === 'vn' ? $similarJob['title_vn'] : $similarJob['title']); ?>
                                            </a>
                                        </h4>
                                        <div class="similar-job-meta">
                                            <span class="company"><?php echo htmlspecialchars($currentLang === 'vn' ? $similarJob['company_vn'] : $similarJob['company']); ?></span>
                                            <span class="location"><?php echo htmlspecialchars($currentLang === 'vn' ? $similarJob['location_vn'] : $similarJob['location']); ?></span>
                                        </div>
                                        <?php if ($similarJob['is_featured']): ?>
                                            <span class="featured-tag"><?php echo t('featured'); ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <a href="jobs.php" class="view-all-link"><?php echo t('view_all_jobs'); ?></a>
                        </div>
                    <?php endif; ?>

                    <!-- Contact Info -->
                    <div class="sidebar-widget contact-info">
                        <h3 class="widget-title"><?php echo t('need_help'); ?>?</h3>
                        <div class="contact-methods">
                            <div class="contact-method">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong><?php echo t('call_us'); ?></strong>
                                    <span><?php echo $settings['phone'] ?? '+49 30 12345678'; ?></span>
                                </div>
                            </div>
                            
                            <div class="contact-method">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong><?php echo t('email_us'); ?></strong>
                                    <span><?php echo $settings['email'] ?? 'info@devi-manpower.com'; ?></span>
                                </div>
                            </div>
                            
                            <div class="contact-method">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <strong><?php echo t('office_hours'); ?></strong>
                                    <span><?php echo $settings['office_hours'] ?? 'Mo-Fr 9:00-18:00'; ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <a href="contact.php" class="btn btn-outline btn-full">
                            <i class="fas fa-envelope"></i> <?php echo t('contact_us'); ?>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="js/main.js"></script>
    <script>
        // Quick Apply Form Handler
        document.addEventListener('DOMContentLoaded', function() {
            const quickApplyForm = document.querySelector('.quick-apply-form');
            
            if (quickApplyForm) {
                quickApplyForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    
                    fetch('api/frontend-api.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            this.reset();
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Ein Fehler ist aufgetreten. Bitte versuchen Sie es erneut.');
                    });
                });
            }
        });
    </script>
</body>
</html> 