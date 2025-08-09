<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/functions.php';

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    $action = $_GET['action'] ?? 'list';
    $response = [];
    
    switch ($action) {
        case 'featured':
            $limit = (int)($_GET['limit'] ?? 3);
            $news = getFeaturedNews($limit);
            $response = [
                'success' => true,
                'data' => $news,
                'count' => count($news)
            ];
            break;
            
        case 'latest':
            $limit = (int)($_GET['limit'] ?? 6);
            $news = getLatestNews($limit);
            $response = [
                'success' => true,
                'data' => $news,
                'count' => count($news)
            ];
            break;
            
        case 'category':
            $category = $_GET['category'] ?? '';
            $limit = (int)($_GET['limit'] ?? 10);
            $news = getNewsByCategory($category, $limit);
            $response = [
                'success' => true,
                'data' => $news,
                'count' => count($news),
                'category' => $category
            ];
            break;
            
        case 'single':
            $id = (int)($_GET['id'] ?? 0);
            if ($id > 0) {
                $news = getNewsById($id);
                if ($news) {
                    $response = [
                        'success' => true,
                        'data' => $news
                    ];
                } else {
                    $response = [
                        'success' => false,
                        'error' => 'News not found'
                    ];
                }
            } else {
                $response = [
                    'success' => false,
                    'error' => 'Invalid ID'
                ];
            }
            break;
            
        case 'categories':
            $categories = getNewsCategories();
            $response = [
                'success' => true,
                'data' => $categories,
                'count' => count($categories)
            ];
            break;
            
        case 'related':
            $id = (int)($_GET['id'] ?? 0);
            $category = $_GET['category'] ?? '';
            $limit = (int)($_GET['limit'] ?? 3);
            
            if ($id > 0 && $category) {
                $news = getRelatedNews($id, $category, $limit);
                $response = [
                    'success' => true,
                    'data' => $news,
                    'count' => count($news)
                ];
            } else {
                $response = [
                    'success' => false,
                    'error' => 'Invalid parameters'
                ];
            }
            break;
            
        default:
            // List all news with pagination
            $page = (int)($_GET['page'] ?? 1);
            $limit = (int)($_GET['limit'] ?? 12);
            $offset = ($page - 1) * $limit;
            
            $news = getNews($limit);
            $response = [
                'success' => true,
                'data' => $news,
                'count' => count($news),
                'page' => $page,
                'limit' => $limit
            ];
            break;
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Internal server error',
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?> 