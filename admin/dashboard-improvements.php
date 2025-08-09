<?php
/**
 * Admin Dashboard Verbesserungen
 * Neue Features und Erweiterungen
 */

// 1. Erweiterte Statistiken
function getEnhancedDashboardStats() {
    $db = getDB();
    $connection = $db->getConnection();
    
    $stats = [];
    
    // Basis-Statistiken
    $stats['pages'] = $connection->query("SELECT COUNT(*) FROM pages")->fetchColumn();
    $stats['news'] = $connection->query("SELECT COUNT(*) FROM news")->fetchColumn();
    $stats['jobs'] = $connection->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
    $stats['applications'] = $connection->query("SELECT COUNT(*) FROM applications")->fetchColumn();
    
    // Neue Statistiken
    $stats['active_jobs'] = $connection->query("SELECT COUNT(*) FROM jobs WHERE status = 'active'")->fetchColumn();
    $stats['featured_jobs'] = $connection->query("SELECT COUNT(*) FROM jobs WHERE is_featured = 1")->fetchColumn();
    $stats['published_news'] = $connection->query("SELECT COUNT(*) FROM news WHERE status = 'published'")->fetchColumn();
    $stats['new_applications'] = $connection->query("SELECT COUNT(*) FROM applications WHERE status = 'new'")->fetchColumn();
    $stats['pending_applications'] = $connection->query("SELECT COUNT(*) FROM applications WHERE status = 'pending'")->fetchColumn();
    $stats['accepted_applications'] = $connection->query("SELECT COUNT(*) FROM applications WHERE status = 'accepted'")->fetchColumn();
    
    // Performance-Metriken
    $stats['total_views'] = $connection->query("SELECT SUM(view_count) FROM news")->fetchColumn() ?? 0;
    $stats['avg_views_per_news'] = $stats['news'] > 0 ? round($stats['total_views'] / $stats['news'], 1) : 0;
    
    // Zeitbasierte Statistiken
    $stats['jobs_this_month'] = $connection->query("SELECT COUNT(*) FROM jobs WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();
    $stats['applications_this_month'] = $connection->query("SELECT COUNT(*) FROM applications WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();
    
    return $stats;
}

// 2. Aktuelle Aktivitäten
function getRecentActivities($limit = 10) {
    $db = getDB();
    $connection = $db->getConnection();
    
    $activities = [];
    
    // Neue Bewerbungen
    $stmt = $connection->prepare("
        SELECT 'application' as type, 'Neue Bewerbung' as action, 
               CONCAT(a.first_name, ' ', a.last_name) as description,
               a.created_at as date, a.id as item_id
        FROM applications a 
        WHERE a.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        ORDER BY a.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    $activities = array_merge($activities, $stmt->fetchAll(PDO::FETCH_ASSOC));
    
    // Neue Jobs
    $stmt = $connection->prepare("
        SELECT 'job' as type, 'Neuer Job' as action, 
               title as description, created_at as date, id as item_id
        FROM jobs 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        ORDER BY created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    $activities = array_merge($activities, $stmt->fetchAll(PDO::FETCH_ASSOC));
    
    // Neue News
    $stmt = $connection->prepare("
        SELECT 'news' as type, 'Neue News' as action, 
               title as description, created_at as date, id as item_id
        FROM news 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        ORDER BY created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    $activities = array_merge($activities, $stmt->fetchAll(PDO::FETCH_ASSOC));
    
    // Sortieren nach Datum
    usort($activities, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    
    return array_slice($activities, 0, $limit);
}

// 3. Schnellaktionen
function getQuickActions() {
    return [
        [
            'title' => 'Neuen Job erstellen',
            'icon' => 'fas fa-plus',
            'url' => '#jobs',
            'action' => 'showSection(\'jobs\')',
            'color' => 'primary'
        ],
        [
            'title' => 'News veröffentlichen',
            'icon' => 'fas fa-newspaper',
            'url' => '#news',
            'action' => 'showSection(\'news\')',
            'color' => 'success'
        ],
        [
            'title' => 'Bewerbungen prüfen',
            'icon' => 'fas fa-eye',
            'url' => '#applications',
            'action' => 'showSection(\'applications\')',
            'color' => 'warning'
        ],
        [
            'title' => 'Einstellungen',
            'icon' => 'fas fa-cog',
            'url' => '#settings',
            'action' => 'showSection(\'settings\')',
            'color' => 'info'
        ]
    ];
}

// 4. System-Status
function getSystemStatus() {
    $status = [];
    
    // Datenbank-Verbindung
    try {
        $db = getDB();
        $connection = $db->getConnection();
        $status['database'] = ['status' => 'online', 'message' => 'Datenbank verbunden'];
    } catch (Exception $e) {
        $status['database'] = ['status' => 'error', 'message' => 'Datenbank-Fehler: ' . $e->getMessage()];
    }
    
    // PHP-Version
    $status['php'] = ['status' => 'online', 'message' => 'PHP ' . PHP_VERSION];
    
    // Speicher-Verbrauch
    $memory_usage = memory_get_usage(true);
    $memory_limit = ini_get('memory_limit');
    $status['memory'] = [
        'status' => 'online', 
        'message' => 'Speicher: ' . round($memory_usage / 1024 / 1024, 1) . 'MB / ' . $memory_limit
    ];
    
    // Upload-Verzeichnis
    $upload_dir = 'uploads/';
    if (is_dir($upload_dir) && is_writable($upload_dir)) {
        $status['uploads'] = ['status' => 'online', 'message' => 'Upload-Verzeichnis verfügbar'];
    } else {
        $status['uploads'] = ['status' => 'error', 'message' => 'Upload-Verzeichnis nicht verfügbar'];
    }
    
    return $status;
}

// 5. Benachrichtigungen
function getNotifications() {
    $db = getDB();
    $connection = $db->getConnection();
    
    $notifications = [];
    
    // Neue Bewerbungen
    $new_applications = $connection->query("SELECT COUNT(*) FROM applications WHERE status = 'new'")->fetchColumn();
    if ($new_applications > 0) {
        $notifications[] = [
            'type' => 'warning',
            'title' => 'Neue Bewerbungen',
            'message' => "Sie haben {$new_applications} neue Bewerbungen zu prüfen",
            'url' => '#applications'
        ];
    }
    
    // Jobs ohne Beschreibung
    $jobs_without_desc = $connection->query("SELECT COUNT(*) FROM jobs WHERE (description IS NULL OR description = '') AND status = 'active'")->fetchColumn();
    if ($jobs_without_desc > 0) {
        $notifications[] = [
            'type' => 'info',
            'title' => 'Unvollständige Jobs',
            'message' => "{$jobs_without_desc} aktive Jobs haben keine Beschreibung",
            'url' => '#jobs'
        ];
    }
    
    // News ohne Bild
    $news_without_image = $connection->query("SELECT COUNT(*) FROM news WHERE (image_url IS NULL OR image_url = '') AND status = 'published'")->fetchColumn();
    if ($news_without_image > 0) {
        $notifications[] = [
            'type' => 'info',
            'title' => 'News ohne Bild',
            'message' => "{$news_without_image} veröffentlichte News haben kein Bild",
            'url' => '#news'
        ];
    }
    
    return $notifications;
}

// 6. Performance-Metriken
function getPerformanceMetrics() {
    $db = getDB();
    $connection = $db->getConnection();
    
    $metrics = [];
    
    // Top-News nach Aufrufen
    $stmt = $connection->prepare("
        SELECT title, view_count 
        FROM news 
        WHERE status = 'published' 
        ORDER BY view_count DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $metrics['top_news'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Job-Kategorien-Verteilung
    $stmt = $connection->prepare("
        SELECT 
            CASE 
                WHEN title LIKE '%Entwickler%' OR title LIKE '%Developer%' THEN 'IT & Entwicklung'
                WHEN title LIKE '%Marketing%' THEN 'Marketing & Vertrieb'
                WHEN title LIKE '%Berater%' OR title LIKE '%Consultant%' THEN 'Beratung'
                WHEN title LIKE '%Manager%' THEN 'Management'
                WHEN title LIKE '%Pflege%' OR title LIKE '%Care%' THEN 'Gesundheitswesen'
                ELSE 'Sonstige'
            END as category,
            COUNT(*) as count
        FROM jobs 
        WHERE status = 'active'
        GROUP BY category
        ORDER BY count DESC
    ");
    $stmt->execute();
    $metrics['job_categories'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Bewerbungs-Status-Verteilung
    $stmt = $connection->prepare("
        SELECT status, COUNT(*) as count
        FROM applications
        GROUP BY status
        ORDER BY count DESC
    ");
    $stmt->execute();
    $metrics['application_status'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return $metrics;
}
?> 