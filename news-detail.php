<?php
require_once 'includes/functions.php';
require_once 'includes/database.php';

// Get news ID from URL
$news_id = $_GET['id'] ?? 0;

if (!$news_id) {
    header('Location: news.php');
    exit();
}

// Get news data
$db = getDB();
$connection = $db->getConnection();

$stmt = $connection->prepare("
    SELECT id, title, title_vn, content, content_vn, excerpt, excerpt_vn, 
           category, image_url, featured, created_at, view_count
    FROM news 
    WHERE id = ? AND status = 'published'
");
$stmt->execute([$news_id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    header('Location: news.php');
    exit();
}

// Update view count
$stmt = $connection->prepare("UPDATE news SET view_count = view_count + 1 WHERE id = ?");
$stmt->execute([$news_id]);

// Get related news
$stmt = $connection->prepare("
    SELECT id, title, title_vn, excerpt, excerpt_vn, category, image_url, created_at
    FROM news 
    WHERE id != ? AND category = ? AND status = 'published'
    ORDER BY created_at DESC 
    LIMIT 3
");
$stmt->execute([$news_id, $news['category']]);
$relatedNews = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get current language
$currentLang = getCurrentLanguage();
$title = $currentLang === 'vn' ? $news['title_vn'] : $news['title'];
$content = $currentLang === 'vn' ? $news['content_vn'] : $news['content'];
$excerpt = $currentLang === 'vn' ? $news['excerpt_vn'] : $news['excerpt'];
?>
<!DOCTYPE html>
<html lang="<?php echo $currentLang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?> - DEVI Career Solutions GmbH</title>
    <meta name="description" content="<?php echo htmlspecialchars($excerpt); ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="https://devi-manpower.com/news-detail.php?id=<?php echo $news_id; ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($excerpt); ?>">
    <?php if ($news['image_url']): ?>
    <meta property="og:image" content="https://devi-manpower.com/<?php echo htmlspecialchars($news['image_url']); ?>">
    <?php endif; ?>
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://devi-manpower.com/news-detail.php?id=<?php echo $news_id; ?>">
    <meta property="twitter:title" content="<?php echo htmlspecialchars($title); ?>">
    <meta property="twitter:description" content="<?php echo htmlspecialchars($excerpt); ?>">
    <?php if ($news['image_url']): ?>
    <meta property="twitter:image" content="https://devi-manpower.com/<?php echo htmlspecialchars($news['image_url']); ?>">
    <?php endif; ?>
    
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="Logo.png">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Breadcrumb -->
    <section class="breadcrumb-section">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="index.php"><?php echo t('home'); ?></a>
                <i class="fas fa-chevron-right"></i>
                <a href="news.php"><?php echo t('news'); ?></a>
                <i class="fas fa-chevron-right"></i>
                <span><?php echo htmlspecialchars($title); ?></span>
            </nav>
        </div>
    </section>

    <!-- News Detail -->
    <section class="news-detail-section">
        <div class="container">
            <div class="news-detail-container">
                <!-- Main Content -->
                <div class="news-detail-main">
                    <article class="news-article">
                        <!-- Article Header -->
                        <header class="article-header">
                            <div class="article-meta">
                                <div class="article-category">
                                    <i class="fas fa-tag"></i>
                                    <span><?php echo htmlspecialchars($news['category']); ?></span>
                                </div>
                                <div class="article-date">
                                    <i class="fas fa-calendar"></i>
                                    <span><?php echo date('d.m.Y', strtotime($news['created_at'])); ?></span>
                                </div>
                                <div class="article-views">
                                    <i class="fas fa-eye"></i>
                                    <span><?php echo $news['view_count'] + 1; ?> <?php echo t('views'); ?></span>
                                </div>
                            </div>
                            
                            <h1 class="article-title"><?php echo htmlspecialchars($title); ?></h1>
                            
                            <?php if ($excerpt): ?>
                            <div class="article-excerpt">
                                <p><?php echo htmlspecialchars($excerpt); ?></p>
                            </div>
                            <?php endif; ?>
                        </header>

                        <!-- Article Image -->
                        <?php if ($news['image_url']): ?>
                        <div class="article-image">
                            <img src="<?php echo htmlspecialchars($news['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($title); ?>">
                        </div>
                        <?php endif; ?>

                        <!-- Article Content -->
                        <div class="article-content">
                            <?php echo nl2br(htmlspecialchars($content)); ?>
                        </div>

                        <!-- Article Footer -->
                        <footer class="article-footer">
                            <div class="article-tags">
                                <span class="tag"><?php echo htmlspecialchars($news['category']); ?></span>
                                <?php if ($news['featured']): ?>
                                <span class="tag featured"><?php echo t('featured'); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="article-share">
                                <span><?php echo t('share'); ?>:</span>
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://devi-manpower.com/news-detail.php?id=' . $news_id); ?>" 
                                   target="_blank" class="share-link facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('https://devi-manpower.com/news-detail.php?id=' . $news_id); ?>&text=<?php echo urlencode($title); ?>" 
                                   target="_blank" class="share-link twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode('https://devi-manpower.com/news-detail.php?id=' . $news_id); ?>" 
                                   target="_blank" class="share-link linkedin">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div>
                        </footer>
                    </article>
                </div>

                <!-- Sidebar -->
                <aside class="news-sidebar">
                    <!-- Related News -->
                    <?php if (!empty($relatedNews)): ?>
                    <div class="sidebar-widget">
                        <h3 class="widget-title"><?php echo t('related-news'); ?></h3>
                        <div class="related-news-list">
                            <?php foreach ($relatedNews as $related): ?>
                            <div class="related-news-item">
                                <?php if ($related['image_url']): ?>
                                <div class="related-news-image">
                                    <img src="<?php echo htmlspecialchars($related['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($currentLang === 'vn' ? $related['title_vn'] : $related['title']); ?>">
                                </div>
                                <?php endif; ?>
                                <div class="related-news-content">
                                    <h4>
                                        <a href="news-detail.php?id=<?php echo $related['id']; ?>">
                                            <?php echo htmlspecialchars($currentLang === 'vn' ? $related['title_vn'] : $related['title']); ?>
                                        </a>
                                    </h4>
                                    <p><?php echo htmlspecialchars(substr($currentLang === 'vn' ? $related['excerpt_vn'] : $related['excerpt'], 0, 100)) . '...'; ?></p>
                                    <div class="related-news-meta">
                                        <span class="date"><?php echo date('d.m.Y', strtotime($related['created_at'])); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Newsletter Signup -->
                    <div class="sidebar-widget">
                        <h3 class="widget-title"><?php echo t('newsletter-title'); ?></h3>
                        <p><?php echo t('newsletter-description'); ?></p>
                        <form class="newsletter-form">
                            <input type="email" placeholder="<?php echo t('email-placeholder'); ?>" required>
                            <button type="submit" class="btn btn-primary"><?php echo t('subscribe'); ?></button>
                        </form>
                    </div>

                    <!-- Contact CTA -->
                    <div class="sidebar-widget">
                        <div class="cta-widget">
                            <h3><?php echo t('need-help'); ?></h3>
                            <p><?php echo t('contact-description'); ?></p>
                            <a href="contact.php" class="btn btn-primary"><?php echo t('contact-us'); ?></a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    
    <script src="script.js"></script>
</body>
</html> 