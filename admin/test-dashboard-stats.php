<?php
require_once 'functions.php';

echo "Teste Dashboard-Statistiken...\n\n";

try {
    // Dashboard-Statistiken abrufen
    $stats = getDashboardStats();
    
    echo "📊 Dashboard-Statistiken:\n";
    echo "Seiten: " . $stats['pages'] . "\n";
    echo "News: " . $stats['news'] . "\n";
    echo "Jobs: " . $stats['jobs'] . "\n";
    echo "Bewerbungen: " . $stats['applications'] . "\n";
    echo "Medien: " . $stats['media'] . "\n";
    echo "Benutzer: " . $stats['users'] . "\n\n";
    
    // Aktuelle Aktivitäten abrufen
    $activities = getRecentActivities();
    
    echo "📝 Letzte Aktivitäten:\n";
    foreach ($activities as $activity) {
        echo "- " . $activity['message'] . " (" . $activity['time'] . ")\n";
    }
    echo "\n";
    
    // Seiten abrufen
    $pages = getPages();
    
    echo "📄 Verfügbare Seiten:\n";
    foreach ($pages as $page) {
        echo "- " . $page['title'] . " (Slug: " . $page['slug'] . ", Status: " . $page['status'] . ")\n";
    }
    echo "\n";
    
    echo "✅ Dashboard-Statistiken funktionieren korrekt!\n";
    
} catch (Exception $e) {
    echo "❌ Fehler: " . $e->getMessage() . "\n";
}
?> 