<?php
require_once __DIR__ . '/../includes/mail.php';

echo "Teste E-Mail-Funktionen...\n\n";

try {
    // E-Mail-Einstellungen laden
    $emailSettings = getEmailSettings();
    
    echo "📧 E-Mail-Einstellungen:\n";
    echo "SMTP Host: " . ($emailSettings['smtp_host'] ?? 'Nicht gesetzt') . "\n";
    echo "SMTP Port: " . ($emailSettings['smtp_port'] ?? 'Nicht gesetzt') . "\n";
    echo "SMTP Benutzer: " . ($emailSettings['smtp_username'] ?? 'Nicht gesetzt') . "\n";
    echo "Absender E-Mail: " . ($emailSettings['smtp_from_email'] ?? 'Nicht gesetzt') . "\n";
    echo "Admin E-Mail: " . ($emailSettings['admin_email'] ?? 'Nicht gesetzt') . "\n\n";
    
    // E-Mail-Test durchführen
    echo "🧪 Führe E-Mail-Test durch...\n";
    $testResult = testEmailSettings();
    
    if ($testResult['success']) {
        echo "✅ " . $testResult['message'] . "\n";
    } else {
        echo "❌ " . $testResult['message'] . "\n";
    }
    
    echo "\n";
    
    // Verfügbare E-Mail-Funktionen anzeigen
    echo "📋 Verfügbare E-Mail-Funktionen:\n";
    echo "- sendEmail() - Allgemeine E-Mail senden\n";
    echo "- sendApplicationConfirmation() - Bewerbungs-Bestätigung\n";
    echo "- sendApplicationNotification() - Admin-Benachrichtigung bei Bewerbung\n";
    echo "- sendNewsletterConfirmation() - Newsletter-Bestätigung\n";
    echo "- sendContactForm() - Kontaktformular-E-Mail\n";
    echo "- testEmailSettings() - E-Mail-Einstellungen testen\n";
    
    echo "\n✅ E-Mail-Funktionen sind bereit!\n";
    
} catch (Exception $e) {
    echo "❌ Fehler: " . $e->getMessage() . "\n";
}
?> 