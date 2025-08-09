<?php
require_once 'functions.php';

// Require login
requireLogin();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'save_settings':
                saveSettings($_POST);
                break;
            case 'test_email':
                require_once __DIR__ . '/../includes/mail.php';
                $testResult = testEmailSettings();
                if ($testResult['success']) {
                    showNotification('E-Mail-Test erfolgreich gesendet', 'success');
                } else {
                    showNotification('E-Mail-Test fehlgeschlagen: ' . $testResult['message'], 'error');
                }
                break;
        }
    }
}

// Get current settings
$settings = getSettings();

// Group settings by category
$settingsByCategory = [];
foreach ($settings as $key => $value) {
    $category = 'general'; // Default category
    // You could load the category from database if needed
    $settingsByCategory[$category][$key] = $value;
}

$notification = getNotification();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Einstellungen - DEVI CMS</title>
    <link rel="stylesheet" href="blue-green-theme.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <!-- Header -->
        <header class="admin-header">
            <div class="header-content">
                <h1><i class="fas fa-cog"></i> Einstellungen</h1>
                <nav class="admin-nav">
                    <a href="index.php"><i class="fas fa-arrow-left"></i> Zurück zum Dashboard</a>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="admin-main">
            <?php if ($notification): ?>
            <div class="notification notification-<?php echo $notification['type']; ?>">
                <?php echo $notification['message']; ?>
            </div>
            <?php endif; ?>

            <!-- Settings Form -->
            <div class="settings-container">
                <form method="POST" class="settings-form">
                    <input type="hidden" name="action" value="save_settings">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                    <!-- General Settings -->
                    <div class="settings-section">
                        <h2><i class="fas fa-globe"></i> Allgemeine Einstellungen</h2>
                        <div class="form-group">
                            <label for="site_title">Website Titel</label>
                            <input type="text" id="site_title" name="site_title" 
                                   value="<?php echo htmlspecialchars($settings['site_title'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="site_description">Website Beschreibung</label>
                            <textarea id="site_description" name="site_description" rows="3"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="contact_email">Kontakt E-Mail</label>
                            <input type="email" id="contact_email" name="contact_email" 
                                   value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="contact_phone">Kontakt Telefon</label>
                            <input type="text" id="contact_phone" name="contact_phone" 
                                   value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Email Settings -->
                    <div class="settings-section">
                        <h2><i class="fas fa-envelope"></i> E-Mail-Einstellungen</h2>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="smtp_host">SMTP Host</label>
                                <input type="text" id="smtp_host" name="smtp_host" 
                                       value="<?php echo htmlspecialchars($settings['smtp_host'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="smtp_port">SMTP Port</label>
                                <input type="number" id="smtp_port" name="smtp_port" 
                                       value="<?php echo htmlspecialchars($settings['smtp_port'] ?? '465'); ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="smtp_username">SMTP Benutzername</label>
                                <input type="text" id="smtp_username" name="smtp_username" 
                                       value="<?php echo htmlspecialchars($settings['smtp_username'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="smtp_password">SMTP Passwort</label>
                                <input type="password" id="smtp_password" name="smtp_password" 
                                       value="<?php echo htmlspecialchars($settings['smtp_password'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="smtp_secure" value="1" 
                                       <?php echo ($settings['smtp_secure'] ?? '0') == '1' ? 'checked' : ''; ?>>
                                SSL/TLS aktivieren
                            </label>
                        </div>
                        <div class="form-group">
                            <button type="submit" name="action" value="test_email" class="btn btn-secondary">
                                <i class="fas fa-paper-plane"></i> E-Mail-Test senden
                            </button>
                        </div>
                    </div>

                    <!-- Social Media Settings -->
                    <div class="settings-section">
                        <h2><i class="fas fa-share-alt"></i> Social Media</h2>
                        <div class="form-group">
                            <label for="social_facebook">Facebook URL</label>
                            <input type="url" id="social_facebook" name="social_facebook" 
                                   value="<?php echo htmlspecialchars($settings['social_facebook'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="social_linkedin">LinkedIn URL</label>
                            <input type="url" id="social_linkedin" name="social_linkedin" 
                                   value="<?php echo htmlspecialchars($settings['social_linkedin'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="social_instagram">Instagram URL</label>
                            <input type="url" id="social_instagram" name="social_instagram" 
                                   value="<?php echo htmlspecialchars($settings['social_instagram'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- System Settings -->
                    <div class="settings-section">
                        <h2><i class="fas fa-cogs"></i> System-Einstellungen</h2>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="items_per_page">Einträge pro Seite</label>
                                <input type="number" id="items_per_page" name="items_per_page" 
                                       value="<?php echo htmlspecialchars($settings['items_per_page'] ?? '10'); ?>">
                            </div>
                            <div class="form-group">
                                <label for="session_timeout">Session Timeout (Sekunden)</label>
                                <input type="number" id="session_timeout" name="session_timeout" 
                                       value="<?php echo htmlspecialchars($settings['session_timeout'] ?? '3600'); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="maintenance_mode" value="1" 
                                       <?php echo ($settings['maintenance_mode'] ?? '0') == '1' ? 'checked' : ''; ?>>
                                Wartungsmodus aktivieren
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="debug_mode" value="1" 
                                       <?php echo ($settings['debug_mode'] ?? '0') == '1' ? 'checked' : ''; ?>>
                                Debug-Modus aktivieren
                            </label>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Einstellungen speichern
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Abbrechen
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script src="admin.js"></script>
</body>
</html> 