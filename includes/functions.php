<?php
require_once __DIR__ . '/database.php'; // Ensure $pdo is available

// Function to sanitize output for display in HTML
function html($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Function to sanitize input (basic)
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data); // Basic HTML escaping
    return $data;
}

// --- News Functions ---

function getNews($limit = null, $category = null, $featured = false, $exclude_id = null) {
    global $pdo;
    $sql = "SELECT id, title, title_vn, content, content_vn, excerpt, excerpt_vn, category, image_url, featured, status, created_at, updated_at FROM news WHERE status = 'published'";
    $params = [];

    if ($featured) {
        $sql .= " AND featured = 1";
    }
    if ($category) {
        $sql .= " AND category = :category";
        $params[':category'] = $category;
    }
    if ($exclude_id) {
        $sql .= " AND id != :exclude_id";
        $params[':exclude_id'] = $exclude_id;
    }

    $sql .= " ORDER BY published_at DESC, created_at DESC";

    if ($limit) {
        $sql .= " LIMIT :limit";
        $params[':limit'] = (int)$limit;
    }

    try {
        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => &$val) {
            if ($key === ':limit') {
                $stmt->bindParam($key, $val, PDO::PARAM_INT);
            } else {
                $stmt->bindParam($key, $val);
            }
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching news: " . $e->getMessage());
        return [];
    }
}

function getFeaturedNews($limit = 3) {
    return getNews($limit, null, true);
}

function getLatestNews($limit = 6) {
    return getNews($limit, null, false);
}

function getNewsByCategory($category, $limit = null) {
    return getNews($limit, $category, false);
}

function getNewsById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM news WHERE id = :id AND status = 'published'");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching news by ID: " . $e->getMessage());
        return null;
    }
}

function getNewsCategories() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT DISTINCT category FROM news WHERE status = 'published' AND category IS NOT NULL AND category != '' ORDER BY category ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log("Error fetching news categories: " . $e->getMessage());
        return [];
    }
}

function getRelatedNews($id, $category, $limit = 3) {
    return getNews($limit, $category, false, $id);
}

function formatNewsDate($dateString) {
    $date = new DateTime($dateString);
    return $date->format('d.m.Y');
}

// --- Job Functions (NEW) ---

function getJobs($limit = null, $status = 'active', $is_featured = null, $search_term = null, $location = null) {
    global $pdo;
    $sql = "SELECT id, title, title_vn, company, company_vn, location, location_vn, salary, salary_vn, description, description_vn, requirements, requirements_vn, benefits, benefits_vn, contact_email, contact_phone, status, is_featured, created_at, updated_at FROM jobs WHERE 1=1";
    $params = [];

    if ($status) {
        $sql .= " AND status = :status";
        $params[':status'] = $status;
    }
    if ($is_featured !== null) {
        $sql .= " AND is_featured = :is_featured";
        $params[':is_featured'] = (int)$is_featured;
    }
    if ($search_term) {
        $sql .= " AND (title LIKE :search_term OR title_vn LIKE :search_term OR company LIKE :search_term OR company_vn LIKE :search_term OR description LIKE :search_term OR description_vn LIKE :search_term)";
        $params[':search_term'] = '%' . $search_term . '%';
    }
    if ($location) {
        $sql .= " AND (location LIKE :location OR location_vn LIKE :location)";
        $params[':location'] = '%' . $location . '%';
    }

    $sql .= " ORDER BY is_featured DESC, created_at DESC";

    if ($limit) {
        $sql .= " LIMIT :limit";
        $params[':limit'] = (int)$limit;
    }

    try {
        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => &$val) {
            if ($key === ':limit' || $key === ':is_featured') {
                $stmt->bindParam($key, $val, PDO::PARAM_INT);
            } else {
                $stmt->bindParam($key, $val);
            }
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching jobs: " . $e->getMessage());
        return [];
    }
}

function getFeaturedJobs($limit = 3) {
    return getJobs($limit, 'active', true);
}

function getJobById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = :id AND status = 'active'");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching job by ID: " . $e->getMessage());
        return null;
    }
}

// --- Page Functions (NEW) ---

function getPageByPageId($page_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM pages WHERE page_id = :page_id AND status = 'active'");
        $stmt->bindParam(':page_id', $page_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching page by page_id: " . $e->getMessage());
        return null;
    }
}

?>