<?php
require_once 'includes/dynamic-content.php';
$currentLang = getCurrentLanguage();

// Lade alle Jobs und Kategorien
$allJobs = getAllActiveJobs();
$jobCategories = getJobCategories();

// Filter-Logik
$searchQuery = $_GET['search'] ?? '';
$selectedCategory = $_GET['category'] ?? '';
$selectedLocation = $_GET['location'] ?? '';

if (!empty($searchQuery) || !empty($selectedCategory) || !empty($selectedLocation)) {
    $allJobs = searchJobs($searchQuery, $selectedCategory, $selectedLocation);
}

// Einstellungen laden
$settings = getFrontendSettings();
?>
<!DOCTYPE html>
<html lang="<?php echo $currentLang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('jobs'); ?> - DEVI Career Solutions</title>
    <meta name="description" content="Finden Sie Ihre Traumstelle bei DEVI Career Solutions. Wir vermitteln Fachkräfte zwischen Deutschland und Vietnam.">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo t('jobs'); ?> - DEVI Career Solutions">
    <meta property="og:description" content="Finden Sie Ihre Traumstelle bei DEVI Career Solutions">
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
                    
                    <h1 class="hero-title"><?php echo $currentLang === 'vn' ? 'Việc làm' : 'Jobs'; ?></h1>
                    <p class="hero-subtitle"><?php echo $currentLang === 'vn' ? 'Tìm kiếm cơ hội việc làm phù hợp với bạn' : 'Finden Sie Ihre Traumstelle'; ?></p>
                    <p class="hero-description"><?php echo $currentLang === 'vn' ? 'Khám phá các cơ hội việc làm hấp dẫn tại Đức và Việt Nam. Chúng tôi kết nối tài năng với cơ hội.' : 'Entdecken Sie spannende Jobmöglichkeiten in Deutschland und Vietnam. Wir verbinden Talente mit Chancen.'; ?></p>
                    
                    <div class="hero-actions">
                        <a href="#search-section" class="btn btn-primary"><?php echo t('search'); ?></a>
                        <a href="contact.php" class="btn btn-secondary"><?php echo t('contact_us'); ?></a>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <div class="hero-image-container">
                        <img src="a_picturesque_land_image_.jpg" alt="Job Opportunities" class="hero-main-image">
                        <div class="hero-image-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search and Filter Section -->
    <section id="search-section" class="search-filter-section">
        <div class="container">
            <div class="search-filter-container">
                <form method="GET" action="" class="search-filter-form">
                    <div class="search-row">
                        <div class="search-field">
                            <input type="text" name="search" placeholder="<?php echo t('search'); ?>..." 
                                   value="<?php echo htmlspecialchars($searchQuery); ?>">
                        </div>
                        
                        <div class="filter-field">
                            <select name="category">
                                <option value=""><?php echo t('all'); ?> <?php echo t('category'); ?></option>
                                <?php foreach ($jobCategories as $category): ?>
                                    <option value="<?php echo htmlspecialchars($category); ?>" 
                                            <?php echo $selectedCategory === $category ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="filter-field">
                            <select name="location">
                                <option value=""><?php echo t('all'); ?> <?php echo t('location'); ?></option>
                                <option value="Berlin" <?php echo $selectedLocation === 'Berlin' ? 'selected' : ''; ?>>Berlin</option>
                                <option value="München" <?php echo $selectedLocation === 'München' ? 'selected' : ''; ?>>München</option>
                                <option value="Hamburg" <?php echo $selectedLocation === 'Hamburg' ? 'selected' : ''; ?>>Hamburg</option>
                                <option value="Frankfurt" <?php echo $selectedLocation === 'Frankfurt' ? 'selected' : ''; ?>>Frankfurt</option>
                                <option value="Köln" <?php echo $selectedLocation === 'Köln' ? 'selected' : ''; ?>>Köln</option>
                                <option value="Stuttgart" <?php echo $selectedLocation === 'Stuttgart' ? 'selected' : ''; ?>>Stuttgart</option>
                                <option value="Düsseldorf" <?php echo $selectedLocation === 'Düsseldorf' ? 'selected' : ''; ?>>Düsseldorf</option>
                                <option value="Dortmund" <?php echo $selectedLocation === 'Dortmund' ? 'selected' : ''; ?>>Dortmund</option>
                                <option value="Essen" <?php echo $selectedLocation === 'Essen' ? 'selected' : ''; ?>>Essen</option>
                                <option value="Leipzig" <?php echo $selectedLocation === 'Leipzig' ? 'selected' : ''; ?>>Leipzig</option>
                            </select>
                        </div>
                        
                        <div class="search-button">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> <?php echo t('search'); ?>
                            </button>
                        </div>
                    </div>
                </form>
                
                <?php if (!empty($searchQuery) || !empty($selectedCategory) || !empty($selectedLocation)): ?>
                    <div class="active-filters">
                        <span><?php echo t('active_filters'); ?>:</span>
                        <?php if (!empty($searchQuery)): ?>
                            <span class="filter-tag"><?php echo t('search'); ?>: <?php echo htmlspecialchars($searchQuery); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($selectedCategory)): ?>
                            <span class="filter-tag"><?php echo t('category'); ?>: <?php echo htmlspecialchars($selectedCategory); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($selectedLocation)): ?>
                            <span class="filter-tag"><?php echo t('location'); ?>: <?php echo htmlspecialchars($selectedLocation); ?></span>
                        <?php endif; ?>
                        <a href="jobs.php" class="clear-filters"><?php echo t('clear_filters'); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Jobs List Section -->
    <section class="jobs-list-section">
        <div class="container">
            <div class="jobs-header">
                <h2><?php echo t('available_jobs'); ?></h2>
                <p class="jobs-count">
                    <?php 
                    $count = count($allJobs);
                    if ($currentLang === 'vn') {
                        echo "Tìm thấy {$count} việc làm";
                    } else {
                        echo "{$count} Stellen gefunden";
                    }
                    ?>
                </p>
            </div>

            <?php if (empty($allJobs)): ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3><?php echo t('no_results'); ?></h3>
                    <p><?php echo $currentLang === 'vn' ? 'Không tìm thấy việc làm phù hợp với tiêu chí tìm kiếm của bạn.' : 'Keine Stellen gefunden, die Ihren Suchkriterien entsprechen.'; ?></p>
                    <a href="jobs.php" class="btn btn-secondary"><?php echo t('view_all_jobs'); ?></a>
                </div>
            <?php else: ?>
                <div class="jobs-grid">
                    <?php foreach ($allJobs as $job): ?>
                        <div class="job-card <?php echo $job['is_featured'] ? 'featured' : ''; ?>">
                            <?php if ($job['is_featured']): ?>
                                <div class="featured-badge">
                                    <i class="fas fa-star"></i> <?php echo t('featured'); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="job-header">
                                <h3 class="job-title">
                                    <?php echo htmlspecialchars($currentLang === 'vn' ? $job['title_vn'] : $job['title']); ?>
                                </h3>
                                <div class="job-company">
                                    <i class="fas fa-building"></i>
                                    <?php echo htmlspecialchars($currentLang === 'vn' ? $job['company_vn'] : $job['company']); ?>
                                </div>
                            </div>
                            
                            <div class="job-details">
                                <div class="job-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <?php echo htmlspecialchars($currentLang === 'vn' ? $job['location_vn'] : $job['location']); ?>
                                </div>
                                
                                <?php if (!empty($job['salary']) || !empty($job['salary_vn'])): ?>
                                    <div class="job-salary">
                                        <i class="fas fa-euro-sign"></i>
                                        <?php echo htmlspecialchars($currentLang === 'vn' ? $job['salary_vn'] : $job['salary']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="job-date">
                                    <i class="fas fa-calendar"></i>
                                    <?php echo date('d.m.Y', strtotime($job['created_at'])); ?>
                                </div>
                            </div>
                            
                            <div class="job-description">
                                <?php 
                                $description = $currentLang === 'vn' ? $job['description_vn'] : $job['description'];
                                echo htmlspecialchars(substr($description, 0, 150)) . (strlen($description) > 150 ? '...' : '');
                                ?>
                            </div>
                            
                            <div class="job-actions">
                                <a href="job-detail.php?id=<?php echo $job['id']; ?>" class="btn btn-outline">
                                    <?php echo t('view_details'); ?>
                                </a>
                                <a href="apply.php?job_id=<?php echo $job['id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i> <?php echo t('apply'); ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination -->
                <?php if (count($allJobs) > 12): ?>
                    <div class="pagination">
                        <a href="#" class="page-link active">1</a>
                        <a href="#" class="page-link">2</a>
                        <a href="#" class="page-link">3</a>
                        <span class="page-dots">...</span>
                        <a href="#" class="page-link">10</a>
                        <a href="#" class="page-link next">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2><?php echo $currentLang === 'vn' ? 'Không tìm thấy việc làm phù hợp?' : 'Keine passende Stelle gefunden?'; ?></h2>
                <p><?php echo $currentLang === 'vn' ? 'Lassen Sie uns wissen, was Sie suchen. Wir helfen Ihnen gerne dabei, die perfekte Stelle zu finden.' : 'Lassen Sie uns wissen, was Sie suchen. Wir helfen Ihnen gerne dabei, die perfekte Stelle zu finden.'; ?></p>
                <div class="cta-buttons">
                    <a href="contact.php" class="btn btn-primary">
                        <i class="fas fa-envelope"></i> <?php echo t('contact_us'); ?>
                    </a>
                    <a href="newsletter.php" class="btn btn-outline">
                        <i class="fas fa-bell"></i> <?php echo t('job_alerts'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="js/main.js"></script>
    <script>
        // Live-Suche mit AJAX
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[name="search"]');
            const categorySelect = document.querySelector('select[name="category"]');
            const locationSelect = document.querySelector('select[name="location"]');
            
            let searchTimeout;
            
            function performLiveSearch() {
                const query = searchInput.value;
                const category = categorySelect.value;
                const location = locationSelect.value;
                
                const url = new URL(window.location);
                url.searchParams.set('search', query);
                url.searchParams.set('category', category);
                url.searchParams.set('location', location);
                
                window.history.pushState({}, '', url);
                
                // AJAX Request für Live-Suche
                fetch(`api/frontend-api.php?action=search_jobs&query=${encodeURIComponent(query)}&category=${encodeURIComponent(category)}&location=${encodeURIComponent(location)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            updateJobsList(data.data);
                        }
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                    });
            }
            
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(performLiveSearch, 500);
            });
            
            categorySelect.addEventListener('change', performLiveSearch);
            locationSelect.addEventListener('change', performLiveSearch);
            
            function updateJobsList(jobs) {
                const jobsGrid = document.querySelector('.jobs-grid');
                const jobsCount = document.querySelector('.jobs-count');
                
                if (jobs.length === 0) {
                    jobsGrid.innerHTML = `
                        <div class="no-results">
                            <i class="fas fa-search"></i>
                            <h3>${t('no_results')}</h3>
                            <p>${currentLang === 'vn' ? 'Không tìm thấy việc làm phù hợp.' : 'Keine Stellen gefunden.'}</p>
                        </div>
                    `;
                    jobsCount.textContent = currentLang === 'vn' ? 'Tìm thấy 0 việc làm' : '0 Stellen gefunden';
                    return;
                }
                
                jobsGrid.innerHTML = jobs.map(job => `
                    <div class="job-card ${job.is_featured ? 'featured' : ''}">
                        ${job.is_featured ? `
                            <div class="featured-badge">
                                <i class="fas fa-star"></i> ${t('featured')}
                            </div>
                        ` : ''}
                        
                        <div class="job-header">
                            <h3 class="job-title">${currentLang === 'vn' ? job.title_vn : job.title}</h3>
                            <div class="job-company">
                                <i class="fas fa-building"></i>
                                ${currentLang === 'vn' ? job.company_vn : job.company}
                            </div>
                        </div>
                        
                        <div class="job-details">
                            <div class="job-location">
                                <i class="fas fa-map-marker-alt"></i>
                                ${currentLang === 'vn' ? job.location_vn : job.location}
                            </div>
                            
                            ${(currentLang === 'vn' ? job.salary_vn : job.salary) ? `
                                <div class="job-salary">
                                    <i class="fas fa-euro-sign"></i>
                                    ${currentLang === 'vn' ? job.salary_vn : job.salary}
                                </div>
                            ` : ''}
                            
                            <div class="job-date">
                                <i class="fas fa-calendar"></i>
                                ${new Date(job.created_at).toLocaleDateString('de-DE')}
                            </div>
                        </div>
                        
                        <div class="job-description">
                            ${(currentLang === 'vn' ? job.description_vn : job.description).substring(0, 150)}${(currentLang === 'vn' ? job.description_vn : job.description).length > 150 ? '...' : ''}
                        </div>
                        
                        <div class="job-actions">
                            <a href="job-detail.php?id=${job.id}" class="btn btn-outline">
                                ${t('view_details')}
                            </a>
                            <a href="apply.php?job_id=${job.id}" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> ${t('apply')}
                            </a>
                        </div>
                    </div>
                `).join('');
                
                                 jobsCount.textContent = currentLang === 'vn' ? `Tìm thấy ${jobs.length} việc làm` : `${jobs.length} Stellen gefunden`;
             }
             
             // Globale Variablen für JavaScript
             const currentLang = '<?php echo $currentLang; ?>';
             const t = function(key) {
                 const translations = {
                     'de': {
                         'no_results': 'Keine Ergebnisse gefunden',
                         'featured': 'Hervorgehoben',
                         'view_details': 'Details anzeigen',
                         'apply': 'Bewerben'
                     },
                     'vn': {
                         'no_results': 'Không tìm thấy kết quả',
                         'featured': 'Nổi bật',
                         'view_details': 'Xem chi tiết',
                         'apply': 'Ứng tuyển'
                     }
                 };
                 return translations[currentLang]?.[key] || key;
             };
         });
     </script>
</body>
</html> 