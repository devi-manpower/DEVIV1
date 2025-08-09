<?php
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php'; // Contains getPageByPageId

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$page_id = $_GET['page_id'] ?? null;
$id = $_GET['id'] ?? null; // For fetching by internal ID if needed
$lang = $_GET['lang'] ?? 'de'; // Default language

$response = ['success' => false, 'message' => 'Invalid action.'];

switch ($action) {
    case 'single_by_page_id':
        if ($page_id) {
            $page = getPageByPageId($page_id);
            if ($page) {
                $response = ['success' => true, 'data' => $page];
            } else {
                $response = ['success' => false, 'message' => 'Page not found for page_id: ' . $page_id];
            }
        } else {
            $response = ['success' => false, 'message' => 'Page ID not specified.'];
        }
        break;
    case 'single_by_id':
        if ($id) {
            $page = getPageById($id); // Assuming getPageById exists in functions.php
            if ($page) {
                $response = ['success' => true, 'data' => $page];
            } else {
                $response = ['success' => false, 'message' => 'Page not found for ID: ' . $id];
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