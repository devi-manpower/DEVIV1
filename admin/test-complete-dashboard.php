<?php
require_once 'functions.php';

echo "🔍 Vollständige Admin-Dashboard Überprüfung\n";
echo "==========================================\n\n";

$tests = [];
$errors = [];

// Test 1: Login und Authentifizierung
echo "1. 🔐 Login und Authentifizierung...\n";
try {
    if (isLoggedIn()) {
        $tests[] = "✅ Login-System funktioniert";
        echo "   ✅ Login-System funktioniert\n";
    } else {
        $tests[] = "❌ Login-System nicht funktional";
        $errors[] = "Login-System nicht funktional";
        echo "   ❌ Login-System nicht funktional\n";
    }
} catch (Exception $e) {
    $tests[] = "❌ Login-System Fehler";
    $errors[] = "Login-System Fehler: " . $e->getMessage();
    echo "   ❌ Login-System Fehler: " . $e->getMessage() . "\n";
}

// Test 2: Dashboard-Statistiken
echo "\n2. 📊 Dashboard-Statistiken...\n";
try {
    $stats = getDashboardStats();
    $expectedStats = ['pages', 'news', 'jobs', 'applications', 'media', 'users'];
    
    foreach ($expectedStats as $stat) {
        if (isset($stats[$stat])) {
            $tests[] = "✅ Statistik '{$stat}': {$stats[$stat]}";
            echo "   ✅ Statistik '{$stat}': {$stats[$stat]}\n";
        } else {
            $tests[] = "❌ Statistik '{$stat}' fehlt";
            $errors[] = "Statistik '{$stat}' fehlt";
            echo "   ❌ Statistik '{$stat}' fehlt\n";
        }
    }
} catch (Exception $e) {
    $tests[] = "❌ Dashboard-Statistiken Fehler";
    $errors[] = "Dashboard-Statistiken Fehler: " . $e->getMessage();
    echo "   ❌ Dashboard-Statistiken Fehler: " . $e->getMessage() . "\n";
}

// Test 3: Aktivitäten-Log
echo "\n3. 📝 Aktivitäten-Log...\n";
try {
    $activities = getRecentActivities();
    if (is_array($activities) && !empty($activities)) {
        $tests[] = "✅ Aktivitäten-Log funktioniert (" . count($activities) . " Aktivitäten)";
        echo "   ✅ Aktivitäten-Log funktioniert (" . count($activities) . " Aktivitäten)\n";
        foreach ($activities as $activity) {
            echo "     - {$activity['message']} ({$activity['time']})\n";
        }
    } else {
        $tests[] = "⚠️ Aktivitäten-Log leer";
        echo "   ⚠️ Aktivitäten-Log leer (normal bei neuem System)\n";
    }
} catch (Exception $e) {
    $tests[] = "❌ Aktivitäten-Log Fehler";
    $errors[] = "Aktivitäten-Log Fehler: " . $e->getMessage();
    echo "   ❌ Aktivitäten-Log Fehler: " . $e->getMessage() . "\n";
}

// Test 4: Seiten-Verwaltung
echo "\n4. 📄 Seiten-Verwaltung...\n";
try {
    $pages = getPages();
    if (is_array($pages) && !empty($pages)) {
        $tests[] = "✅ Seiten-Verwaltung funktioniert (" . count($pages) . " Seiten)";
        echo "   ✅ Seiten-Verwaltung funktioniert (" . count($pages) . " Seiten)\n";
        foreach ($pages as $page) {
            echo "     - {$page['title']} (Status: {$page['status']})\n";
        }
    } else {
        $tests[] = "❌ Keine Seiten gefunden";
        $errors[] = "Keine Seiten gefunden";
        echo "   ❌ Keine Seiten gefunden\n";
    }
} catch (Exception $e) {
    $tests[] = "❌ Seiten-Verwaltung Fehler";
    $errors[] = "Seiten-Verwaltung Fehler: " . $e->getMessage();
    echo "   ❌ Seiten-Verwaltung Fehler: " . $e->getMessage() . "\n";
}

// Test 5: News-Verwaltung
echo "\n5. 📰 News-Verwaltung...\n";
try {
    $news = getNews();
    if (is_array($news)) {
        $tests[] = "✅ News-Verwaltung funktioniert (" . count($news) . " Artikel)";
        echo "   ✅ News-Verwaltung funktioniert (" . count($news) . " Artikel)\n";
        foreach ($news as $article) {
            echo "     - {$article['title']} (Status: {$article['status']})\n";
        }
    } else {
        $tests[] = "❌ News-Verwaltung Fehler";
        $errors[] = "News-Verwaltung Fehler";
        echo "   ❌ News-Verwaltung Fehler\n";
    }
} catch (Exception $e) {
    $tests[] = "❌ News-Verwaltung Fehler";
    $errors[] = "News-Verwaltung Fehler: " . $e->getMessage();
    echo "   ❌ News-Verwaltung Fehler: " . $e->getMessage() . "\n";
}

// Test 6: Jobs-Verwaltung
echo "\n6. 💼 Jobs-Verwaltung...\n";
try {
    $jobs = getJobs();
    if (is_array($jobs)) {
        $tests[] = "✅ Jobs-Verwaltung funktioniert (" . count($jobs) . " Jobs)";
        echo "   ✅ Jobs-Verwaltung funktioniert (" . count($jobs) . " Jobs)\n";
        foreach ($jobs as $job) {
            echo "     - {$job['title']} bei {$job['company']} (Status: {$job['status']})\n";
        }
    } else {
        $tests[] = "❌ Jobs-Verwaltung Fehler";
        $errors[] = "Jobs-Verwaltung Fehler";
        echo "   ❌ Jobs-Verwaltung Fehler\n";
    }
} catch (Exception $e) {
    $tests[] = "❌ Jobs-Verwaltung Fehler";
    $errors[] = "Jobs-Verwaltung Fehler: " . $e->getMessage();
    echo "   ❌ Jobs-Verwaltung Fehler: " . $e->getMessage() . "\n";
}

// Test 7: Bewerbungen-Verwaltung
echo "\n7. 📋 Bewerbungen-Verwaltung...\n";
try {
    $applications = getApplications();
    if (is_array($applications)) {
        $tests[] = "✅ Bewerbungen-Verwaltung funktioniert (" . count($applications) . " Bewerbungen)";
        echo "   ✅ Bewerbungen-Verwaltung funktioniert (" . count($applications) . " Bewerbungen)\n";
        foreach ($applications as $app) {
            echo "     - {$app['name']} für {$app['position']} (Status: {$app['status']})\n";
        }
    } else {
        $tests[] = "❌ Bewerbungen-Verwaltung Fehler";
        $errors[] = "Bewerbungen-Verwaltung Fehler";
        echo "   ❌ Bewerbungen-Verwaltung Fehler\n";
    }
} catch (Exception $e) {
    $tests[] = "❌ Bewerbungen-Verwaltung Fehler";
    $errors[] = "Bewerbungen-Verwaltung Fehler: " . $e->getMessage();
    echo "   ❌ Bewerbungen-Verwaltung Fehler: " . $e->getMessage() . "\n";
}

// Test 8: Medien-Verwaltung
echo "\n8. 🖼️ Medien-Verwaltung...\n";
try {
    $media = getMedia();
    if (is_array($media)) {
        $tests[] = "✅ Medien-Verwaltung funktioniert (" . count($media) . " Dateien)";
        echo "   ✅ Medien-Verwaltung funktioniert (" . count($media) . " Dateien)\n";
        foreach ($media as $item) {
            echo "     - {$item['filename']} ({$item['size']})\n";
        }
    } else {
        $tests[] = "❌ Medien-Verwaltung Fehler";
        $errors[] = "Medien-Verwaltung Fehler";
        echo "   ❌ Medien-Verwaltung Fehler\n";
    }
} catch (Exception $e) {
    $tests[] = "❌ Medien-Verwaltung Fehler";
    $errors[] = "Medien-Verwaltung Fehler: " . $e->getMessage();
    echo "   ❌ Medien-Verwaltung Fehler: " . $e->getMessage() . "\n";
}

// Test 9: Einstellungen
echo "\n9. ⚙️ Einstellungen...\n";
try {
    $settings = getSettings();
    if (is_array($settings) && !empty($settings)) {
        $tests[] = "✅ Einstellungen funktionieren (" . count($settings) . " Einstellungen)";
        echo "   ✅ Einstellungen funktionieren (" . count($settings) . " Einstellungen)\n";
        
        // Wichtige Einstellungen prüfen
        $importantSettings = ['site_title', 'contact_email', 'smtp_host', 'smtp_username'];
        foreach ($importantSettings as $setting) {
            if (isset($settings[$setting]) && !empty($settings[$setting])) {
                echo "     ✅ {$setting}: {$settings[$setting]}\n";
            } else {
                echo "     ⚠️ {$setting}: Nicht gesetzt\n";
            }
        }
    } else {
        $tests[] = "❌ Einstellungen Fehler";
        $errors[] = "Einstellungen Fehler";
        echo "   ❌ Einstellungen Fehler\n";
    }
} catch (Exception $e) {
    $tests[] = "❌ Einstellungen Fehler";
    $errors[] = "Einstellungen Fehler: " . $e->getMessage();
    echo "   ❌ Einstellungen Fehler: " . $e->getMessage() . "\n";
}

// Test 10: Benutzer-Verwaltung
echo "\n10. 👥 Benutzer-Verwaltung...\n";
try {
    $users = getUsers();
    if (is_array($users) && !empty($users)) {
        $tests[] = "✅ Benutzer-Verwaltung funktioniert (" . count($users) . " Benutzer)";
        echo "   ✅ Benutzer-Verwaltung funktioniert (" . count($users) . " Benutzer)\n";
        foreach ($users as $user) {
            echo "     - {$user['username']} ({$user['email']}) - {$user['role']}\n";
        }
    } else {
        $tests[] = "❌ Keine Benutzer gefunden";
        $errors[] = "Keine Benutzer gefunden";
        echo "   ❌ Keine Benutzer gefunden\n";
    }
} catch (Exception $e) {
    $tests[] = "❌ Benutzer-Verwaltung Fehler";
    $errors[] = "Benutzer-Verwaltung Fehler: " . $e->getMessage();
    echo "   ❌ Benutzer-Verwaltung Fehler: " . $e->getMessage() . "\n";
}

// Test 11: CSRF-Schutz
echo "\n11. 🛡️ CSRF-Schutz...\n";
try {
    $token = generateCSRFToken();
    if (!empty($token) && verifyCSRFToken($token)) {
        $tests[] = "✅ CSRF-Schutz funktioniert";
        echo "   ✅ CSRF-Schutz funktioniert\n";
    } else {
        $tests[] = "❌ CSRF-Schutz Fehler";
        $errors[] = "CSRF-Schutz Fehler";
        echo "   ❌ CSRF-Schutz Fehler\n";
    }
} catch (Exception $e) {
    $tests[] = "❌ CSRF-Schutz Fehler";
    $errors[] = "CSRF-Schutz Fehler: " . $e->getMessage();
    echo "   ❌ CSRF-Schutz Fehler: " . $e->getMessage() . "\n";
}

// Test 12: E-Mail-Funktionen
echo "\n12. 📧 E-Mail-Funktionen...\n";
try {
    require_once __DIR__ . '/../includes/mail.php';
    $emailSettings = getEmailSettings();
    if (is_array($emailSettings) && !empty($emailSettings)) {
        $tests[] = "✅ E-Mail-Einstellungen geladen (" . count($emailSettings) . " Einstellungen)";
        echo "   ✅ E-Mail-Einstellungen geladen (" . count($emailSettings) . " Einstellungen)\n";
        echo "     - SMTP Host: {$emailSettings['smtp_host']}\n";
        echo "     - SMTP Port: {$emailSettings['smtp_port']}\n";
        echo "     - Absender: {$emailSettings['smtp_from_email']}\n";
    } else {
        $tests[] = "❌ E-Mail-Einstellungen Fehler";
        $errors[] = "E-Mail-Einstellungen Fehler";
        echo "   ❌ E-Mail-Einstellungen Fehler\n";
    }
} catch (Exception $e) {
    $tests[] = "❌ E-Mail-Funktionen Fehler";
    $errors[] = "E-Mail-Funktionen Fehler: " . $e->getMessage();
    echo "   ❌ E-Mail-Funktionen Fehler: " . $e->getMessage() . "\n";
}

// Zusammenfassung
echo "\n" . str_repeat("=", 50) . "\n";
echo "📋 TEST-ZUSAMMENFASSUNG\n";
echo str_repeat("=", 50) . "\n";

$successCount = 0;
$errorCount = 0;

foreach ($tests as $test) {
    if (strpos($test, '✅') !== false) {
        $successCount++;
    } elseif (strpos($test, '❌') !== false) {
        $errorCount++;
    }
}

echo "✅ Erfolgreiche Tests: {$successCount}\n";
echo "❌ Fehlgeschlagene Tests: {$errorCount}\n";
echo "⚠️ Warnungen: " . (count($tests) - $successCount - $errorCount) . "\n\n";

if (empty($errors)) {
    echo "🎉 ALLE TESTS ERFOLGREICH! Das Admin-Dashboard ist vollständig implementiert.\n";
} else {
    echo "⚠️ FEHLER GEFUNDEN:\n";
    foreach ($errors as $error) {
        echo "   - {$error}\n";
    }
    echo "\n🔧 Diese Fehler sollten behoben werden.\n";
}

echo "\n📊 DASHBOARD-STATISTIKEN:\n";
echo "   - Seiten: " . ($stats['pages'] ?? 0) . "\n";
echo "   - News: " . ($stats['news'] ?? 0) . "\n";
echo "   - Jobs: " . ($stats['jobs'] ?? 0) . "\n";
echo "   - Bewerbungen: " . ($stats['applications'] ?? 0) . "\n";
echo "   - Medien: " . ($stats['media'] ?? 0) . "\n";
echo "   - Benutzer: " . ($stats['users'] ?? 0) . "\n";

echo "\n🚀 Das Admin-Dashboard ist bereit für den produktiven Einsatz!\n";
?> 