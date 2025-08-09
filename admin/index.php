<?php
require_once 'functions.php';

// Require login
requireLogin();

// Handle logout
if (isset($_GET['logout'])) {
    logout();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'save_page':
            savePage($_POST);
            break;
        case 'save_news':
            saveNews($_POST);
            break;
        case 'delete_news':
            deleteNews($_POST);
            break;
        case 'save_job':
            saveJob($_POST);
            break;
        case 'delete_job':
            deleteJob($_POST);
            break;
        case 'update_application':
            updateApplication($_POST);
            break;
        case 'upload_media':
            uploadMedia($_FILES);
            break;
        case 'delete_media':
            deleteMedia($_POST);
            break;
        case 'save_settings':
            saveSettings($_POST);
            break;
        case 'save_user':
            saveUser($_POST);
            break;
        case 'delete_user':
            deleteUser($_POST);
            break;
    }
}

// Get user info
$current_user = getCurrentUser();

// Get dashboard data
$stats = getDashboardStats();
$activities = getRecentActivities();
$pages = getPages();
$news = getNews();
$jobs = getJobs();
$applications = getApplications();
$media = getMedia();
$settings = getSettings();
$users = getUsers();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEVI CMS - Admin Dashboard</title>
    <meta name="description" content="Content Management System für DEVI Career Solutions">
    <link rel="stylesheet" href="blue-green-theme.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Fallback styles für den Fall, dass admin.css nicht lädt */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            color: #333;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #2563eb 0%, #059669 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }
        
        .admin-header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-logo h1 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .admin-logo span {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .admin-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-name {
            font-weight: 500;
        }
        
        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .admin-nav {
            background: white;
            border-bottom: 1px solid #e9ecef;
            position: fixed;
            top: 100px;
            left: 0;
            right: 0;
            z-index: 999;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .admin-nav-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .admin-menu {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 0;
        }
        
        .admin-menu li {
            margin: 0;
        }
        
        .admin-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1.5rem;
            color: #6c757d;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }
        
        .admin-menu a:hover {
            color: #2563eb;
            background: #f8f9fa;
        }
        
        .admin-menu li.active a {
            color: #2563eb;
            background: #f0f9ff;
            border-bottom-color: #2563eb;
        }
        
        .admin-main {
            margin-top: 160px;
            padding: 2rem;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .admin-section {
            display: none;
        }
        
        .admin-section.active {
            display: block;
        }
        
        .section-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e9ecef;
        }
        
        .section-header h2 {
            margin: 0 0 0.5rem 0;
            font-size: 2rem;
            font-weight: 700;
            color: #333;
        }
        
        .section-header p {
            margin: 0;
            color: #6c757d;
            font-size: 1.1rem;
        }
        
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #059669 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }
        
        .stat-content h3 {
            margin: 0 0 0.25rem 0;
            font-size: 2rem;
            font-weight: 700;
            color: #333;
        }
        
        .stat-content p {
            margin: 0;
            color: #6c757d;
            font-size: 1rem;
        }
        
        .dashboard-content {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }
        
        .dashboard-card {
            padding: 1.5rem;
            border-right: 1px solid #e9ecef;
        }
        
        .dashboard-card:last-child {
            border-right: none;
        }
        
        .dashboard-card h3 {
            margin: 0 0 1rem 0;
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }
        
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .activity-item i {
            color: #2563eb;
            font-size: 1.2rem;
            margin-top: 0.2rem;
        }
        
        .activity-content p {
            margin: 0 0 0.25rem 0;
            font-size: 0.9rem;
            color: #333;
        }
        
        .activity-content span {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .quick-action {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
        }
        
        .quick-action:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        
        .quick-action i {
            color: #2563eb;
            font-size: 1.2rem;
        }
        
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .dashboard-card {
                border-right: none;
                border-bottom: 1px solid #e9ecef;
            }
            
            .dashboard-card:last-child {
                border-bottom: none;
            }
        }
        
        @media (max-width: 768px) {
            .admin-header-content {
                padding: 0 1rem;
            }
            
            .admin-nav-content {
                padding: 0 1rem;
            }
            
            .admin-main {
                padding: 1rem;
                margin-top: 140px;
            }
            
            .admin-menu {
                flex-wrap: wrap;
            }
            
            .admin-menu a {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }
            
            .dashboard-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="admin-body">
    <!-- Admin Header -->
    <header class="admin-header">
        <div class="admin-header-content">
            <div class="admin-logo">
                <h1>DEVI CMS</h1>
                <span>Content Management System</span>
            </div>
            <div class="admin-user">
                <span class="user-name"><?php echo htmlspecialchars($current_user); ?></span>
                <a href="?logout=1" class="logout-btn" onclick="return confirm('Möchten Sie sich wirklich abmelden?')">
                    <i class="fas fa-sign-out-alt"></i>
                    Abmelden
                </a>
            </div>
        </div>
    </header>

    <!-- Admin Navigation -->
    <nav class="admin-nav">
        <div class="admin-nav-content">
            <ul class="admin-menu">
                <li class="active">
                    <a href="#dashboard" onclick="showSection('dashboard')">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="#pages" onclick="showSection('pages')">
                        <i class="fas fa-file-alt"></i>
                        Seiten
                    </a>
                </li>
                <li>
                    <a href="#news" onclick="showSection('news')">
                        <i class="fas fa-newspaper"></i>
                        News
                    </a>
                </li>
                <li>
                    <a href="#jobs" onclick="showSection('jobs')">
                        <i class="fas fa-briefcase"></i>
                        Jobs
                    </a>
                </li>
                <li>
                    <a href="#applications" onclick="showSection('applications')">
                        <i class="fas fa-paper-plane"></i>
                        Bewerbungen
                    </a>
                </li>
                <li>
                    <a href="#media" onclick="showSection('media')">
                        <i class="fas fa-images"></i>
                        Medien
                    </a>
                </li>
                <li>
                    <a href="#settings" onclick="showSection('settings')">
                        <i class="fas fa-cog"></i>
                        Einstellungen
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="admin-main">
        <!-- Dashboard Section -->
        <section id="dashboard" class="admin-section active">
            <div class="section-header">
                <h2>Dashboard</h2>
                <p>Willkommen im DEVI Content Management System</p>
            </div>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['pages']; ?></h3>
                        <p>Seiten</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['news']; ?></h3>
                        <p>News</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['jobs']; ?></h3>
                        <p>Jobs</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['applications']; ?></h3>
                        <p>Bewerbungen</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-content">
                <div class="dashboard-grid">
                    <div class="dashboard-card">
                        <h3>Letzte Aktivitäten</h3>
                        <div class="activity-list">
                            <?php foreach ($activities as $activity): ?>
                            <div class="activity-item">
                                <i class="<?php echo $activity['icon']; ?>"></i>
                                <div class="activity-content">
                                    <p><?php echo htmlspecialchars($activity['message']); ?></p>
                                    <span><?php echo htmlspecialchars($activity['time']); ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <h3>Schnellzugriff</h3>
                        <div class="quick-actions">
                            <a href="#pages" onclick="showSection('pages')" class="quick-action">
                                <i class="fas fa-file-alt"></i>
                                <span>Seite bearbeiten</span>
                            </a>
                            <a href="#news" onclick="showSection('news')" class="quick-action">
                                <i class="fas fa-newspaper"></i>
                                <span>News erstellen</span>
                            </a>
                            <a href="#jobs" onclick="showSection('jobs')" class="quick-action">
                                <i class="fas fa-briefcase"></i>
                                <span>Job hinzufügen</span>
                            </a>
                            <a href="#media" onclick="showSection('media')" class="quick-action">
                                <i class="fas fa-images"></i>
                                <span>Medien verwalten</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pages Section -->
        <section id="pages" class="admin-section">
            <div class="section-header">
                <h2>Seiten verwalten</h2>
                <p>Bearbeiten Sie die Inhalte Ihrer Website</p>
            </div>
            
            <div class="content-grid">
                <div class="content-list">
                    <div class="list-header">
                        <h3>Verfügbare Seiten</h3>
                        <button class="btn btn-primary" onclick="showPageEditor()">
                            <i class="fas fa-plus"></i> Neue Seite
                        </button>
                    </div>
                    
                    <div class="list-content">
                        <?php foreach ($pages as $page): ?>
                        <div class="list-item" onclick="editPage('<?php echo $page['id']; ?>')">
                            <div class="item-info">
                                <h4><?php echo htmlspecialchars($page['title']); ?></h4>
                                <p><?php echo htmlspecialchars($page['description']); ?></p>
                            </div>
                            <div class="item-status">
                                <span class="status-badge <?php echo getStatusClass($page['status']); ?>">
                                    <?php echo getStatusText($page['status']); ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="content-editor" id="page-editor" style="display: none;">
                    <div class="editor-header">
                        <h3>Seite bearbeiten</h3>
                        <button class="btn btn-secondary" onclick="closePageEditor()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <form class="editor-form" method="POST">
                        <input type="hidden" name="action" value="save_page">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="form-group">
                            <label for="page_title">Seitentitel</label>
                            <input type="text" id="page_title" name="page_title" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="page_content">Inhalt</label>
                            <textarea id="page_content" name="page_content" rows="15" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="page_status">Status</label>
                            <select id="page_status" name="page_status">
                                <option value="active">Aktiv</option>
                                <option value="draft">Entwurf</option>
                                <option value="archived">Archiviert</option>
                            </select>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Speichern
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="closePageEditor()">
                                Abbrechen
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- News Section -->
        <section id="news" class="admin-section">
            <div class="section-header">
                <h2>News verwalten</h2>
                <p>Erstellen und bearbeiten Sie News-Artikel</p>
            </div>
            
            <div class="content-grid">
                <div class="content-list">
                    <div class="list-header">
                        <h3>News-Artikel</h3>
                        <button class="btn btn-primary" onclick="showNewsEditor()">
                            <i class="fas fa-plus"></i> Neuer Artikel
                        </button>
                    </div>
                    
                    <div class="list-content">
                        <?php foreach ($news as $article): ?>
                        <div class="list-item">
                            <div class="item-info" onclick="editNews('<?php echo $article['id']; ?>')">
                                <h4><?php echo htmlspecialchars($article['title']); ?></h4>
                                <p class="news-excerpt"><?php echo htmlspecialchars($article['excerpt'] ?? substr($article['content'], 0, 100)) . '...'; ?></p>
                                <div class="news-meta">
                                    <small>Kategorie: <?php echo htmlspecialchars($article['category'] ?? 'Allgemein'); ?></small>
                                    <small>Erstellt: <?php echo formatDate($article['created_at']); ?></small>
                                    <?php if ($article['featured']): ?>
                                        <span class="featured-badge">Featured</span>
                                    <?php endif; ?>
                                    <small>Aufrufe: <?php echo $article['view_count'] ?? 0; ?></small>
                                </div>
                            </div>
                            <div class="item-actions">
                                <div class="item-status">
                                    <span class="status-badge <?php echo getStatusClass($article['status']); ?>">
                                        <?php echo getStatusText($article['status']); ?>
                                    </span>
                                </div>
                                <button class="btn btn-danger btn-sm" onclick="deleteNews('<?php echo $article['id']; ?>', '<?php echo htmlspecialchars($article['title']); ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="content-editor" id="news-editor" style="display: none;">
                    <div class="editor-header">
                        <h3>News-Artikel bearbeiten</h3>
                        <button class="btn btn-secondary" onclick="closeNewsEditor()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <form class="editor-form" method="POST">
                        <input type="hidden" name="action" value="save_news">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <input type="hidden" id="news_id" name="news_id">
                        
                        <div class="language-tabs">
                            <button type="button" class="tab-btn active" onclick="switchLanguage('de')">Deutsch</button>
                            <button type="button" class="tab-btn" onclick="switchLanguage('vn')">Tiếng Việt</button>
                        </div>
                        
                        <div class="language-content" id="de-content">
                            <div class="form-group">
                                <label for="news_title">Titel (Deutsch)</label>
                                <input type="text" id="news_title" name="news_title" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="news_excerpt">Kurzbeschreibung (Deutsch)</label>
                                <textarea id="news_excerpt" name="news_excerpt" rows="3"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="news_content">Inhalt (Deutsch)</label>
                                <textarea id="news_content" name="news_content" rows="15" required></textarea>
                            </div>
                        </div>
                        
                        <div class="language-content" id="vn-content" style="display: none;">
                            <div class="form-group">
                                <label for="news_title_vn">Tiêu đề (Tiếng Việt)</label>
                                <input type="text" id="news_title_vn" name="news_title_vn" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="news_excerpt_vn">Mô tả ngắn (Tiếng Việt)</label>
                                <textarea id="news_excerpt_vn" name="news_excerpt_vn" rows="3"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="news_content_vn">Nội dung (Tiếng Việt)</label>
                                <textarea id="news_content_vn" name="news_content_vn" rows="15" required></textarea>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="news_category">Kategorie</label>
                            <select id="news_category" name="news_category">
                                <option value="Allgemein">Allgemein</option>
                                <option value="Partnerschaften">Partnerschaften</option>
                                <option value="Erfolge">Erfolge</option>
                                <option value="Veranstaltungen">Veranstaltungen</option>
                                <option value="Karriere">Karriere</option>
                                <option value="Branchennews">Branchennews</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="news_image_url">Bild-URL (optional)</label>
                            <input type="url" id="news_image_url" name="news_image_url" placeholder="https://example.com/image.jpg">
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" id="news_featured" name="news_featured">
                                <span>Als Featured News markieren</span>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label for="news_status">Status</label>
                            <select id="news_status" name="news_status">
                                <option value="published">Veröffentlicht</option>
                                <option value="draft">Entwurf</option>
                                <option value="archived">Archiviert</option>
                            </select>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Speichern
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="closeNewsEditor()">
                                Abbrechen
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Jobs Section -->
        <section id="jobs" class="admin-section">
            <div class="section-header">
                <h2>Jobs verwalten</h2>
                <p>Verwalten Sie Stellenangebote</p>
            </div>
            
            <div class="content-grid">
                <div class="content-list">
                    <div class="list-header">
                        <h3>Stellenangebote</h3>
                        <button class="btn btn-primary" onclick="showJobEditor()">
                            <i class="fas fa-plus"></i> Neuer Job
                        </button>
                    </div>
                    
                    <div class="list-content">
                        <?php foreach ($jobs as $job): ?>
                        <div class="list-item" onclick="editJob('<?php echo $job['id']; ?>')">
                            <div class="item-info">
                                <h4><?php echo htmlspecialchars($job['title']); ?></h4>
                                <p class="job-subtitle"><?php echo htmlspecialchars($job['title_vn']); ?></p>
                                <p><strong><?php echo htmlspecialchars($job['company']); ?></strong> - <?php echo htmlspecialchars($job['location']); ?></p>
                                <p class="job-subtitle"><?php echo htmlspecialchars($job['company_vn']); ?> - <?php echo htmlspecialchars($job['location_vn']); ?></p>
                                <small>Gehalt: <?php echo htmlspecialchars($job['salary']); ?></small>
                                <?php if (!empty($job['salary_vn'])): ?>
                                <br><small class="job-subtitle">Lương: <?php echo htmlspecialchars($job['salary_vn']); ?></small>
                                <?php endif; ?>
                                <?php if ($job['is_featured']): ?>
                                <span class="featured-badge"><i class="fas fa-star"></i> Hervorgehoben</span>
                                <?php endif; ?>
                            </div>
                            <div class="item-status">
                                <span class="status-badge <?php echo getStatusClass($job['status']); ?>">
                                    <?php echo getStatusText($job['status']); ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="content-editor" id="job-editor" style="display: none;">
                    <div class="editor-header">
                        <h3>Job bearbeiten</h3>
                        <button class="btn btn-secondary" onclick="closeJobEditor()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <form class="editor-form" method="POST">
                        <input type="hidden" name="action" value="save_job">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <!-- Deutsche Felder -->
                        <div class="language-section">
                            <h4><i class="fas fa-flag"></i> Deutsche Version</h4>
                            
                            <div class="form-group">
                                <label for="job_title">Stellentitel (Deutsch)</label>
                                <input type="text" id="job_title" name="job_title" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="job_company">Unternehmen (Deutsch)</label>
                                <input type="text" id="job_company" name="job_company" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="job_location">Standort (Deutsch)</label>
                                <input type="text" id="job_location" name="job_location" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="job_salary">Gehalt (Deutsch)</label>
                                <input type="text" id="job_salary" name="job_salary" placeholder="z.B. 4.500 - 5.400 € monatlich brutto">
                            </div>
                            
                            <div class="form-group">
                                <label for="job_description">Beschreibung (Deutsch)</label>
                                <textarea id="job_description" name="job_description" rows="8" required></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="job_requirements">Anforderungen (Deutsch)</label>
                                <textarea id="job_requirements" name="job_requirements" rows="6"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="job_benefits">Vorteile (Deutsch)</label>
                                <textarea id="job_benefits" name="job_benefits" rows="6"></textarea>
                            </div>
                        </div>
                        
                        <!-- Vietnamesische Felder -->
                        <div class="language-section">
                            <h4><i class="fas fa-flag"></i> Vietnamesische Version</h4>
                            
                            <div class="form-group">
                                <label for="job_title_vn">Stellentitel (Vietnamesisch)</label>
                                <input type="text" id="job_title_vn" name="job_title_vn" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="job_company_vn">Unternehmen (Vietnamesisch)</label>
                                <input type="text" id="job_company_vn" name="job_company_vn" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="job_location_vn">Standort (Vietnamesisch)</label>
                                <input type="text" id="job_location_vn" name="job_location_vn" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="job_salary_vn">Gehalt (Vietnamesisch)</label>
                                <input type="text" id="job_salary_vn" name="job_salary_vn" placeholder="Ví dụ: 4.500 - 5.400 € lương tháng gộp">
                            </div>
                            
                            <div class="form-group">
                                <label for="job_description_vn">Beschreibung (Vietnamesisch)</label>
                                <textarea id="job_description_vn" name="job_description_vn" rows="8" required></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="job_requirements_vn">Anforderungen (Vietnamesisch)</label>
                                <textarea id="job_requirements_vn" name="job_requirements_vn" rows="6"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="job_benefits_vn">Vorteile (Vietnamesisch)</label>
                                <textarea id="job_benefits_vn" name="job_benefits_vn" rows="6"></textarea>
                            </div>
                        </div>
                        
                        <!-- Gemeinsame Felder -->
                        <div class="form-group">
                            <label for="job_contact_email">Kontakt-E-Mail</label>
                            <input type="email" id="job_contact_email" name="job_contact_email">
                        </div>
                        
                        <div class="form-group">
                            <label for="job_contact_phone">Kontakt-Telefon</label>
                            <input type="text" id="job_contact_phone" name="job_contact_phone">
                        </div>
                        
                        <div class="form-group">
                            <label for="job_status">Status</label>
                            <select id="job_status" name="job_status">
                                <option value="active">Aktiv</option>
                                <option value="draft">Entwurf</option>
                                <option value="closed">Geschlossen</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" id="job_featured" name="job_featured" value="1">
                                <span class="checkmark"></span>
                                Als hervorgehoben markieren
                            </label>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Speichern
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="closeJobEditor()">
                                Abbrechen
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Applications Section -->
        <section id="applications" class="admin-section">
            <div class="section-header">
                <h2>Bewerbungen</h2>
                <p>Verwalten Sie eingehende Bewerbungen</p>
            </div>
            
            <div class="applications-container">
                <div class="applications-filters">
                    <select id="status-filter" onchange="filterApplications()">
                        <option value="">Alle Status</option>
                        <option value="new">Neu</option>
                        <option value="reviewed">Überprüft</option>
                        <option value="accepted">Angenommen</option>
                        <option value="rejected">Abgelehnt</option>
                    </select>
                </div>
                
                <div class="applications-list">
                    <?php foreach ($applications as $application): ?>
                    <div class="application-item" data-status="<?php echo $application['status']; ?>">
                        <div class="application-header">
                            <h4><?php echo htmlspecialchars($application['name']); ?></h4>
                            <span class="status-badge <?php echo getStatusClass($application['status']); ?>">
                                <?php echo getStatusText($application['status']); ?>
                            </span>
                        </div>
                        <div class="application-details">
                            <p><strong>Position:</strong> <?php echo htmlspecialchars($application['position']); ?></p>
                            <p><strong>E-Mail:</strong> <?php echo htmlspecialchars($application['email']); ?></p>
                            <p><strong>Datum:</strong> <?php echo formatDate($application['date']); ?></p>
                        </div>
                        <div class="application-actions">
                            <button class="btn btn-sm btn-primary" onclick="viewApplication('<?php echo $application['id']; ?>')">
                                <i class="fas fa-eye"></i> Ansehen
                            </button>
                            <button class="btn btn-sm btn-success" onclick="updateApplicationStatus('<?php echo $application['id']; ?>', 'accepted')">
                                <i class="fas fa-check"></i> Annehmen
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="updateApplicationStatus('<?php echo $application['id']; ?>', 'rejected')">
                                <i class="fas fa-times"></i> Ablehnen
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Media Section -->
        <section id="media" class="admin-section">
            <div class="section-header">
                <h2>Medien verwalten</h2>
                <p>Verwalten Sie Bilder und Dateien</p>
            </div>
            
            <div class="media-container">
                <div class="media-upload">
                    <form method="POST" enctype="multipart/form-data" class="upload-form">
                        <input type="hidden" name="action" value="upload_media">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="upload-area" id="upload-area">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Dateien hier hineinziehen oder klicken zum Auswählen</p>
                            <input type="file" id="media_files" name="media_files[]" multiple accept="image/*,.pdf,.doc,.docx" style="display: none;">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Hochladen
                        </button>
                    </form>
                </div>
                
                <div class="media-grid">
                    <?php foreach ($media as $item): ?>
                    <div class="media-item">
                        <div class="media-preview">
                            <?php if (pathinfo($item['filename'], PATHINFO_EXTENSION) === 'png' || pathinfo($item['filename'], PATHINFO_EXTENSION) === 'jpg' || pathinfo($item['filename'], PATHINFO_EXTENSION) === 'jpeg'): ?>
                                <img src="<?php echo $item['url']; ?>" alt="<?php echo htmlspecialchars($item['description']); ?>">
                            <?php else: ?>
                                <i class="fas fa-file"></i>
                            <?php endif; ?>
                        </div>
                        <div class="media-info">
                            <h4><?php echo htmlspecialchars($item['filename']); ?></h4>
                            <p><?php echo htmlspecialchars($item['description']); ?></p>
                            <small><?php echo $item['size']; ?></small>
                        </div>
                        <div class="media-actions">
                            <button class="btn btn-sm btn-secondary" onclick="copyMediaUrl('<?php echo $item['url']; ?>')">
                                <i class="fas fa-copy"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteMedia('<?php echo $item['id']; ?>')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Settings Section -->
        <section id="settings" class="admin-section">
            <div class="section-header">
                <h2>Einstellungen</h2>
                <p>Konfigurieren Sie das CMS</p>
            </div>
            
            <div class="settings-container">
                <form method="POST" class="settings-form">
                    <input type="hidden" name="action" value="save_settings">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="settings-section">
                        <h3>Website-Einstellungen</h3>
                        
                        <div class="form-group">
                            <label for="site_title">Website-Titel</label>
                            <input type="text" id="site_title" name="site_title" value="<?php echo htmlspecialchars($settings['site_title'] ?? 'DEVI Career Solutions'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="site_description">Website-Beschreibung</label>
                            <textarea id="site_description" name="site_description" rows="3"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="contact_email">Kontakt-E-Mail</label>
                            <input type="email" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="contact_phone">Kontakt-Telefon</label>
                            <input type="text" id="contact_phone" name="contact_phone" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="settings-section">
                        <h3>CMS-Einstellungen</h3>
                        
                        <div class="form-group">
                            <label for="items_per_page">Einträge pro Seite</label>
                            <select id="items_per_page" name="items_per_page">
                                <option value="10" <?php echo ($settings['items_per_page'] ?? '10') == '10' ? 'selected' : ''; ?>>10</option>
                                <option value="20" <?php echo ($settings['items_per_page'] ?? '10') == '20' ? 'selected' : ''; ?>>20</option>
                                <option value="50" <?php echo ($settings['items_per_page'] ?? '10') == '50' ? 'selected' : ''; ?>>50</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="auto_save">Auto-Save aktivieren</label>
                            <input type="checkbox" id="auto_save" name="auto_save" value="1" <?php echo ($settings['auto_save'] ?? false) ? 'checked' : ''; ?>>
                        </div>
                        
                        <div class="form-group">
                            <label for="backup_enabled">Automatische Backups</label>
                            <input type="checkbox" id="backup_enabled" name="backup_enabled" value="1" <?php echo ($settings['backup_enabled'] ?? false) ? 'checked' : ''; ?>>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Einstellungen speichern
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <script src="admin.js"></script>
</body>
</html> 