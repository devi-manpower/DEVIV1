<?php
require_once 'functions.php';

echo "Teste alle Einstellungen...\n\n";

try {
    // Alle Einstellungen laden
    $settings = getSettings();
    
    echo "📊 Gesamtanzahl Einstellungen: " . count($settings) . "\n\n";
    
    // Einstellungen nach Kategorien gruppieren
    $categories = [
        'general' => 'Allgemein',
        'email' => 'E-Mail',
        'social' => 'Social Media',
        'system' => 'System',
        'security' => 'Sicherheit',
        'seo' => 'SEO',
        'upload' => 'Upload',
        'cache' => 'Cache',
        'backup' => 'Backup',
        'newsletter' => 'Newsletter',
        'jobs' => 'Jobs',
        'news' => 'News',
        'applications' => 'Bewerbungen',
        'legal' => 'Rechtliches'
    ];
    
    foreach ($categories as $category => $categoryName) {
        echo "📁 {$categoryName}:\n";
        
        $categorySettings = [];
        foreach ($settings as $key => $value) {
            if (strpos($key, $category) === 0 || $key === 'site_title' || $key === 'contact_email') {
                $categorySettings[$key] = $value;
            }
        }
        
        if (empty($categorySettings)) {
            echo "  - Keine Einstellungen gefunden\n";
        } else {
            foreach ($categorySettings as $key => $value) {
                $displayValue = $value;
                if (strlen($displayValue) > 50) {
                    $displayValue = substr($displayValue, 0, 50) . '...';
                }
                echo "  - {$key}: {$displayValue}\n";
            }
        }
        echo "\n";
    }
    
    // Spezielle Tests
    echo "🧪 Spezielle Tests:\n";
    
    // E-Mail-Einstellungen testen
    $emailSettings = [];
    foreach ($settings as $key => $value) {
        if (strpos($key, 'smtp_') === 0 || strpos($key, 'email') !== false) {
            $emailSettings[$key] = $value;
        }
    }
    
    if (!empty($emailSettings)) {
        echo "✅ E-Mail-Einstellungen gefunden: " . count($emailSettings) . " Einstellungen\n";
    } else {
        echo "❌ Keine E-Mail-Einstellungen gefunden\n";
    }
    
    // SMTP-Einstellungen prüfen
    if (isset($settings['smtp_host']) && !empty($settings['smtp_host'])) {
        echo "✅ SMTP Host konfiguriert: " . $settings['smtp_host'] . "\n";
    } else {
        echo "❌ SMTP Host nicht konfiguriert\n";
    }
    
    if (isset($settings['smtp_username']) && !empty($settings['smtp_username'])) {
        echo "✅ SMTP Benutzername konfiguriert: " . $settings['smtp_username'] . "\n";
    } else {
        echo "❌ SMTP Benutzername nicht konfiguriert\n";
    }
    
    // Website-Einstellungen prüfen
    if (isset($settings['site_title']) && !empty($settings['site_title'])) {
        echo "✅ Website Titel konfiguriert: " . $settings['site_title'] . "\n";
    } else {
        echo "❌ Website Titel nicht konfiguriert\n";
    }
    
    if (isset($settings['contact_email']) && !empty($settings['contact_email'])) {
        echo "✅ Kontakt E-Mail konfiguriert: " . $settings['contact_email'] . "\n";
    } else {
        echo "❌ Kontakt E-Mail nicht konfiguriert\n";
    }
    
    // Social Media prüfen
    $socialCount = 0;
    foreach (['social_facebook', 'social_linkedin', 'social_instagram', 'social_twitter'] as $socialKey) {
        if (isset($settings[$socialKey]) && !empty($settings[$socialKey])) {
            $socialCount++;
        }
    }
    
    if ($socialCount > 0) {
        echo "✅ Social Media konfiguriert: {$socialCount} Kanäle\n";
    } else {
        echo "❌ Keine Social Media konfiguriert\n";
    }
    
    echo "\n✅ Alle Einstellungen erfolgreich getestet!\n";
    
} catch (Exception $e) {
    echo "❌ Fehler: " . $e->getMessage() . "\n";
}
?> 