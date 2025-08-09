<?php
require_once 'functions.php';

// Require login
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit();
}

$news_id = $_GET['id'] ?? '';

if (empty($news_id)) {
    echo json_encode(['success' => false, 'error' => 'News ID required']);
    exit();
}

try {
    $news = getNewsById($news_id);
    
    if ($news) {
        echo json_encode([
            'success' => true,
            'news' => $news
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'News not found'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
}
?> 