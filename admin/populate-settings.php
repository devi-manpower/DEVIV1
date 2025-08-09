<?php
require_once __DIR__ . '/../includes/database.php';

try {
    $db = getDB();
    $connection = $db->getConnection();
    
    echo "Befülle Settings-Tabelle mit umfassenden Einstellungen...\n";
    
    // Umfassende Einstellungen vorbereiten
    $settings = [
        // Allgemeine Website-Einstellungen
        ['site_title', 'DEVI Career Solutions GmbH', 'string', 'Website Titel', 'general'],
        ['site_description', 'Ihr Partner für Karriere und Personalvermittlung zwischen Deutschland und Vietnam', 'string', 'Website Beschreibung', 'general'],
        ['site_keywords', 'Personalvermittlung, Vietnam, Deutschland, Facharbeiter, Karriere', 'string', 'Website Keywords', 'general'],
        ['site_logo', 'Logo.png', 'string', 'Website Logo', 'general'],
        ['site_favicon', 'favicon.ico', 'string', 'Website Favicon', 'general'],
        ['default_language', 'de', 'string', 'Standard Sprache', 'system'],
        ['timezone', 'Europe/Berlin', 'string', 'Zeitzone', 'system'],
        ['date_format', 'd.m.Y', 'string', 'Datumsformat', 'system'],
        ['time_format', 'H:i', 'string', 'Zeitformat', 'system'],
        ['items_per_page', '10', 'number', 'Anzahl Einträge pro Seite', 'system'],
        ['auto_save', '1', 'boolean', 'Automatisches Speichern aktivieren', 'system'],
        ['backup_enabled', '1', 'boolean', 'Automatische Backups aktivieren', 'system'],
        ['maintenance_mode', '0', 'boolean', 'Wartungsmodus aktivieren', 'system'],
        ['debug_mode', '0', 'boolean', 'Debug-Modus aktivieren', 'system'],
        
        // Kontakt-Einstellungen
        ['contact_email', 'info@devi-manpower.com', 'string', 'Hauptkontakt E-Mail', 'contact'],
        ['contact_phone', '+49 123 456 789', 'string', 'Hauptkontakt Telefon', 'contact'],
        ['contact_fax', '+49 123 456 788', 'string', 'Fax Nummer', 'contact'],
        ['contact_address', 'Musterstraße 123, 12345 Musterstadt, Deutschland', 'string', 'Geschäftsadresse', 'contact'],
        ['contact_hours', 'Mo-Fr: 9:00-18:00, Sa: 9:00-14:00', 'string', 'Öffnungszeiten', 'contact'],
        ['emergency_contact', '+49 123 456 777', 'string', 'Notfall-Kontakt', 'contact'],
        
        // E-Mail-Konfiguration
        ['smtp_host', 'devi-manpower.com', 'string', 'SMTP Host', 'email'],
        ['smtp_port', '465', 'number', 'SMTP Port', 'email'],
        ['smtp_secure', '1', 'boolean', 'SMTP SSL/TLS aktivieren', 'email'],
        ['smtp_username', 'contact@devi-manpower.com', 'string', 'SMTP Benutzername', 'email'],
        ['smtp_password', 'Phoenix2025!', 'string', 'SMTP Passwort', 'email'],
        ['smtp_from_name', 'DEVI Career Solutions GmbH', 'string', 'Absender Name', 'email'],
        ['smtp_from_email', 'contact@devi-manpower.com', 'string', 'Absender E-Mail', 'email'],
        ['email_signature', 'Mit freundlichen Grüßen\nDEVI Career Solutions GmbH\nTel: +49 123 456 789\nE-Mail: info@devi-manpower.com', 'string', 'E-Mail Signatur', 'email'],
        ['email_notifications', '1', 'boolean', 'E-Mail-Benachrichtigungen aktivieren', 'email'],
        ['admin_email', 'admin@devi-manpower.com', 'string', 'Admin E-Mail', 'email'],
        ['support_email', 'support@devi-manpower.com', 'string', 'Support E-Mail', 'email'],
        
        // Social Media
        ['social_facebook', 'https://facebook.com/devi-career-solutions', 'string', 'Facebook URL', 'social'],
        ['social_twitter', 'https://twitter.com/devi_career', 'string', 'Twitter URL', 'social'],
        ['social_linkedin', 'https://linkedin.com/company/devi-career-solutions', 'string', 'LinkedIn URL', 'social'],
        ['social_instagram', 'https://instagram.com/devi_career', 'string', 'Instagram URL', 'social'],
        ['social_youtube', 'https://youtube.com/@devi-career-solutions', 'string', 'YouTube URL', 'social'],
        
        // Analytics & Tracking
        ['google_analytics', 'GA-XXXXXXXXX-X', 'string', 'Google Analytics Code', 'analytics'],
        ['google_tag_manager', 'GTM-XXXXXXX', 'string', 'Google Tag Manager Code', 'analytics'],
        ['facebook_pixel', 'XXXXXXXXXX', 'string', 'Facebook Pixel Code', 'analytics'],
        ['bing_webmaster', 'XXXXXXXXXX', 'string', 'Bing Webmaster Tools', 'analytics'],
        
        // Sicherheit
        ['recaptcha_site_key', '6LcXXXXXXXXXX', 'string', 'reCAPTCHA Site Key', 'security'],
        ['recaptcha_secret_key', '6LcXXXXXXXXXX', 'string', 'reCAPTCHA Secret Key', 'security'],
        ['session_timeout', '3600', 'number', 'Session Timeout (Sekunden)', 'security'],
        ['max_login_attempts', '5', 'number', 'Maximale Login-Versuche', 'security'],
        ['password_min_length', '8', 'number', 'Minimale Passwort-Länge', 'security'],
        ['force_ssl', '1', 'boolean', 'SSL erzwingen', 'security'],
        
        // SEO-Einstellungen
        ['seo_title_suffix', ' - DEVI Career Solutions GmbH', 'string', 'SEO Titel-Suffix', 'seo'],
        ['seo_description_length', '160', 'number', 'SEO Beschreibung Länge', 'seo'],
        ['seo_keywords_default', 'Personalvermittlung, Vietnam, Deutschland, Facharbeiter', 'string', 'Standard SEO Keywords', 'seo'],
        ['robots_txt', 'User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /includes/', 'string', 'Robots.txt Inhalt', 'seo'],
        ['sitemap_enabled', '1', 'boolean', 'Sitemap aktivieren', 'seo'],
        
        // Datei-Upload-Einstellungen
        ['upload_max_size', '10485760', 'number', 'Maximale Upload-Größe (Bytes)', 'upload'],
        ['allowed_file_types', 'jpg,jpeg,png,gif,pdf,doc,docx,txt', 'string', 'Erlaubte Dateitypen', 'upload'],
        ['image_quality', '85', 'number', 'Bildqualität (1-100)', 'upload'],
        ['thumbnail_width', '300', 'number', 'Thumbnail Breite', 'upload'],
        ['thumbnail_height', '200', 'number', 'Thumbnail Höhe', 'upload'],
        
        // Cache-Einstellungen
        ['cache_enabled', '1', 'boolean', 'Cache aktivieren', 'cache'],
        ['cache_duration', '3600', 'number', 'Cache-Dauer (Sekunden)', 'cache'],
        ['cache_clear_on_update', '1', 'boolean', 'Cache bei Updates löschen', 'cache'],
        
        // Backup-Einstellungen
        ['backup_frequency', 'daily', 'string', 'Backup-Frequenz', 'backup'],
        ['backup_retention', '30', 'number', 'Backup-Aufbewahrung (Tage)', 'backup'],
        ['backup_include_files', '1', 'boolean', 'Dateien in Backup einschließen', 'backup'],
        ['backup_include_database', '1', 'boolean', 'Datenbank in Backup einschließen', 'backup'],
        
        // Newsletter-Einstellungen
        ['newsletter_enabled', '1', 'boolean', 'Newsletter aktivieren', 'newsletter'],
        ['newsletter_double_optin', '1', 'boolean', 'Double Opt-In aktivieren', 'newsletter'],
        ['newsletter_welcome_email', '1', 'boolean', 'Willkommens-E-Mail senden', 'newsletter'],
        ['newsletter_from_name', 'DEVI Career Solutions', 'string', 'Newsletter Absender Name', 'newsletter'],
        ['newsletter_from_email', 'newsletter@devi-manpower.com', 'string', 'Newsletter Absender E-Mail', 'newsletter'],
        
        // Job-Portal Einstellungen
        ['jobs_per_page', '12', 'number', 'Jobs pro Seite', 'jobs'],
        ['jobs_featured_limit', '6', 'number', 'Anzahl Featured Jobs', 'jobs'],
        ['jobs_auto_expire', '1', 'boolean', 'Jobs automatisch ablaufen lassen', 'jobs'],
        ['jobs_expire_days', '90', 'number', 'Job-Ablauf nach Tagen', 'jobs'],
        ['jobs_require_approval', '1', 'boolean', 'Job-Genehmigung erforderlich', 'jobs'],
        
        // News-Einstellungen
        ['news_per_page', '9', 'number', 'News pro Seite', 'news'],
        ['news_featured_limit', '3', 'number', 'Anzahl Featured News', 'news'],
        ['news_auto_publish', '0', 'boolean', 'News automatisch veröffentlichen', 'news'],
        ['news_require_approval', '1', 'boolean', 'News-Genehmigung erforderlich', 'news'],
        ['news_allow_comments', '0', 'boolean', 'Kommentare erlauben', 'news'],
        
        // Bewerbungs-Einstellungen
        ['applications_notify_admin', '1', 'boolean', 'Admin bei Bewerbungen benachrichtigen', 'applications'],
        ['applications_auto_respond', '1', 'boolean', 'Automatische Antwort bei Bewerbungen', 'applications'],
        ['applications_auto_response_subject', 'Ihre Bewerbung bei DEVI Career Solutions', 'string', 'Auto-Response Betreff', 'applications'],
        ['applications_auto_response_message', 'Vielen Dank für Ihre Bewerbung. Wir werden diese sorgfältig prüfen und uns zeitnah bei Ihnen melden.', 'string', 'Auto-Response Nachricht', 'applications'],
        
        // Rechtliche Einstellungen
        ['company_name', 'DEVI Career Solutions GmbH', 'string', 'Firmenname', 'legal'],
        ['company_registration', 'HRB 12345', 'string', 'Handelsregisternummer', 'legal'],
        ['company_tax_id', 'DE123456789', 'string', 'Steuernummer', 'legal'],
        ['company_vat_id', 'DE123456789', 'string', 'Umsatzsteuer-ID', 'legal'],
        ['company_ceo', 'Max Mustermann', 'string', 'Geschäftsführer', 'legal'],
        ['company_address', 'Musterstraße 123, 12345 Musterstadt, Deutschland', 'string', 'Firmenadresse', 'legal'],
        ['privacy_policy_url', '/privacy', 'string', 'Datenschutz-URL', 'legal'],
        ['terms_url', '/terms', 'string', 'AGB-URL', 'legal'],
        ['imprint_url', '/imprint', 'string', 'Impressum-URL', 'legal']
    ];
    
    // Bestehende Einstellungen löschen
    $connection->exec("DELETE FROM settings");
    echo "✓ Bestehende Einstellungen gelöscht\n";
    
    // Neue Einstellungen einfügen
    $stmt = $connection->prepare("
        INSERT INTO settings (setting_key, setting_value, setting_type, description, category, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, NOW(), NOW())
    ");
    
    foreach ($settings as $setting) {
        $stmt->execute([
            $setting[0], // setting_key
            $setting[1], // setting_value
            $setting[2], // setting_type
            $setting[3], // description
            $setting[4]  // category
        ]);
        echo "✓ Einstellung '{$setting[0]}' hinzugefügt\n";
    }
    
    echo "\n✅ Settings-Tabelle erfolgreich befüllt!\n";
    echo "Anzahl hinzugefügter Einstellungen: " . count($settings) . "\n";
    
} catch (Exception $e) {
    echo "❌ Fehler: " . $e->getMessage() . "\n";
}
?> 