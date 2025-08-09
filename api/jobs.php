<?php
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php'; // Contains getJobs, getFeaturedJobs etc.

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$limit = $_GET['limit'] ?? null;
$search_term = $_GET['search'] ?? null;
$location = $_GET['location'] ?? null;
$id = $_GET['id'] ?? null;
$lang = $_GET['lang'] ?? 'de'; // Default language, though PHP functions return both

$response = ['success' => false, 'message' => 'Invalid action.'];

switch ($action) {
    case 'list':
        $jobs = getJobs($limit, 'active', null, $search_term, $location);
        $response = ['success' => true, 'data' => $jobs];
        break;
    case 'featured':
        $jobs = getFeaturedJobs($limit);
        $response = ['success' => true, 'data' => $jobs];
        break;
    case 'single':
        if ($id) {
            $job = getJobById($id);
            if ($job) {
                $response = ['success' => true, 'data' => $job];
            } else {
                $response = ['success' => false, 'message' => 'Job not found.'];
            }
        } else {
            $response = ['success' => false, 'message' => 'ID not specified.'];
        }
        break;
    default:
        $response = ['success' => false, 'message' => 'Invalid action.'];
        break;
}

echo json_encode($response);
?>