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
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action.']);
            break;
    }
    exit();
}
?>