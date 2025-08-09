<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../includes/dynamic-content.php';

// OPTIONS Request für CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'get_featured_jobs':
            $limit = $_GET['limit'] ?? 6;
            $jobs = getFeaturedJobs($limit);
            echo json_encode(['success' => true, 'data' => $jobs]);
            break;
            
        case 'get_latest_news':
            $limit = $_GET['limit'] ?? 3;
            $news = getLatestNews($limit);
            echo json_encode(['success' => true, 'data' => $news]);
            break;
            
        case 'get_all_jobs':
            $jobs = getAllActiveJobs();
            echo json_encode(['success' => true, 'data' => $jobs]);
            break;
            
        case 'get_all_news':
            $news = getAllPublishedNews();
            echo json_encode(['success' => true, 'data' => $news]);
            break;
            
        case 'get_job_categories':
            $categories = getJobCategories();
            echo json_encode(['success' => true, 'data' => $categories]);
            break;
            
        case 'get_news_categories':
            $categories = getNewsCategories();
            echo json_encode(['success' => true, 'data' => $categories]);
            break;
            
        case 'search_jobs':
            $query = $_GET['query'] ?? $_POST['query'] ?? '';
            $category = $_GET['category'] ?? $_POST['category'] ?? null;
            $location = $_GET['location'] ?? $_POST['location'] ?? null;
            $jobs = searchJobs($query, $category, $location);
            echo json_encode(['success' => true, 'data' => $jobs]);
            break;
            
        case 'search_news':
            $query = $_GET['query'] ?? $_POST['query'] ?? '';
            $category = $_GET['category'] ?? $_POST['category'] ?? null;
            $news = searchNews($query, $category);
            echo json_encode(['success' => true, 'data' => $news]);
            break;
            
        case 'submit_application':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Method not allowed');
            }
            
            $data = [
                'job_id' => $_POST['job_id'] ?? '',
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'message' => $_POST['message'] ?? '',
                'resume_filename' => $_POST['resume_filename'] ?? ''
            ];
            
            $result = submitApplication($data);
            echo json_encode($result);
            break;
            
        case 'subscribe_newsletter':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Method not allowed');
            }
            
            $email = $_POST['email'] ?? '';
            $result = subscribeNewsletter($email);
            echo json_encode($result);
            break;
            
        case 'submit_contact':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Method not allowed');
            }
            
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'subject' => $_POST['subject'] ?? '',
                'message' => $_POST['message'] ?? ''
            ];
            
            $result = submitContactForm($data);
            echo json_encode($result);
            break;
            
        case 'get_settings':
            $settings = getFrontendSettings();
            echo json_encode(['success' => true, 'data' => $settings]);
            break;
            
        case 'get_language':
            $currentLang = getCurrentLanguage();
            echo json_encode(['success' => true, 'data' => $currentLang]);
            break;
            
        case 'set_language':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Method not allowed');
            }
            
            $language = $_POST['language'] ?? '';
            $result = setLanguage($language);
            echo json_encode(['success' => $result, 'data' => $language]);
            break;
            
        case 'get_translation':
            $key = $_GET['key'] ?? '';
            $translation = t($key);
            echo json_encode(['success' => true, 'data' => $translation]);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?> 