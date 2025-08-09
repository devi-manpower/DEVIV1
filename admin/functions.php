<?php
// DEVI CMS Admin Functions

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['cms_logged_in']) && $_SESSION['cms_logged_in'] === true;
}

/**
 * Require login - redirect to login page if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Get current user
 */
function getCurrentUser() {
    return $_SESSION['cms_user'] ?? 'Administrator';
}

/**
 * Logout user
 */
function logout() {
    session_destroy();
    header('Location: login.php');
    exit();
}

/**
 * Show notification message
 */
function showNotification($message, $type = 'info') {
    $_SESSION['notification'] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Get and clear notification
 */
function getNotification() {
    if (isset($_SESSION['notification'])) {
        $notification = $_SESSION['notification'];
        unset($_SESSION['notification']);
        return $notification;
    }
    return null;
}

/**
 * Sanitize input
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get dashboard statistics
 */
function getDashboardStats() {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stats = [];
        
        // Pages count
        $stmt = $connection->prepare("SELECT COUNT(*) as count FROM pages");
        $stmt->execute();
        $stats['pages'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // News count
        $stmt = $connection->prepare("SELECT COUNT(*) as count FROM news");
        $stmt->execute();
        $stats['news'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Jobs count
        $stmt = $connection->prepare("SELECT COUNT(*) as count FROM jobs");
        $stmt->execute();
        $stats['jobs'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Applications count
        $stmt = $connection->prepare("SELECT COUNT(*) as count FROM applications");
        $stmt->execute();
        $stats['applications'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Media count
        $stmt = $connection->prepare("SELECT COUNT(*) as count FROM media");
        $stmt->execute();
        $stats['media'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Users count
        $stmt = $connection->prepare("SELECT COUNT(*) as count FROM users");
        $stmt->execute();
        $stats['users'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        return $stats;
        
    } catch (Exception $e) {
        error_log("Error getting dashboard stats: " . $e->getMessage());
        // Fallback to default values if database fails
        return [
            'pages' => 0,
            'news' => 0,
            'jobs' => 0,
            'applications' => 0,
            'media' => 0,
            'users' => 0
        ];
    }
}

/**
 * Get recent activities
 */
function getRecentActivities() {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT action, table_name, record_id, description, created_at
            FROM activity_log 
            ORDER BY created_at DESC 
            LIMIT 10
        ");
        $stmt->execute();
        $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $formattedActivities = [];
        foreach ($activities as $activity) {
            $formattedActivities[] = [
                'type' => $activity['action'],
                'message' => $activity['description'] ?: 'Aktivität durchgeführt',
                'time' => formatRelativeTime($activity['created_at']),
                'icon' => getActivityIcon($activity['action']),
                'table' => $activity['table_name'],
                'record_id' => $activity['record_id']
            ];
        }
        
        return $formattedActivities;
        
    } catch (Exception $e) {
        error_log("Error getting recent activities: " . $e->getMessage());
        // Fallback to default activities if database fails
        return [
            [
                'type' => 'system',
                'message' => 'System gestartet',
                'time' => 'gerade eben',
                'icon' => 'fas fa-cog'
            ]
        ];
    }
}

/**
 * Format relative time
 */
function formatRelativeTime($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return 'gerade eben';
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return "vor {$minutes} " . ($minutes == 1 ? 'Minute' : 'Minuten');
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return "vor {$hours} " . ($hours == 1 ? 'Stunde' : 'Stunden');
    } else {
        $days = floor($diff / 86400);
        return "vor {$days} " . ($days == 1 ? 'Tag' : 'Tagen');
    }
}

/**
 * Get activity icon based on action type
 */
function getActivityIcon($action) {
    $icons = [
        'create' => 'fas fa-plus',
        'update' => 'fas fa-edit',
        'delete' => 'fas fa-trash',
        'upload' => 'fas fa-upload',
        'login' => 'fas fa-sign-in-alt',
        'logout' => 'fas fa-sign-out-alt',
        'settings_updated' => 'fas fa-cog',
        'user_created' => 'fas fa-user-plus',
        'user_deleted' => 'fas fa-user-minus',
        'news_created' => 'fas fa-newspaper',
        'news_updated' => 'fas fa-edit',
        'news_deleted' => 'fas fa-trash',
        'job_created' => 'fas fa-briefcase',
        'job_updated' => 'fas fa-edit',
        'job_deleted' => 'fas fa-trash',
        'media_uploaded' => 'fas fa-image',
        'media_deleted' => 'fas fa-trash'
    ];
    
    return $icons[$action] ?? 'fas fa-info-circle';
}

/**
 * Get pages list
 */
function getPages() {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, title, title_vn, content, content_vn, slug, meta_title, 
                   meta_description, status, created_at, updated_at
            FROM pages 
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (Exception $e) {
        error_log("Error loading pages: " . $e->getMessage());
        // Fallback to default pages if database fails
        return [
            [
                'id' => 1,
                'title' => 'Startseite',
                'slug' => 'index',
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
    }
}

/**
 * Get news list
 */
function getNews() {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, title, title_vn, content, content_vn, excerpt, excerpt_vn, 
                   category, image_url, featured, status, created_at, updated_at, 
                   published_at, view_count
            FROM news 
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        // Bei Datenbankfehler leeres Array zurückgeben
        return [];
    }
}

/**
 * Get jobs list
 */
function getJobs() {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, title, title_vn, company, company_vn, location, location_vn, 
                   salary, salary_vn, description, description_vn, requirements, requirements_vn, 
                   benefits, benefits_vn, contact_email, contact_phone, status, is_featured, 
                   created_at, updated_at
            FROM jobs 
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        // Bei Datenbankfehler leeres Array zurückgeben
        return [];
    }
}

/**
 * Get applications list
 */
function getApplications() {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT a.id, a.first_name, a.last_name, a.email, a.phone, a.message, 
                   a.resume_filename, a.status, a.created_at,
                   j.title as job_title, j.company as job_company
            FROM applications a
            LEFT JOIN jobs j ON a.job_id = j.id
            ORDER BY a.created_at DESC
        ");
        $stmt->execute();
        
        $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Format the data to match the expected structure
        foreach ($applications as &$app) {
            $app['name'] = $app['first_name'] . ' ' . $app['last_name'];
            $app['position'] = $app['job_title'] ?: 'Allgemeine Bewerbung';
            $app['date'] = date('Y-m-d', strtotime($app['created_at']));
        }
        
        return $applications;
        
    } catch (Exception $e) {
        error_log("Error loading applications: " . $e->getMessage());
        // Fallback to empty array if database fails
        return [];
    }
}

/**
 * Get media list
 */
function getMedia() {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, filename, original_filename, file_path, file_size, mime_type, description, created_at
            FROM media
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        
        $media = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Format the data to match the expected structure
        foreach ($media as &$item) {
            $item['size'] = formatFileSize($item['file_size']);
            $item['url'] = '../uploads/' . $item['filename'];
        }
        
        return $media;
    } catch (Exception $e) {
        // Bei Datenbankfehler leeres Array zurückgeben
        return [];
    }
}

/**
 * Format file size in human readable format
 */
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}

/**
 * Get settings
 */
function getSettings() {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("SELECT setting_key, setting_value, setting_type FROM settings");
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $settings = [];
        foreach ($results as $row) {
            $value = $row['setting_value'];
            
            // Convert based on type
            switch ($row['setting_type']) {
                case 'boolean':
                    $value = $value === '1' || $value === 'true';
                    break;
                case 'number':
                    $value = is_numeric($value) ? (int)$value : $value;
                    break;
                case 'json':
                    $value = json_decode($value, true);
                    break;
            }
            
            $settings[$row['setting_key']] = $value;
        }
        
        return $settings;
        
    } catch (Exception $e) {
        error_log("Error loading settings: " . $e->getMessage());
        // Return default settings if database fails
        return [
            'site_title' => 'DEVI Career Solutions',
            'site_description' => 'Vermittlung vietnamesischer Facharbeiter nach Deutschland',
            'contact_email' => 'info@devi-career.de',
            'contact_phone' => '+49 89 12345678',
            'items_per_page' => '10',
            'auto_save' => true,
            'backup_enabled' => false
        ];
    }
}

/**
 * Save page
 */
function savePage($data) {
    if (!verifyCSRFToken($data['csrf_token'] ?? '')) {
        showNotification('Sicherheitsfehler: Ungültiger Token', 'error');
        return;
    }
    
    $title = sanitizeInput($data['page_title'] ?? '');
    $content = sanitizeInput($data['page_content'] ?? '');
    $status = sanitizeInput($data['page_status'] ?? 'active');
    
    if (empty($title) || empty($content)) {
        showNotification('Bitte füllen Sie alle Pflichtfelder aus', 'error');
        return;
    }
    
    // Hier würde normalerweise die Datenbankoperation stattfinden
    // Für dieses Beispiel simulieren wir das Speichern
    
    showNotification('Seite erfolgreich gespeichert', 'success');
}

/**
 * Save news
 */
function saveNews($data) {
    if (!verifyCSRFToken($data['csrf_token'] ?? '')) {
        showNotification('Sicherheitsfehler: Ungültiger Token', 'error');
        return;
    }
    
    // Deutsche Felder
    $title = sanitizeInput($data['news_title'] ?? '');
    $content = sanitizeInput($data['news_content'] ?? '');
    $excerpt = sanitizeInput($data['news_excerpt'] ?? '');
    $category = sanitizeInput($data['news_category'] ?? 'Allgemein');
    
    // Vietnamesische Felder
    $title_vn = sanitizeInput($data['news_title_vn'] ?? '');
    $content_vn = sanitizeInput($data['news_content_vn'] ?? '');
    $excerpt_vn = sanitizeInput($data['news_excerpt_vn'] ?? '');
    
    // Gemeinsame Felder
    $status = sanitizeInput($data['news_status'] ?? 'published');
    $featured = isset($data['news_featured']) ? 1 : 0;
    $image_url = sanitizeInput($data['news_image_url'] ?? '');
    $news_id = sanitizeInput($data['news_id'] ?? '');
    
    // Validierung der Pflichtfelder (beide Sprachen)
    if (empty($title) || empty($title_vn) || empty($content) || empty($content_vn)) {
        showNotification('Bitte füllen Sie alle Pflichtfelder in beiden Sprachen aus', 'error');
        return;
    }
    
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        if (empty($news_id)) {
            // Neuer News-Artikel
            $stmt = $connection->prepare("
                INSERT INTO news (title, title_vn, content, content_vn, excerpt, excerpt_vn, 
                                 category, image_url, featured, status, published_at, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), NOW())
            ");
            $stmt->execute([$title, $title_vn, $content, $content_vn, $excerpt, $excerpt_vn, 
                          $category, $image_url, $featured, $status]);
            showNotification('News-Artikel erfolgreich erstellt', 'success');
        } else {
            // News-Artikel aktualisieren
            $stmt = $connection->prepare("
                UPDATE news SET title = ?, title_vn = ?, content = ?, content_vn = ?, 
                               excerpt = ?, excerpt_vn = ?, category = ?, image_url = ?, 
                               featured = ?, status = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$title, $title_vn, $content, $content_vn, $excerpt, $excerpt_vn, 
                          $category, $image_url, $featured, $status, $news_id]);
            showNotification('News-Artikel erfolgreich aktualisiert', 'success');
        }
    } catch (Exception $e) {
        showNotification('Fehler beim Speichern: ' . $e->getMessage(), 'error');
    }
}

/**
 * Save job
 */
/**
 * Delete news article
 */
function deleteNews($data) {
    if (!verifyCSRFToken($data['csrf_token'] ?? '')) {
        showNotification('Sicherheitsfehler: Ungültiger Token', 'error');
        return;
    }
    
    $news_id = sanitizeInput($data['news_id'] ?? '');
    
    if (empty($news_id)) {
        showNotification('Ungültige News-ID', 'error');
        return;
    }
    
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("DELETE FROM news WHERE id = ?");
        $stmt->execute([$news_id]);
        
        if ($stmt->rowCount() > 0) {
            showNotification('News-Artikel erfolgreich gelöscht', 'success');
        } else {
            showNotification('News-Artikel nicht gefunden', 'error');
        }
    } catch (Exception $e) {
        showNotification('Fehler beim Löschen: ' . $e->getMessage(), 'error');
    }
}

/**
 * Get single news article by ID
 */
function getNewsById($id) {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, title, title_vn, content, content_vn, excerpt, excerpt_vn, 
                   category, image_url, featured, status, created_at, updated_at, 
                   published_at, view_count
            FROM news 
            WHERE id = ?
        ");
        $stmt->execute([$id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return null;
    }
}

function saveJob($data) {
    if (!verifyCSRFToken($data['csrf_token'] ?? '')) {
        showNotification('Sicherheitsfehler: Ungültiger Token', 'error');
        return;
    }
    
    // Deutsche Felder
    $title = sanitizeInput($data['job_title'] ?? '');
    $company = sanitizeInput($data['job_company'] ?? '');
    $location = sanitizeInput($data['job_location'] ?? '');
    $salary = sanitizeInput($data['job_salary'] ?? '');
    $description = sanitizeInput($data['job_description'] ?? '');
    $requirements = sanitizeInput($data['job_requirements'] ?? '');
    $benefits = sanitizeInput($data['job_benefits'] ?? '');
    
    // Vietnamesische Felder
    $title_vn = sanitizeInput($data['job_title_vn'] ?? '');
    $company_vn = sanitizeInput($data['job_company_vn'] ?? '');
    $location_vn = sanitizeInput($data['job_location_vn'] ?? '');
    $salary_vn = sanitizeInput($data['job_salary_vn'] ?? '');
    $description_vn = sanitizeInput($data['job_description_vn'] ?? '');
    $requirements_vn = sanitizeInput($data['job_requirements_vn'] ?? '');
    $benefits_vn = sanitizeInput($data['job_benefits_vn'] ?? '');
    
    // Gemeinsame Felder
    $contact_email = sanitizeInput($data['job_contact_email'] ?? '');
    $contact_phone = sanitizeInput($data['job_contact_phone'] ?? '');
    $status = sanitizeInput($data['job_status'] ?? 'active');
    $is_featured = isset($data['job_featured']) ? 1 : 0;
    $job_id = sanitizeInput($data['job_id'] ?? '');
    
    // Validierung der Pflichtfelder (beide Sprachen)
    if (empty($title) || empty($title_vn) || empty($company) || empty($company_vn) || 
        empty($location) || empty($location_vn) || empty($description) || empty($description_vn)) {
        showNotification('Bitte füllen Sie alle Pflichtfelder in beiden Sprachen aus', 'error');
        return;
    }
    
    // E-Mail-Validierung (falls angegeben)
    if (!empty($contact_email) && !validateEmail($contact_email)) {
        showNotification('Bitte geben Sie eine gültige E-Mail-Adresse ein', 'error');
        return;
    }
    
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        if (empty($job_id)) {
            // Neuer Job
            $stmt = $connection->prepare("
                INSERT INTO jobs (title, title_vn, company, company_vn, location, location_vn, 
                                 salary, salary_vn, description, description_vn, requirements, 
                                 requirements_vn, benefits, benefits_vn, contact_email, contact_phone, 
                                 status, is_featured, created_by, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ");
            $stmt->execute([$title, $title_vn, $company, $company_vn, $location, $location_vn, 
                          $salary, $salary_vn, $description, $description_vn, $requirements, 
                          $requirements_vn, $benefits, $benefits_vn, $contact_email, $contact_phone, 
                          $status, $is_featured, $_SESSION['cms_user_id'] ?? 1]);
            showNotification('Job erfolgreich erstellt (zweisprachig)', 'success');
        } else {
            // Job aktualisieren
            $stmt = $connection->prepare("
                UPDATE jobs SET title = ?, title_vn = ?, company = ?, company_vn = ?, 
                               location = ?, location_vn = ?, salary = ?, salary_vn = ?, 
                               description = ?, description_vn = ?, requirements = ?, requirements_vn = ?, 
                               benefits = ?, benefits_vn = ?, contact_email = ?, contact_phone = ?, 
                               status = ?, is_featured = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$title, $title_vn, $company, $company_vn, $location, $location_vn, 
                          $salary, $salary_vn, $description, $description_vn, $requirements, 
                          $requirements_vn, $benefits, $benefits_vn, $contact_email, $contact_phone, 
                          $status, $is_featured, $job_id]);
            showNotification('Job erfolgreich aktualisiert (zweisprachig)', 'success');
        }
    } catch (Exception $e) {
        showNotification('Fehler beim Speichern: ' . $e->getMessage(), 'error');
    }
}

/**
 * Get single job by ID
 */
function getJobById($id) {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, title, title_vn, company, company_vn, location, location_vn, 
                   salary, salary_vn, description, description_vn, requirements, requirements_vn, 
                   benefits, benefits_vn, contact_email, contact_phone, status, is_featured, 
                   created_at, updated_at
            FROM jobs 
            WHERE id = ?
        ");
        $stmt->execute([$id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Delete job
 */
function deleteJob($data) {
    if (!verifyCSRFToken($data['csrf_token'] ?? '')) {
        showNotification('Sicherheitsfehler: Ungültiger Token', 'error');
        return;
    }
    
    $job_id = sanitizeInput($data['job_id'] ?? '');
    
    if (empty($job_id)) {
        showNotification('Ungültige Job-ID', 'error');
        return;
    }
    
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("DELETE FROM jobs WHERE id = ?");
        $stmt->execute([$job_id]);
        
        if ($stmt->rowCount() > 0) {
            showNotification('Job erfolgreich gelöscht', 'success');
        } else {
            showNotification('Job nicht gefunden', 'error');
        }
    } catch (Exception $e) {
        showNotification('Fehler beim Löschen: ' . $e->getMessage(), 'error');
    }
}

/**
 * Update application status
 */
function updateApplication($data) {
    if (!verifyCSRFToken($data['csrf_token'] ?? '')) {
        showNotification('Sicherheitsfehler: Ungültiger Token', 'error');
        return;
    }
    
    $application_id = sanitizeInput($data['application_id'] ?? '');
    $status = sanitizeInput($data['status'] ?? '');
    
    if (empty($application_id) || empty($status)) {
        showNotification('Ungültige Bewerbungsdaten', 'error');
        return;
    }
    
    // Hier würde normalerweise die Datenbankoperation stattfinden
    
    showNotification('Bewerbungsstatus erfolgreich aktualisiert', 'success');
}

/**
 * Upload media
 */
function uploadMedia($files) {
    if (!isset($files['media_files']) || empty($files['media_files']['name'][0])) {
        showNotification('Bitte wählen Sie mindestens eine Datei aus', 'error');
        return;
    }
    
    $upload_dir = '../uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $uploaded_files = [];
    $errors = [];
    
    foreach ($files['media_files']['tmp_name'] as $key => $tmp_name) {
        $filename = $files['media_files']['name'][$key];
        $file_size = $files['media_files']['size'][$key];
        $file_type = $files['media_files']['type'][$key];
        
        // Validierung
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "Dateityp nicht erlaubt: $filename";
            continue;
        }
        
        if ($file_size > $max_size) {
            $errors[] = "Datei zu groß: $filename";
            continue;
        }
        
        // Sichere Dateinamen generieren
        $safe_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
        $filepath = $upload_dir . $safe_filename;
        
        if (move_uploaded_file($tmp_name, $filepath)) {
            $uploaded_files[] = $safe_filename;
        } else {
            $errors[] = "Fehler beim Hochladen: $filename";
        }
    }
    
    if (!empty($uploaded_files)) {
        showNotification(count($uploaded_files) . ' Datei(en) erfolgreich hochgeladen', 'success');
    }
    
    if (!empty($errors)) {
        showNotification('Fehler beim Hochladen einiger Dateien: ' . implode(', ', $errors), 'error');
    }
}

/**
 * Save settings
 */
function saveSettings($data) {
    if (!verifyCSRFToken($data['csrf_token'] ?? '')) {
        showNotification('Sicherheitsfehler: Ungültiger Token', 'error');
        return;
    }
    
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        // Define all possible settings
        $settings = [
            'site_title' => sanitizeInput($data['site_title'] ?? ''),
            'site_description' => sanitizeInput($data['site_description'] ?? ''),
            'contact_email' => sanitizeInput($data['contact_email'] ?? ''),
            'contact_phone' => sanitizeInput($data['contact_phone'] ?? ''),
            'contact_address' => sanitizeInput($data['contact_address'] ?? ''),
            'items_per_page' => sanitizeInput($data['items_per_page'] ?? '10'),
            'auto_save' => isset($data['auto_save']) ? '1' : '0',
            'backup_enabled' => isset($data['backup_enabled']) ? '1' : '0',
            'maintenance_mode' => isset($data['maintenance_mode']) ? '1' : '0',
            'default_language' => sanitizeInput($data['default_language'] ?? 'de'),
            'timezone' => sanitizeInput($data['timezone'] ?? 'Europe/Berlin'),
            'date_format' => sanitizeInput($data['date_format'] ?? 'd.m.Y'),
            'time_format' => sanitizeInput($data['time_format'] ?? 'H:i'),
            'social_facebook' => sanitizeInput($data['social_facebook'] ?? ''),
            'social_twitter' => sanitizeInput($data['social_twitter'] ?? ''),
            'social_linkedin' => sanitizeInput($data['social_linkedin'] ?? ''),
            'social_instagram' => sanitizeInput($data['social_instagram'] ?? ''),
            'google_analytics' => sanitizeInput($data['google_analytics'] ?? ''),
            'recaptcha_site_key' => sanitizeInput($data['recaptcha_site_key'] ?? ''),
            'recaptcha_secret_key' => sanitizeInput($data['recaptcha_secret_key'] ?? '')
        ];
        
        // E-Mail-Validierung
        if (!empty($settings['contact_email']) && !validateEmail($settings['contact_email'])) {
            showNotification('Ungültige E-Mail-Adresse', 'error');
            return;
        }
        
        // Update each setting in the database
        $stmt = $connection->prepare("
            INSERT INTO settings (setting_key, setting_value, updated_at) 
            VALUES (?, ?, NOW()) 
            ON DUPLICATE KEY UPDATE 
            setting_value = VALUES(setting_value), 
            updated_at = NOW()
        ");
        
        foreach ($settings as $key => $value) {
            $stmt->execute([$key, $value]);
        }
        
        // Log activity
        logActivity('settings_updated', 'settings', null, 'Einstellungen aktualisiert');
        
        showNotification('Einstellungen erfolgreich gespeichert', 'success');
        
    } catch (Exception $e) {
        error_log("Error saving settings: " . $e->getMessage());
        showNotification('Fehler beim Speichern der Einstellungen', 'error');
    }
}

/**
 * Format date
 */
function formatDate($date) {
    return date('d.m.Y', strtotime($date));
}

/**
 * Get status class for CSS
 */
function getStatusClass($status) {
    $classes = [
        'active' => 'active',
        'published' => 'published',
        'new' => 'new',
        'reviewed' => 'reviewed',
        'accepted' => 'accepted',
        'rejected' => 'rejected'
    ];
    
    return $classes[$status] ?? 'default';
}

/**
 * Get status text
 */
function getStatusText($status) {
    $texts = [
        'active' => 'Aktiv',
        'published' => 'Veröffentlicht',
        'new' => 'Neu',
        'reviewed' => 'Überprüft',
        'accepted' => 'Angenommen',
        'rejected' => 'Abgelehnt'
    ];
    
    return $texts[$status] ?? 'Unbekannt';
}

/**
 * User management functions
 */
function getUsers() {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, username, email, first_name, last_name, role, status, 
                   last_login, created_at, updated_at
            FROM users 
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error loading users: " . $e->getMessage());
        return [];
    }
}

function getUserById($id) {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, username, email, first_name, last_name, role, status, 
                   last_login, created_at, updated_at
            FROM users 
            WHERE id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error loading user: " . $e->getMessage());
        return null;
    }
}

function saveUser($data) {
    if (!verifyCSRFToken($data['csrf_token'] ?? '')) {
        showNotification('Sicherheitsfehler: Ungültiger Token', 'error');
        return;
    }
    
    $username = sanitizeInput($data['username'] ?? '');
    $email = sanitizeInput($data['email'] ?? '');
    $first_name = sanitizeInput($data['first_name'] ?? '');
    $last_name = sanitizeInput($data['last_name'] ?? '');
    $role = sanitizeInput($data['role'] ?? 'editor');
    $status = sanitizeInput($data['status'] ?? 'active');
    $password = $data['password'] ?? '';
    $user_id = sanitizeInput($data['user_id'] ?? '');
    
    // Validierung
    if (empty($username) || empty($email) || empty($first_name) || empty($last_name)) {
        showNotification('Bitte füllen Sie alle Pflichtfelder aus', 'error');
        return;
    }
    
    if (!validateEmail($email)) {
        showNotification('Ungültige E-Mail-Adresse', 'error');
        return;
    }
    
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        if (empty($user_id)) {
            // Neuer Benutzer
            if (empty($password)) {
                showNotification('Passwort ist erforderlich für neue Benutzer', 'error');
                return;
            }
            
            // Prüfen ob Username oder Email bereits existiert
            $stmt = $connection->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                showNotification('Benutzername oder E-Mail-Adresse bereits vergeben', 'error');
                return;
            }
            
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $connection->prepare("
                INSERT INTO users (username, email, password_hash, first_name, last_name, role, status, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ");
            $stmt->execute([$username, $email, $password_hash, $first_name, $last_name, $role, $status]);
            showNotification('Benutzer erfolgreich erstellt', 'success');
        } else {
            // Benutzer aktualisieren
            $updates = [];
            $params = [];
            
            $updates[] = "username = ?";
            $params[] = $username;
            $updates[] = "email = ?";
            $params[] = $email;
            $updates[] = "first_name = ?";
            $params[] = $first_name;
            $updates[] = "last_name = ?";
            $params[] = $last_name;
            $updates[] = "role = ?";
            $params[] = $role;
            $updates[] = "status = ?";
            $params[] = $status;
            
            // Prüfen ob Username oder Email bereits existiert (außer bei diesem Benutzer)
            $stmt = $connection->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
            $stmt->execute([$username, $email, $user_id]);
            if ($stmt->fetch()) {
                showNotification('Benutzername oder E-Mail-Adresse bereits vergeben', 'error');
                return;
            }
            
            // Passwort aktualisieren wenn angegeben
            if (!empty($password)) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $updates[] = "password_hash = ?";
                $params[] = $password_hash;
            }
            
            $updates[] = "updated_at = NOW()";
            $params[] = $user_id;
            
            $sql = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";
            $stmt = $connection->prepare($sql);
            $stmt->execute($params);
            showNotification('Benutzer erfolgreich aktualisiert', 'success');
        }
        
        logActivity('user_updated', 'users', $user_id, 'Benutzer aktualisiert');
        
    } catch (Exception $e) {
        error_log("Error saving user: " . $e->getMessage());
        showNotification('Fehler beim Speichern des Benutzers', 'error');
    }
}

function deleteUser($data) {
    if (!verifyCSRFToken($data['csrf_token'] ?? '')) {
        showNotification('Sicherheitsfehler: Ungültiger Token', 'error');
        return;
    }
    
    $user_id = sanitizeInput($data['user_id'] ?? '');
    
    if (empty($user_id)) {
        showNotification('Ungültige Benutzer-ID', 'error');
        return;
    }
    
    // Verhindern dass der aktuelle Benutzer sich selbst löscht
    $current_user = getCurrentUser();
    if ($current_user['id'] == $user_id) {
        showNotification('Sie können sich nicht selbst löschen', 'error');
        return;
    }
    
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        
        if ($stmt->rowCount() > 0) {
            logActivity('user_deleted', 'users', $user_id, 'Benutzer gelöscht');
            showNotification('Benutzer erfolgreich gelöscht', 'success');
        } else {
            showNotification('Benutzer nicht gefunden', 'error');
        }
        
    } catch (Exception $e) {
        error_log("Error deleting user: " . $e->getMessage());
        showNotification('Fehler beim Löschen des Benutzers', 'error');
    }
}

function logActivity($action, $table_name, $record_id, $description) {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        $current_user = getCurrentUser();
        $user_id = $current_user['id'] ?? null;
        
        $stmt = $connection->prepare("
            INSERT INTO activity_log (user_id, action, table_name, record_id, description, ip_address, user_agent, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $user_id,
            $action,
            $table_name,
            $record_id,
            $description,
            $_SERVER['REMOTE_ADDR'] ?? '',
            $_SERVER['HTTP_USER_AGENT'] ?? ''
        ]);
        
    } catch (Exception $e) {
        error_log("Error logging activity: " . $e->getMessage());
    }
}

/**
 * Delete media file
 */
function deleteMedia($data) {
    if (!verifyCSRFToken($data['csrf_token'] ?? '')) {
        showNotification('Sicherheitsfehler: Ungültiger Token', 'error');
        return;
    }
    
    $media_id = sanitizeInput($data['media_id'] ?? '');
    
    if (empty($media_id)) {
        showNotification('Ungültige Media-ID', 'error');
        return;
    }
    
    try {
        require_once __DIR__ . '/../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        // First get the media info to delete the file
        $stmt = $connection->prepare("SELECT filename, file_path FROM media WHERE id = ?");
        $stmt->execute([$media_id]);
        $media = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$media) {
            showNotification('Media-Datei nicht gefunden', 'error');
            return;
        }
        
        // Delete the physical file if it exists
        $filepath = '../uploads/' . $media['filename'];
        if (file_exists($filepath)) {
            if (!unlink($filepath)) {
                showNotification('Fehler beim Löschen der Datei', 'error');
                return;
            }
        }
        
        // Delete from database
        $stmt = $connection->prepare("DELETE FROM media WHERE id = ?");
        $stmt->execute([$media_id]);
        
        if ($stmt->rowCount() > 0) {
            showNotification('Media-Datei erfolgreich gelöscht', 'success');
        } else {
            showNotification('Media-Datei nicht gefunden', 'error');
        }
    } catch (Exception $e) {
        showNotification('Fehler beim Löschen: ' . $e->getMessage(), 'error');
    }
}
?> 