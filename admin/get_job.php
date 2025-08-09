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

$job_id = $_GET['id'] ?? '';

if (empty($job_id)) {
    echo json_encode(['success' => false, 'error' => 'Job ID required']);
    exit();
}

try {
    $job = getJobById($job_id);
    
    if ($job) {
        echo json_encode([
            'success' => true,
            'job' => $job
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Job not found'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
}
?> 