<?php
/**
 * Add Sample Data Script
 * Adds sample data to the database for testing delete functionality
 */

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/functions.php';

echo "<h2>Sample Data hinzufügen</h2>";

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "<p style='color: green;'>✅ Verbindung zur Datenbank erfolgreich!</p>";
    
    // Add sample news
    echo "<h3>Sample News hinzufügen...</h3>";
    
    $newsData = [
        [
            'title' => 'Neue Jobmöglichkeiten verfügbar',
            'title_vn' => 'Cơ hội việc làm mới có sẵn',
            'content' => 'Wir haben neue Stellenangebote in verschiedenen Bereichen. Kontaktieren Sie uns für weitere Informationen.',
            'content_vn' => 'Chúng tôi có các cơ hội việc làm mới trong nhiều lĩnh vực khác nhau. Liên hệ với chúng tôi để biết thêm thông tin.',
            'excerpt' => 'Neue Stellenangebote verfügbar',
            'excerpt_vn' => 'Cơ hội việc làm mới có sẵn',
            'category' => 'Jobs',
            'featured' => 1
        ],
        [
            'title' => 'Erfolgreiche Vermittlung',
            'title_vn' => 'Giới thiệu thành công',
            'content' => 'Ein weiterer erfolgreicher Fall unserer Vermittlung. Wir freuen uns über die positive Entwicklung.',
            'content_vn' => 'Một trường hợp giới thiệu thành công khác của chúng tôi. Chúng tôi rất vui mừng về sự phát triển tích cực.',
            'excerpt' => 'Erfolgreiche Vermittlung abgeschlossen',
            'excerpt_vn' => 'Hoàn thành giới thiệu thành công',
            'category' => 'Success',
            'featured' => 0
        ],
        [
            'title' => 'Branchen-Update',
            'title_vn' => 'Cập nhật ngành',
            'content' => 'Aktuelle Entwicklungen in der Branche und neue Trends im Arbeitsmarkt.',
            'content_vn' => 'Những phát triển hiện tại trong ngành và xu hướng mới trong thị trường lao động.',
            'excerpt' => 'Aktuelle Branchenentwicklungen',
            'excerpt_vn' => 'Phát triển ngành hiện tại',
            'category' => 'Industry',
            'featured' => 1
        ]
    ];
    
    foreach ($newsData as $news) {
        $stmt = $connection->prepare("
            INSERT INTO news (title, title_vn, content, content_vn, excerpt, excerpt_vn, 
                             category, featured, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'published', NOW())
        ");
        $stmt->execute([
            $news['title'], $news['title_vn'], $news['content'], $news['content_vn'],
            $news['excerpt'], $news['excerpt_vn'], $news['category'], $news['featured']
        ]);
        echo "<p style='color: green;'>✅ News hinzugefügt: " . $news['title'] . "</p>";
    }
    
    // Add sample jobs
    echo "<h3>Sample Jobs hinzufügen...</h3>";
    
    $jobsData = [
        [
            'title' => 'Software Entwickler',
            'title_vn' => 'Lập trình viên phần mềm',
            'company' => 'TechCorp GmbH',
            'company_vn' => 'TechCorp GmbH',
            'location' => 'Berlin',
            'location_vn' => 'Berlin',
            'salary' => '4.500 - 5.400 €',
            'salary_vn' => '4.500 - 5.400 €',
            'description' => 'Wir suchen einen erfahrenen Software Entwickler für unser Team.',
            'description_vn' => 'Chúng tôi đang tìm kiếm một lập trình viên phần mềm có kinh nghiệm cho nhóm của chúng tôi.',
            'requirements' => 'PHP, JavaScript, MySQL Erfahrung',
            'requirements_vn' => 'Kinh nghiệm PHP, JavaScript, MySQL',
            'benefits' => 'Flexible Arbeitszeiten, Home Office',
            'benefits_vn' => 'Thời gian làm việc linh hoạt, Làm việc tại nhà',
            'is_featured' => 1
        ],
        [
            'title' => 'Marketing Manager',
            'title_vn' => 'Quản lý Marketing',
            'company' => 'MarketingPro AG',
            'company_vn' => 'MarketingPro AG',
            'location' => 'München',
            'location_vn' => 'München',
            'salary' => '3.800 - 4.500 €',
            'salary_vn' => '3.800 - 4.500 €',
            'description' => 'Verantwortlich für alle Marketing-Aktivitäten.',
            'description_vn' => 'Chịu trách nhiệm cho tất cả các hoạt động marketing.',
            'requirements' => 'Marketing Studium, 3+ Jahre Erfahrung',
            'requirements_vn' => 'Học marketing, 3+ năm kinh nghiệm',
            'benefits' => 'Karrierechancen, Bonus',
            'benefits_vn' => 'Cơ hội thăng tiến, Thưởng',
            'is_featured' => 1
        ],
        [
            'title' => 'Kundenberater',
            'title_vn' => 'Tư vấn khách hàng',
            'company' => 'ServicePlus GmbH',
            'company_vn' => 'ServicePlus GmbH',
            'location' => 'Hamburg',
            'location_vn' => 'Hamburg',
            'salary' => '2.800 - 3.200 €',
            'salary_vn' => '2.800 - 3.200 €',
            'description' => 'Kundenbetreuung und Beratung.',
            'description_vn' => 'Chăm sóc và tư vấn khách hàng.',
            'requirements' => 'Serviceorientiert, Deutsch fließend',
            'requirements_vn' => 'Định hướng dịch vụ, Tiếng Đức lưu loát',
            'benefits' => 'Feste Arbeitszeiten, Urlaubsgeld',
            'benefits_vn' => 'Thời gian làm việc cố định, Tiền nghỉ phép',
            'is_featured' => 0
        ]
    ];
    
    foreach ($jobsData as $job) {
        $stmt = $connection->prepare("
            INSERT INTO jobs (title, title_vn, company, company_vn, location, location_vn,
                             salary, salary_vn, description, description_vn, requirements, requirements_vn,
                             benefits, benefits_vn, status, is_featured, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', ?, NOW())
        ");
        $stmt->execute([
            $job['title'], $job['title_vn'], $job['company'], $job['company_vn'],
            $job['location'], $job['location_vn'], $job['salary'], $job['salary_vn'],
            $job['description'], $job['description_vn'], $job['requirements'], $job['requirements_vn'],
            $job['benefits'], $job['benefits_vn'], $job['is_featured']
        ]);
        echo "<p style='color: green;'>✅ Job hinzugefügt: " . $job['title'] . "</p>";
    }
    
    // Add sample media
    echo "<h3>Sample Media hinzufügen...</h3>";
    
    $mediaData = [
        [
            'filename' => 'sample-image-1.jpg',
            'original_filename' => 'sample-image-1.jpg',
            'file_path' => '../uploads/sample-image-1.jpg',
            'file_size' => 1024000,
            'mime_type' => 'image/jpeg',
            'description' => 'Sample image for testing'
        ],
        [
            'filename' => 'sample-document.pdf',
            'original_filename' => 'sample-document.pdf',
            'file_path' => '../uploads/sample-document.pdf',
            'file_size' => 2048000,
            'mime_type' => 'application/pdf',
            'description' => 'Sample document for testing'
        ]
    ];
    
    foreach ($mediaData as $media) {
        $stmt = $connection->prepare("
            INSERT INTO media (filename, original_filename, file_path, file_size, mime_type, description, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $media['filename'], $media['original_filename'], $media['file_path'],
            $media['file_size'], $media['mime_type'], $media['description']
        ]);
        echo "<p style='color: green;'>✅ Media hinzugefügt: " . $media['filename'] . "</p>";
    }
    
    echo "<h3>✅ Sample Data erfolgreich hinzugefügt!</h3>";
    
    // Show current data count
    $tables = ['news', 'jobs', 'media'];
    foreach ($tables as $table) {
        $stmt = $connection->prepare("SELECT COUNT(*) as count FROM $table");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p><strong>$table:</strong> " . $result['count'] . " records</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Fehler: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='test-delete-functions.php'>Delete Functions testen</a></p>";
echo "<p><a href='index.php'>Zurück zum Admin Panel</a></p>";
?> 