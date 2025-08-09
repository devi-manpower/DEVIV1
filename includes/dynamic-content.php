<?php
require_once __DIR__ . '/database.php';

// Aktuelle Sprache ermitteln
function getCurrentLanguage() {
    if (isset($_SESSION['language'])) {
        return $_SESSION['language'];
    }
    if (isset($_COOKIE['language'])) {
        return $_COOKIE['language'];
    }
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['de', 'vn'])) {
        $_SESSION['language'] = $_GET['lang'];
        setcookie('language', $_GET['lang'], time() + (86400 * 30), '/');
        return $_GET['lang'];
    }
    return 'de';
}

// Übersetzungsfunktion
function t($key) {
    $translations = [
        'de' => [
            'home' => 'Startseite',
            'about' => 'Über uns',
            'services' => 'Dienstleistungen',
            'jobs' => 'Jobs',
            'news' => 'News',
            'contact' => 'Kontakt',
            'search' => 'Suchen',
            'apply' => 'Bewerben',
            'read_more' => 'Weiterlesen',
            'view_all' => 'Alle anzeigen',
            'submit' => 'Absenden',
            'name' => 'Name',
            'email' => 'E-Mail',
            'phone' => 'Telefon',
            'message' => 'Nachricht',
            'subject' => 'Betreff',
            'company' => 'Unternehmen',
            'location' => 'Standort',
            'salary' => 'Gehalt',
            'description' => 'Beschreibung',
            'requirements' => 'Anforderungen',
            'benefits' => 'Vorteile',
            'featured' => 'Hervorgehoben',
            'latest' => 'Neueste',
            'all' => 'Alle',
            'category' => 'Kategorie',
            'date' => 'Datum',
            'views' => 'Aufrufe',
            'share' => 'Teilen',
            'related' => 'Verwandte',
            'newsletter' => 'Newsletter',
            'subscribe' => 'Abonnieren',
            'unsubscribe' => 'Abbestellen',
            'privacy_policy' => 'Datenschutz',
            'terms' => 'AGB',
            'imprint' => 'Impressum',
            'copyright' => '© 2025 DEVI Career Solutions GmbH. Alle Rechte vorbehalten.',
            'loading' => 'Laden...',
            'no_results' => 'Keine Ergebnisse gefunden',
            'error' => 'Fehler',
            'success' => 'Erfolgreich',
            'warning' => 'Warnung',
            'info' => 'Information',
            'available_jobs' => 'Verfügbare Stellen',
            'active_filters' => 'Aktive Filter',
            'clear_filters' => 'Filter löschen',
            'view_all_jobs' => 'Alle Jobs anzeigen',
            'view_details' => 'Details anzeigen',
            'contact_us' => 'Kontaktieren Sie uns',
            'job_alerts' => 'Job-Benachrichtigungen',
            'posted' => 'Veröffentlicht',
            'job_description' => 'Stellenbeschreibung',
            'apply_now' => 'Jetzt bewerben',
            'back_to_jobs' => 'Zurück zu Jobs',
            'share_job' => 'Job teilen',
            'quick_apply' => 'Schnellbewerbung',
            'first_name' => 'Vorname',
            'last_name' => 'Nachname',
            'cover_letter' => 'Anschreiben',
            'submit_application' => 'Bewerbung absenden',
            'job_summary' => 'Job-Zusammenfassung',
            'updated' => 'Aktualisiert',
            'similar_jobs' => 'Ähnliche Jobs',
            'need_help' => 'Brauchen Sie Hilfe',
            'call_us' => 'Rufen Sie uns an',
            'email_us' => 'E-Mail an uns',
            'office_hours' => 'Bürozeiten',
            'nav-home' => 'Startseite',
            'nav-about' => 'Über uns',
            'nav-services' => 'Dienstleistungen',
            'nav-service-1' => 'Personalvermittlung',
            'nav-service-2' => 'IT-Services',
            'nav-service-3' => 'Geschäfte',
            'nav-service-4' => 'Sprachkurse',
            'nav-service-5' => 'Coaching',
            'nav-service-6' => 'Relocation',
            'nav-jobs' => 'Jobs',
            'nav-news' => 'News',
            'nav-contact' => 'Kontakt',
            'language-toggle' => 'DE/VN',
            'contact-title' => 'Kontakt',
            'contact-badge' => 'Kontakt',
            'contact-subtitle' => 'Lassen Sie uns gemeinsam Ihre Karriere voranbringen',
            'contact-description' => 'Wir sind hier, um Ihnen bei Ihren Karrierezielen zu helfen. Kontaktieren Sie uns für eine persönliche Beratung.',
            'contact-cta-primary' => 'Nachricht senden',
            'contact-cta-secondary' => 'Unsere Services',
            'contact-hero-alt' => 'Kontakt DEVI Career Solutions',
            'contact-form-badge' => 'Kontaktformular',
            'contact-form-title' => 'Senden Sie uns eine Nachricht',
            'contact-form-desc' => 'Füllen Sie das Formular aus und wir melden uns innerhalb von 24 Stunden bei Ihnen.',
            'contact-feature-1' => 'Persönliche Beratung',
            'contact-feature-2' => 'Schnelle Antwort',
            'contact-feature-3' => 'Professioneller Service',
            'contact-feature-4' => 'Vertrauliche Behandlung'
        ],
        'vn' => [
            'home' => 'Trang chủ',
            'about' => 'Về chúng tôi',
            'services' => 'Dịch vụ',
            'jobs' => 'Việc làm',
            'news' => 'Tin tức',
            'contact' => 'Liên hệ',
            'search' => 'Tìm kiếm',
            'apply' => 'Ứng tuyển',
            'read_more' => 'Đọc thêm',
            'view_all' => 'Xem tất cả',
            'submit' => 'Gửi',
            'name' => 'Tên',
            'email' => 'E-Mail',
            'phone' => 'Điện thoại',
            'message' => 'Tin nhắn',
            'subject' => 'Tiêu đề',
            'company' => 'Công ty',
            'location' => 'Địa điểm',
            'salary' => 'Lương',
            'description' => 'Mô tả',
            'requirements' => 'Yêu cầu',
            'benefits' => 'Lợi ích',
            'featured' => 'Nổi bật',
            'latest' => 'Mới nhất',
            'all' => 'Tất cả',
            'category' => 'Danh mục',
            'date' => 'Ngày',
            'views' => 'Lượt xem',
            'share' => 'Chia sẻ',
            'related' => 'Liên quan',
            'newsletter' => 'Bản tin',
            'subscribe' => 'Đăng ký',
            'unsubscribe' => 'Hủy đăng ký',
            'privacy_policy' => 'Chính sách bảo mật',
            'terms' => 'Điều khoản',
            'imprint' => 'Thông tin pháp lý',
            'copyright' => '© 2025 DEVI Career Solutions GmbH. Bảo lưu mọi quyền.',
            'loading' => 'Đang tải...',
            'no_results' => 'Không tìm thấy kết quả',
            'error' => 'Lỗi',
            'success' => 'Thành công',
            'warning' => 'Cảnh báo',
            'info' => 'Thông tin',
            'available_jobs' => 'Việc làm có sẵn',
            'active_filters' => 'Bộ lọc đang hoạt động',
            'clear_filters' => 'Xóa bộ lọc',
            'view_all_jobs' => 'Xem tất cả việc làm',
            'view_details' => 'Xem chi tiết',
            'contact_us' => 'Liên hệ với chúng tôi',
            'job_alerts' => 'Thông báo việc làm',
            'posted' => 'Đã đăng',
            'job_description' => 'Mô tả công việc',
            'apply_now' => 'Ứng tuyển ngay',
            'back_to_jobs' => 'Quay lại việc làm',
            'share_job' => 'Chia sẻ việc làm',
            'quick_apply' => 'Ứng tuyển nhanh',
            'first_name' => 'Tên',
            'last_name' => 'Họ',
            'cover_letter' => 'Thư xin việc',
            'submit_application' => 'Gửi đơn ứng tuyển',
            'job_summary' => 'Tóm tắt công việc',
            'updated' => 'Cập nhật',
            'similar_jobs' => 'Việc làm tương tự',
            'need_help' => 'Cần giúp đỡ',
            'call_us' => 'Gọi cho chúng tôi',
            'email_us' => 'Gửi email cho chúng tôi',
            'office_hours' => 'Giờ làm việc',
            'nav-home' => 'Trang chủ',
            'nav-about' => 'Về chúng tôi',
            'nav-services' => 'Dịch vụ',
            'nav-service-1' => 'Tuyển dụng',
            'nav-service-2' => 'Dịch vụ IT',
            'nav-service-3' => 'Kinh doanh',
            'nav-service-4' => 'Khóa học ngôn ngữ',
            'nav-service-5' => 'Huấn luyện',
            'nav-service-6' => 'Di chuyển',
            'nav-jobs' => 'Việc làm',
            'nav-news' => 'Tin tức',
            'nav-contact' => 'Liên hệ',
            'language-toggle' => 'DE/VN'
        ]
    ];
    
    $currentLang = getCurrentLanguage();
    return $translations[$currentLang][$key] ?? $key;
}

// Alle aktiven Jobs laden
function getAllActiveJobs() {
    try {
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, title, title_vn, company, company_vn, location, location_vn, 
                   salary, salary_vn, description, description_vn, is_featured, created_at
            FROM jobs 
            WHERE status = 'active'
            ORDER BY is_featured DESC, created_at DESC
        ");
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error loading all jobs: " . $e->getMessage());
        return [];
    }
}

// Job-Kategorien laden
function getJobCategories() {
    try {
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT DISTINCT 
                CASE 
                    WHEN title LIKE '%Entwickler%' OR title LIKE '%Developer%' THEN 'IT & Entwicklung'
                    WHEN title LIKE '%Marketing%' THEN 'Marketing & Vertrieb'
                    WHEN title LIKE '%Berater%' OR title LIKE '%Consultant%' THEN 'Beratung'
                    WHEN title LIKE '%Manager%' THEN 'Management'
                    WHEN title LIKE '%Pflege%' OR title LIKE '%Care%' THEN 'Gesundheitswesen'
                    ELSE 'Sonstige'
                END as category
            FROM jobs 
            WHERE status = 'active'
            ORDER BY category
        ");
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (Exception $e) {
        error_log("Error loading job categories: " . $e->getMessage());
        return [];
    }
}

// Job-Suche
function searchJobs($query, $category = null, $location = null) {
    try {
        $db = getDB();
        $connection = $db->getConnection();
        
        $sql = "
            SELECT id, title, title_vn, company, company_vn, location, location_vn, 
                   salary, salary_vn, description, description_vn, is_featured, created_at
            FROM jobs 
            WHERE status = 'active'
        ";
        
        $params = [];
        
        if (!empty($query)) {
            $sql .= " AND (title LIKE ? OR title_vn LIKE ? OR company LIKE ? OR company_vn LIKE ? OR description LIKE ? OR description_vn LIKE ?)";
            $searchTerm = "%{$query}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        if (!empty($category)) {
            $sql .= " AND (title LIKE ? OR title_vn LIKE ?)";
            $categoryTerm = "%{$category}%";
            $params = array_merge($params, [$categoryTerm, $categoryTerm]);
        }
        
        if (!empty($location)) {
            $sql .= " AND (location LIKE ? OR location_vn LIKE ?)";
            $locationTerm = "%{$location}%";
            $params = array_merge($params, [$locationTerm, $locationTerm]);
        }
        
        $sql .= " ORDER BY is_featured DESC, created_at DESC";
        
        $stmt = $connection->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error searching jobs: " . $e->getMessage());
        return [];
    }
}

// Frontend-Einstellungen laden
function getFrontendSettings() {
    try {
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT setting_key, setting_value 
            FROM settings 
            WHERE is_public = 1 OR category IN ('general', 'contact', 'social')
        ");
        $stmt->execute();
        
        $settings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        
        return $settings;
    } catch (Exception $e) {
        error_log("Error loading frontend settings: " . $e->getMessage());
        return [];
    }
}

// Featured Jobs laden
function getFeaturedJobs($limit = 6) {
    try {
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, title, title_vn, company, company_vn, location, location_vn, 
                   salary, salary_vn, description, description_vn
            FROM jobs 
            WHERE is_featured = 1 AND status = 'active'
            ORDER BY created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error loading featured jobs: " . $e->getMessage());
        return [];
    }
}

// Latest News laden
function getLatestNews($limit = 3) {
    try {
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, title, title_vn, excerpt, excerpt_vn, category, image_url, created_at
            FROM news 
            WHERE status = 'published'
            ORDER BY created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error loading latest news: " . $e->getMessage());
        return [];
    }
}

// Alle veröffentlichten News laden
function getAllPublishedNews() {
    try {
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT id, title, title_vn, excerpt, excerpt_vn, content, content_vn, 
                   category, image_url, featured, created_at, view_count
            FROM news 
            WHERE status = 'published'
            ORDER BY featured DESC, created_at DESC
        ");
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error loading all news: " . $e->getMessage());
        return [];
    }
}

// News-Kategorien laden
function getNewsCategories() {
    try {
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT DISTINCT category 
            FROM news 
            WHERE status = 'published' AND category IS NOT NULL
            ORDER BY category
        ");
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (Exception $e) {
        error_log("Error loading news categories: " . $e->getMessage());
        return [];
    }
}

// News-Suche
function searchNews($query, $category = null) {
    try {
        $db = getDB();
        $connection = $db->getConnection();
        
        $sql = "
            SELECT id, title, title_vn, excerpt, excerpt_vn, content, content_vn, 
                   category, image_url, featured, created_at, view_count
            FROM news 
            WHERE status = 'published'
        ";
        
        $params = [];
        
        if (!empty($query)) {
            $sql .= " AND (title LIKE ? OR title_vn LIKE ? OR excerpt LIKE ? OR excerpt_vn LIKE ? OR content LIKE ? OR content_vn LIKE ?)";
            $searchTerm = "%{$query}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        if (!empty($category)) {
            $sql .= " AND category = ?";
            $params[] = $category;
        }
        
        $sql .= " ORDER BY featured DESC, created_at DESC";
        
        $stmt = $connection->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error searching news: " . $e->getMessage());
        return [];
    }
}

// Sprache umschalten URL
function getLanguageToggleUrl() {
    $currentLang = getCurrentLanguage();
    $newLang = $currentLang === 'de' ? 'vn' : 'de';
    
    $url = $_SERVER['REQUEST_URI'];
    $url = preg_replace('/[?&]lang=[^&]*/', '', $url);
    $separator = strpos($url, '?') !== false ? '&' : '?';
    
    return $url . $separator . 'lang=' . $newLang;
}
?> 