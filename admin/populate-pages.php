<?php
require_once __DIR__ . '/../includes/database.php';

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "Befülle Seiten-Tabelle mit Website-Inhalten...\n";
    
    // Seiten-Daten vorbereiten
    $pages = [
        [
            'title' => 'Startseite',
            'title_vn' => 'Trang chủ',
            'content' => 'Willkommen bei DEVI Career Solutions GmbH - Ihr Partner für Karriere und Personalvermittlung zwischen Deutschland und Vietnam.',
            'content_vn' => 'Chào mừng đến với DEVI Career Solutions GmbH - Đối tác của bạn về sự nghiệp và tuyển dụng nhân sự giữa Đức và Việt Nam.',
            'slug' => 'index',
            'meta_title' => 'DEVI Career Solutions GmbH - Personalvermittlung Deutschland Vietnam',
            'meta_description' => 'Professionelle Personalvermittlung vietnamesischer Facharbeiter nach Deutschland. DEVI Career Solutions GmbH - Ihr vertrauensvoller Partner.',
            'status' => 'published'
        ],
        [
            'title' => 'Über uns',
            'title_vn' => 'Về chúng tôi',
            'content' => 'DEVI Career Solutions GmbH ist ein spezialisiertes Unternehmen für Personalvermittlung zwischen Deutschland und Vietnam. Wir vermitteln qualifizierte vietnamesische Facharbeiter an deutsche Unternehmen und unterstützen bei der Integration und kulturellen Anpassung.',
            'content_vn' => 'DEVI Career Solutions GmbH là một công ty chuyên về tuyển dụng nhân sự giữa Đức và Việt Nam. Chúng tôi giới thiệu lao động tay nghề Việt Nam có trình độ đến các công ty Đức và hỗ trợ hội nhập và thích ứng văn hóa.',
            'slug' => 'about',
            'meta_title' => 'Über uns - DEVI Career Solutions GmbH',
            'meta_description' => 'Erfahren Sie mehr über DEVI Career Solutions GmbH und unsere Mission, qualifizierte vietnamesische Facharbeiter nach Deutschland zu vermitteln.',
            'status' => 'published'
        ],
        [
            'title' => 'Dienstleistungen',
            'title_vn' => 'Dịch vụ',
            'content' => 'Unsere Dienstleistungen umfassen: Personalvermittlung, Bewerbungsmanagement, Visa-Unterstützung, Sprachkurse, kulturelle Vorbereitung und Integrationsunterstützung für vietnamesische Facharbeiter in Deutschland.',
            'content_vn' => 'Các dịch vụ của chúng tôi bao gồm: Tuyển dụng nhân sự, Quản lý hồ sơ xin việc, Hỗ trợ visa, Khóa học ngôn ngữ, Chuẩn bị văn hóa và Hỗ trợ hội nhập cho lao động tay nghề Việt Nam tại Đức.',
            'slug' => 'services',
            'meta_title' => 'Dienstleistungen - DEVI Career Solutions GmbH',
            'meta_description' => 'Entdecken Sie unsere umfassenden Dienstleistungen für Personalvermittlung und Integration vietnamesischer Facharbeiter.',
            'status' => 'published'
        ],
        [
            'title' => 'Jobs',
            'title_vn' => 'Việc làm',
            'content' => 'Aktuelle Stellenangebote für vietnamesische Facharbeiter in Deutschland. Finden Sie Ihre Traumstelle und starten Sie Ihre Karriere in Deutschland.',
            'content_vn' => 'Các cơ hội việc làm hiện tại cho lao động tay nghề Việt Nam tại Đức. Tìm công việc mơ ước của bạn và bắt đầu sự nghiệp tại Đức.',
            'slug' => 'jobs',
            'meta_title' => 'Jobs - DEVI Career Solutions GmbH',
            'meta_description' => 'Aktuelle Stellenangebote für vietnamesische Facharbeiter in Deutschland. Finden Sie Ihre neue Karriere.',
            'status' => 'published'
        ],
        [
            'title' => 'News',
            'title_vn' => 'Tin tức',
            'content' => 'Aktuelle Nachrichten und Updates aus der Personalvermittlung, Arbeitsmarkt-Entwicklungen und Informationen für vietnamesische Facharbeiter in Deutschland.',
            'content_vn' => 'Tin tức và cập nhật mới nhất về tuyển dụng, phát triển thị trường lao động và thông tin cho lao động tay nghề Việt Nam tại Đức.',
            'slug' => 'news',
            'meta_title' => 'News - DEVI Career Solutions GmbH',
            'meta_description' => 'Aktuelle Nachrichten und Updates aus der Personalvermittlung und dem Arbeitsmarkt.',
            'status' => 'published'
        ],
        [
            'title' => 'Kontakt',
            'title_vn' => 'Liên hệ',
            'content' => 'Kontaktieren Sie uns für weitere Informationen über unsere Dienstleistungen. Wir stehen Ihnen gerne zur Verfügung und beantworten alle Ihre Fragen zur Personalvermittlung.',
            'content_vn' => 'Liên hệ với chúng tôi để biết thêm thông tin về các dịch vụ. Chúng tôi sẵn sàng hỗ trợ và trả lời mọi câu hỏi về tuyển dụng nhân sự.',
            'slug' => 'contact',
            'meta_title' => 'Kontakt - DEVI Career Solutions GmbH',
            'meta_description' => 'Kontaktieren Sie uns für weitere Informationen über unsere Dienstleistungen und Personalvermittlung.',
            'status' => 'published'
        ],
        [
            'title' => 'Impressum',
            'title_vn' => 'Thông tin pháp lý',
            'content' => 'DEVI Career Solutions GmbH\nMusterstraße 123\n12345 Musterstadt\nDeutschland\n\nTel: +49 123 456 789\nE-Mail: info@devi-manpower.com\n\nGeschäftsführer: Max Mustermann\nRegistergericht: Amtsgericht Musterstadt\nRegisternummer: HRB 12345',
            'content_vn' => 'DEVI Career Solutions GmbH\nMusterstraße 123\n12345 Musterstadt\nĐức\n\nTel: +49 123 456 789\nE-Mail: info@devi-manpower.com\n\nGiám đốc: Max Mustermann\nTòa án đăng ký: Amtsgericht Musterstadt\nSố đăng ký: HRB 12345',
            'slug' => 'imprint',
            'meta_title' => 'Impressum - DEVI Career Solutions GmbH',
            'meta_description' => 'Rechtliche Informationen und Impressum der DEVI Career Solutions GmbH.',
            'status' => 'published'
        ],
        [
            'title' => 'Datenschutz',
            'title_vn' => 'Bảo mật dữ liệu',
            'content' => 'Datenschutzerklärung der DEVI Career Solutions GmbH. Informationen über die Erhebung, Verarbeitung und Nutzung Ihrer personenbezogenen Daten.',
            'content_vn' => 'Chính sách bảo mật của DEVI Career Solutions GmbH. Thông tin về việc thu thập, xử lý và sử dụng dữ liệu cá nhân của bạn.',
            'slug' => 'privacy',
            'meta_title' => 'Datenschutz - DEVI Career Solutions GmbH',
            'meta_description' => 'Datenschutzerklärung und Informationen zum Datenschutz bei DEVI Career Solutions GmbH.',
            'status' => 'published'
        ]
    ];
    
    // Bestehende Seiten löschen
    $connection->exec("DELETE FROM pages");
    echo "✓ Bestehende Seiten gelöscht\n";
    
    // Neue Seiten einfügen
    $stmt = $connection->prepare("
        INSERT INTO pages (title, title_vn, content, content_vn, slug, meta_title, meta_description, status, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");
    
    foreach ($pages as $page) {
        $stmt->execute([
            $page['title'],
            $page['title_vn'],
            $page['content'],
            $page['content_vn'],
            $page['slug'],
            $page['meta_title'],
            $page['meta_description'],
            $page['status']
        ]);
        echo "✓ Seite '{$page['title']}' hinzugefügt\n";
    }
    
    echo "\n✅ Seiten-Tabelle erfolgreich befüllt!\n";
    echo "Anzahl hinzugefügter Seiten: " . count($pages) . "\n";
    
} catch (Exception $e) {
    echo "❌ Fehler: " . $e->getMessage() . "\n";
}
?> 