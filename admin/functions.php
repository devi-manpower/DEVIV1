<?php
require_once __DIR__ . '/../includes/database.php'; // Ensure database connection is available
require_once __DIR__ . '/config.php'; // For ADMIN_EMAIL and other configs

// Start session for CSRF token
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Function to generate CSRF token
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Function to validate CSRF token
function validateCsrfToken($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        error_log("CSRF token validation failed. Session: " . ($_SESSION['csrf_token'] ?? 'N/A') . ", Received: " . $token);
        return false;
    }
    return true;
}

// Function to sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// --- Page Management Functions ---

function getPages() {
    global $pdo; // Assuming $pdo is the global PDO object from database.php
    try {
        $stmt = $pdo->query("SELECT id, page_id, title, title_vn, status, created_at, updated_at FROM pages ORDER BY updated_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching pages: " . $e->getMessage());
        return [];
    }
}

function getPageById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM pages WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching page by ID: " . $e->getMessage());
        return null;
    }
}

function savePage($data) {
    global $pdo;
    
    // Validate CSRF token
    if (!validateCsrfToken($data['csrf_token'])) {
        return ['success' => false, 'message' => 'CSRF token invalid.'];
    }

    // Sanitize input data
    $id = isset($data['id']) ? (int)$data['id'] : null;
    $page_id = isset($data['page_id']) ? sanitizeInput($data['page_id']) : null;
    $title = sanitizeInput($data['title']);
    $title_vn = sanitizeInput($data['title_vn']);
    $content = $data['content']; // Allow HTML for rich text editor, but ensure it's sanitized on display
    $content_vn = $data['content_vn']; // Allow HTML for rich text editor, but ensure it's sanitized on display
    $meta_description = sanitizeInput($data['meta_description']);
    $meta_keywords = sanitizeInput($data['meta_keywords']);
    $status = sanitizeInput($data['status']);
    $created_by = $_SESSION['user_id'] ?? 1; // Assuming user_id is stored in session, default to 1

    // Basic validation
    if (empty($title) || empty($content)) {
        return ['success' => false, 'message' => 'Title and content are required.'];
    }

    try {
        if ($id) {
            // Update existing page
            $stmt = $pdo->prepare("UPDATE pages SET 
                page_id = :page_id, 
                title = :title, 
                title_vn = :title_vn, 
                content = :content, 
                content_vn = :content_vn, 
                meta_description = :meta_description, 
                meta_keywords = :meta_keywords, 
                status = :status, 
                updated_at = NOW() 
                WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        } else {
            // Insert new page
            $stmt = $pdo->prepare("INSERT INTO pages (page_id, title, title_vn, content, content_vn, meta_description, meta_keywords, status, created_by, created_at, updated_at) VALUES (
                :page_id, :title, :title_vn, :content, :content_vn, :meta_description, :meta_keywords, :status, :created_by, NOW(), NOW())");
            $stmt->bindParam(':created_by', $created_by, PDO::PARAM_INT);
        }

        $stmt->bindParam(':page_id', $page_id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':title_vn', $title_vn);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':content_vn', $content_vn);
        $stmt->bindParam(':meta_description', $meta_description);
        $stmt->bindParam(':meta_keywords', $meta_keywords);
        $stmt->bindParam(':status', $status);
        
        $stmt->execute();

        return ['success' => true, 'message' => 'Page saved successfully.'];
    } catch (PDOException $e) {
        error_log("Error saving page: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

function deletePage($id, $csrf_token) {
    global $pdo;

    // Validate CSRF token
    if (!validateCsrfToken($csrf_token)) {
        return ['success' => false, 'message' => 'CSRF token invalid.'];
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM pages WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return ['success' => true, 'message' => 'Page deleted successfully.'];
    } catch (PDOException $e) {
        error_log("Error deleting page: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

// --- News Management Functions ---

function getNews() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT id, title, title_vn, category, status, created_at, updated_at FROM news ORDER BY updated_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching news: " . $e->getMessage());
        return [];
    }
}

function getNewsById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM news WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching news by ID: " . $e->getMessage());
        return null;
    }
}

function saveNews($data) {
    global $pdo;

    // Validate CSRF token
    if (!validateCsrfToken($data['csrf_token'])) {
        return ['success' => false, 'message' => 'CSRF token invalid.'];
    }

    // Sanitize input data
    $id = isset($data['id']) ? (int)$data['id'] : null;
    $title = sanitizeInput($data['title']);
    $title_vn = sanitizeInput($data['title_vn']);
    $excerpt = sanitizeInput($data['excerpt']);
    $excerpt_vn = sanitizeInput($data['excerpt_vn']);
    $content = $data['content']; // Allow HTML for rich text editor
    $content_vn = $data['content_vn']; // Allow HTML for rich text editor
    $category = sanitizeInput($data['category']);
    $image_url = sanitizeInput($data['image_url']);
    $featured = isset($data['featured']) ? 1 : 0;
    $status = sanitizeInput($data['status']);
    $author_id = $_SESSION['user_id'] ?? 1; // Assuming user_id is stored in session, default to 1

    // Basic validation
    if (empty($title) || empty($content)) {
        return ['success' => false, 'message' => 'Title and content are required.'];
    }

    try {
        if ($id) {
            // Update existing news article
            $stmt = $pdo->prepare("UPDATE news SET 
                title = :title, 
                title_vn = :title_vn, 
                excerpt = :excerpt, 
                excerpt_vn = :excerpt_vn, 
                content = :content, 
                content_vn = :content_vn, 
                category = :category, 
                image_url = :image_url, 
                featured = :featured, 
                status = :status, 
                updated_at = NOW() 
                WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        } else {
            // Insert new news article
            $stmt = $pdo->prepare("INSERT INTO news (title, title_vn, excerpt, excerpt_vn, content, content_vn, category, image_url, featured, status, author_id, created_at, updated_at) VALUES (
                :title, :title_vn, :excerpt, :excerpt_vn, :content, :content_vn, :category, :image_url, :featured, :status, :author_id, NOW(), NOW())");
            $stmt->bindParam(':author_id', $author_id, PDO::PARAM_INT);
        }

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':title_vn', $title_vn);
        $stmt->bindParam(':excerpt', $excerpt);
        $stmt->bindParam(':excerpt_vn', $excerpt_vn);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':content_vn', $content_vn);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':image_url', $image_url);
        $stmt->bindParam(':featured', $featured, PDO::PARAM_INT);
        $stmt->bindParam(':status', $status);
        
        $stmt->execute();

        return ['success' => true, 'message' => 'News article saved successfully.'];
    } catch (PDOException $e) {
        error_log("Error saving news: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

function deleteNews($id, $csrf_token) {
    global $pdo;

    // Validate CSRF token
    if (!validateCsrfToken($csrf_token)) {
        return ['success' => false, 'message' => 'CSRF token invalid.'];
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM news WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return ['success' => true, 'message' => 'News article deleted successfully.'];
    } catch (PDOException $e) {
        error_log("Error deleting news: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

// --- Job Management Functions ---

function getJobs() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT id, title, title_vn, company, location, status, is_featured, created_at, updated_at FROM jobs ORDER BY updated_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching jobs: " . $e->getMessage());
        return [];
    }
}

function getJobById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching job by ID: " . $e->getMessage());
        return null;
    }
}

function saveJob($data) {
    global $pdo;

    // Validate CSRF token
    if (!validateCsrfToken($data['csrf_token'])) {
        return ['success' => false, 'message' => 'CSRF token invalid.'];
    }

    // Sanitize input data
    $id = isset($data['id']) ? (int)$data['id'] : null;
    $title = sanitizeInput($data['title']);
    $title_vn = sanitizeInput($data['title_vn']);
    $company = sanitizeInput($data['company']);
    $company_vn = sanitizeInput($data['company_vn']);
    $location = sanitizeInput($data['location']);
    $location_vn = sanitizeInput($data['location_vn']);
    $salary = sanitizeInput($data['salary']);
    $salary_vn = sanitizeInput($data['salary_vn']);
    $description = $data['description']; // Allow HTML for rich text editor
    $description_vn = $data['description_vn']; // Allow HTML for rich text editor
    $requirements = $data['requirements']; // Allow HTML for rich text editor
    $requirements_vn = $data['requirements_vn']; // Allow HTML for rich text editor
    $benefits = $data['benefits']; // Allow HTML for rich text editor
    $benefits_vn = $data['benefits_vn']; // Allow HTML for rich text editor
    $contact_email = sanitizeInput($data['contact_email']);
    $contact_phone = sanitizeInput($data['contact_phone']);
    $status = sanitizeInput($data['status']);
    $is_featured = isset($data['is_featured']) ? 1 : 0;
    $created_by = $_SESSION['user_id'] ?? 1; // Assuming user_id is stored in session, default to 1

    // Basic validation
    if (empty($title) || empty($company) || empty($location) || empty($description)) {
        return ['success' => false, 'message' => 'Title, company, location, and description are required.'];
    }

    try {
        if ($id) {
            // Update existing job
            $stmt = $pdo->prepare("UPDATE jobs SET 
                title = :title, 
                title_vn = :title_vn, 
                company = :company, 
                company_vn = :company_vn, 
                location = :location, 
                location_vn = :location_vn, 
                salary = :salary, 
                salary_vn = :salary_vn, 
                description = :description, 
                description_vn = :description_vn, 
                requirements = :requirements, 
                requirements_vn = :requirements_vn, 
                benefits = :benefits, 
                benefits_vn = :benefits_vn, 
                contact_email = :contact_email, 
                contact_phone = :contact_phone, 
                status = :status, 
                is_featured = :is_featured, 
                updated_at = NOW() 
                WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        } else {
            // Insert new job
            $stmt = $pdo->prepare("INSERT INTO jobs (title, title_vn, company, company_vn, location, location_vn, salary, salary_vn, description, description_vn, requirements, requirements_vn, benefits, benefits_vn, contact_email, contact_phone, status, is_featured, created_by, created_at, updated_at) VALUES (
                :title, :title_vn, :company, :company_vn, :location, :location_vn, :salary, :salary_vn, :description, :description_vn, :requirements, :requirements_vn, :benefits, :benefits_vn, :contact_email, :contact_phone, :status, :is_featured, :created_by, NOW(), NOW())");
            $stmt->bindParam(':created_by', $created_by, PDO::PARAM_INT);
        }

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':title_vn', $title_vn);
        $stmt->bindParam(':company', $company);
        $stmt->bindParam(':company_vn', $company_vn);
        $stmt->bindParam(':location', $location);
        $stmt->bindParam(':location_vn', $location_vn);
        $stmt->bindParam(':salary', $salary);
        $stmt->bindParam(':salary_vn', $salary_vn);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':description_vn', $description_vn);
        $stmt->bindParam(':requirements', $requirements);
        $stmt->bindParam(':requirements_vn', $requirements_vn);
        $stmt->bindParam(':benefits', $benefits);
        $stmt->bindParam(':benefits_vn', $benefits_vn);
        $stmt->bindParam(':contact_email', $contact_email);
        $stmt->bindParam(':contact_phone', $contact_phone);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':is_featured', $is_featured, PDO::PARAM_INT);
        
        $stmt->execute();

        return ['success' => true, 'message' => 'Job saved successfully.'];
    } catch (PDOException $e) {
        error_log("Error saving job: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

function deleteJob($id, $csrf_token) {
    global $pdo;

    // Validate CSRF token
    if (!validateCsrfToken($csrf_token)) {
        return ['success' => false, 'message' => 'CSRF token invalid.'];
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM jobs WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return ['success' => true, 'message' => 'Job deleted successfully.'];
    } catch (PDOException $e) {
        error_log("Error deleting job: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

// --- Application Management Functions ---

function getApplications($filterStatus = null) {
    global $pdo;
    try {
        $sql = "SELECT a.*, j.title AS job_title, j.title_vn AS job_title_vn FROM applications a LEFT JOIN jobs j ON a.job_id = j.id";
        $params = [];
        if ($filterStatus && $filterStatus !== 'all') {
            $sql .= " WHERE a.status = :status";
            $params[':status'] = $filterStatus;
        }
        $sql .= " ORDER BY a.created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching applications: " . $e->getMessage());
        return [];
    }
}

function getApplicationById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT a.*, j.title AS job_title, j.title_vn AS job_title_vn FROM applications a LEFT JOIN jobs j ON a.job_id = j.id WHERE a.id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching application by ID: " . $e->getMessage());
        return null;
    }
}

function updateApplicationStatus($id, $newStatus, $csrf_token) {
    global $pdo;

    // Validate CSRF token
    if (!validateCsrfToken($csrf_token)) {
        return ['success' => false, 'message' => 'CSRF token invalid.'];
    }

    // Validate new status
    $allowedStatuses = ['new', 'reviewed', 'accepted', 'rejected'];
    if (!in_array($newStatus, $allowedStatuses)) {
        return ['success' => false, 'message' => 'Invalid status provided.'];
    }

    try {
        $stmt = $pdo->prepare("UPDATE applications SET status = :status, updated_at = NOW() WHERE id = :id");
        $stmt->bindParam(':status', $newStatus);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return ['success' => true, 'message' => 'Application status updated successfully.'];
    } catch (PDOException $e) {
        error_log("Error updating application status: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

// --- Media Management Functions ---

function getMedia() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT id, filename, original_name, file_type, file_size, upload_path, alt_text, created_at FROM media ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching media: " . $e->getMessage());
        return [];
    }
}

function uploadMedia($files, $csrf_token) {
    global $pdo;

    // Validate CSRF token
    if (!validateCsrfToken($csrf_token)) {
        return ['success' => false, 'message' => 'CSRF token invalid.'];
    }

    $uploadDir = __DIR__ . '/../uploads/media/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $uploadedFiles = [];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    $maxFileSize = 5 * 1024 * 1024; // 5 MB

    foreach ($files['name'] as $key => $name) {
        $originalName = sanitizeInput($name);
        $fileTmpName = $files['tmp_name'][$key];
        $fileSize = $files['size'][$key];
        $fileType = $files['type'][$key];
        $fileError = $files['error'][$key];

        if ($fileError !== UPLOAD_ERR_OK) {
            $uploadedFiles[] = ['success' => false, 'message' => 'Upload error: ' . $fileError . ' for ' . $originalName];
            continue;
        }

        if (!in_array($fileType, $allowedTypes)) {
            $uploadedFiles[] = ['success' => false, 'message' => 'Invalid file type for ' . $originalName];
            continue;
        }

        if ($fileSize > $maxFileSize) {
            $uploadedFiles[] = ['success' => false, 'message' => 'File too large for ' . $originalName];
            continue;
        }

        $fileExtension = pathinfo($originalName, PATHINFO_EXTENSION);
        $newFileName = uniqid('media_') . '.' . $fileExtension;
        $destination = $uploadDir . $newFileName;
        $relativePath = 'uploads/media/' . $newFileName;

        if (move_uploaded_file($fileTmpName, $destination)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO media (filename, original_name, file_type, file_size, upload_path, uploaded_by, created_at) VALUES (:filename, :original_name, :file_type, :file_size, :upload_path, :uploaded_by, NOW())");
                $stmt->bindParam(':filename', $newFileName);
                $stmt->bindParam(':original_name', $originalName);
                $stmt->bindParam(':file_type', $fileType);
                $stmt->bindParam(':file_size', $fileSize, PDO::PARAM_INT);
                $stmt->bindParam(':upload_path', $relativePath);
                $stmt->bindParam(':uploaded_by', $_SESSION['user_id'], PDO::PARAM_INT);
                $stmt->execute();
                $uploadedFiles[] = ['success' => true, 'message' => $originalName . ' uploaded successfully.', 'file' => ['id' => $pdo->lastInsertId(), 'filename' => $newFileName, 'original_name' => $originalName, 'upload_path' => $relativePath]];
            } catch (PDOException $e) {
                error_log("Error saving media to DB: " . $e->getMessage());
                unlink($destination); // Delete file if DB insert fails
                $uploadedFiles[] = ['success' => false, 'message' => 'Database error for ' . $originalName . ': ' . $e->getMessage()];
            }
        } else {
            $uploadedFiles[] = ['success' => false, 'message' => 'Failed to move uploaded file for ' . $originalName];
        }
    }
    return ['success' => true, 'results' => $uploadedFiles];
}

function deleteMedia($id, $csrf_token) {
    global $pdo;

    // Validate CSRF token
    if (!validateCsrfToken($csrf_token)) {
        return ['success' => false, 'message' => 'CSRF token invalid.'];
    }

    try {
        $stmt = $pdo->prepare("SELECT upload_path FROM media WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $mediaItem = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($mediaItem) {
            $filePath = __DIR__ . '/../' . $mediaItem['upload_path'];
            if (file_exists($filePath)) {
                unlink($filePath); // Delete file from server
            }

            $stmt = $pdo->prepare("DELETE FROM media WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return ['success' => true, 'message' => 'Media item deleted successfully.'];
        } else {
            return ['success' => false, 'message' => 'Media item not found.'];
        }
    } catch (PDOException $e) {
        error_log("Error deleting media: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

// --- Settings Management Functions ---

function getSettings() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT setting_key, value_de, value_vn FROM settings");
        $settings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = [
                'de' => $row['value_de'],
                'vn' => $row['value_vn']
            ];
        }
        return $settings;
    } catch (PDOException $e) {
        error_log("Error fetching settings: " . $e->getMessage());
        return [];
    }
}

function saveSettings($data, $csrf_token) {
    global $pdo;

    // Validate CSRF token
    if (!validateCsrfToken($csrf_token)) {
        return ['success' => false, 'message' => 'CSRF token invalid.'];
    }

    try {
        $pdo->beginTransaction();

        // Define expected settings keys and their types/defaults
        $expectedSettings = [
            'site_title' => ['type' => 'text', 'default' => ''],
            'site_description' => ['type' => 'text', 'default' => ''],
            'contact_email' => ['type' => 'email', 'default' => ''],
            'contact_phone' => ['type' => 'text', 'default' => ''],
            'items_per_page' => ['type' => 'int', 'default' => 10],
            'auto_save' => ['type' => 'bool', 'default' => false],
            'backup_enabled' => ['type' => 'bool', 'default' => false],
            'smtp_host' => ['type' => 'text', 'default' => ''],
            'smtp_port' => ['type' => 'int', 'default' => 587],
            'smtp_user' => ['type' => 'text', 'default' => ''],
            'smtp_pass' => ['type' => 'text', 'default' => ''],
            'admin_email' => ['type' => 'email', 'default' => ''],
            'smtp_secure' => ['type' => 'bool', 'default' => false] // Added for secure connection
        ];

        foreach ($expectedSettings as $key => $props) {
            $value_de = isset($data[$key]) ? sanitizeInput($data[$key]) : $props['default'];
            $value_vn = isset($data[$key . '_vn']) ? sanitizeInput($data[$key . '_vn']) : $props['default']; // Assuming _vn suffix for Vietnamese

            // Handle boolean values from checkboxes
            if ($props['type'] === 'bool') {
                $value_de = (isset($data[$key]) && $data[$key] == '1') ? '1' : '0';
                $value_vn = $value_de; // For boolean settings, usually same for both languages
            }
            // Handle integer values
            if ($props['type'] === 'int') {
                $value_de = (int)$value_de;
                $value_vn = (int)$value_vn;
            }

            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, value_de, value_vn, updated_at) VALUES (:setting_key, :value_de, :value_vn, NOW()) ON DUPLICATE KEY UPDATE value_de = :value_de_update, value_vn = :value_vn_update, updated_at = NOW()");
            $stmt->bindParam(':setting_key', $key);
            $stmt->bindParam(':value_de', $value_de);
            $stmt->bindParam(':value_vn', $value_vn);
            $stmt->bindParam(':value_de_update', $value_de);
            $stmt->bindParam(':value_vn_update', $value_vn);
            $stmt->execute();
        }

        $pdo->commit();
        return ['success' => true, 'message' => 'Settings saved successfully.'];
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error saving settings: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

function testEmailSettings($data, $csrf_token) {
    // This function will make an internal request to the Node.js server
    // to test the SMTP connection.
    
    if (!validateCsrfToken($csrf_token)) {
        return ['success' => false, 'message' => 'CSRF token invalid.'];
    }

    $smtp_host = sanitizeInput($data['smtp_host']);
    $smtp_port = (int)sanitizeInput($data['smtp_port']);
    $smtp_user = sanitizeInput($data['smtp_user']);
    $smtp_pass = $data['smtp_pass']; // Password should not be sanitized with htmlspecialchars
    $admin_email = sanitizeInput($data['admin_email']);
    $smtp_secure = isset($data['smtp_secure']) && $data['smtp_secure'] == '1' ? 'true' : 'false';

    if (empty($smtp_host) || empty($smtp_port) || empty($smtp_user) || empty($smtp_pass) || empty($admin_email)) {
        return ['success' => false, 'message' => 'Alle SMTP-Felder und Admin-E-Mail sind erforderlich.'];
    }

    $postData = json_encode([
        'smtp_host' => $smtp_host,
        'smtp_port' => $smtp_port,
        'smtp_secure' => $smtp_secure,
        'smtp_user' => $smtp_user,
        'smtp_pass' => $smtp_pass,
        'admin_email' => $admin_email
    ]);

    $ch = curl_init('http://localhost:3000/api/test-email'); // Assuming Node.js server runs on port 3000
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen($postData)
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        error_log("cURL error for test-email: " . $curlError);
        return ['success' => false, 'message' => 'Verbindungsfehler zum E-Mail-Testserver: ' . $curlError];
    }

    $result = json_decode($response, true);

    if ($httpCode >= 200 && $httpCode < 300 && $result['success']) {
        return ['success' => true, 'message' => $result['message']];
    } else {
        $errorMessage = $result['message'] ?? 'Unbekannter Fehler beim E-Mail-Test.';
        return ['success' => false, 'message' => $errorMessage];
    }
}


// Handle AJAX requests
if (isset($_POST['action'])) {
    header('Content-Type: application/json');
    switch ($_POST['action']) {
        case 'save_page':
            echo json_encode(savePage($_POST));
            break;
        case 'delete_page':
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $csrf_token = $_POST['csrf_token'] ?? '';
            echo json_encode(deletePage($id, $csrf_token));
            break;
        case 'save_news':
            echo json_encode(saveNews($_POST));
            break;
        case 'delete_news':
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $csrf_token = $_POST['csrf_token'] ?? '';
            echo json_encode(deleteNews($id, $csrf_token));
            break;
        case 'save_job':
            echo json_encode(saveJob($_POST));
            break;
        case 'delete_job':
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $csrf_token = $_POST['csrf_token'] ?? '';
            echo json_encode(deleteJob($id, $csrf_token));
            break;
        case 'update_application_status':
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $newStatus = $_POST['status'] ?? '';
            $csrf_token = $_POST['csrf_token'] ?? '';
            echo json_encode(updateApplicationStatus($id, $newStatus, $csrf_token));
            break;
        case 'upload_media':
            $csrf_token = $_POST['csrf_token'] ?? '';
            echo json_encode(uploadMedia($_FILES['media_files'], $csrf_token));
            break;
        case 'delete_media':
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $csrf_token = $_POST['csrf_token'] ?? '';
            echo json_encode(deleteMedia($id, $csrf_token));
            break;
        case 'save_settings':
            $csrf_token = $_POST['csrf_token'] ?? '';
            echo json_encode(saveSettings($_POST, $csrf_token));
            break;
        case 'test_email_settings':
            $csrf_token = $_POST['csrf_token'] ?? '';
            echo json_encode(testEmailSettings($_POST, $csrf_token));
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action.']);
            break;
    }
    exit();
}

if (isset($_GET['action'])) {
    header('Content-Type: application/json');
    switch ($_GET['action']) {
        case 'get_page':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $page = getPageById($id);
            if ($page) {
                echo json_encode(['success' => true, 'page' => $page]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Page not found.']);
            }
            break;
        case 'get_pages':
            echo json_encode(['success' => true, 'pages' => getPages()]);
            break;
        case 'get_news':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            if ($id > 0) {
                $news = getNewsById($id);
                if ($news) {
                    echo json_encode(['success' => true, 'news' => $news]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'News article not found.']);
                }
            } else {
                echo json_encode(['success' => true, 'news' => getNews()]);
            }
            break;
        case 'get_jobs':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            if ($id > 0) {
                $job = getJobById($id);
                if ($job) {
                    echo json_encode(['success' => true, 'job' => $job]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Job not found.']);
                }
            } else {
                echo json_encode(['success' => true, 'jobs' => getJobs()]);
            }
            break;
        case 'get_applications':
            $filterStatus = $_GET['status'] ?? null;
            echo json_encode(['success' => true, 'applications' => getApplications($filterStatus)]);
            break;
        case 'get_application':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $application = getApplicationById($id);
            if ($application) {
                echo json_encode(['success' => true, 'application' => $application]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Application not found.']);
            }
            break;
        case 'get_media':
            echo json_encode(['success' => true, 'media' => getMedia()]);
            break;
        case 'get_settings':
            echo json_encode(['success' => true, 'settings' => getSettings()]);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action.']);
            break;
    }
    exit();
}
?>