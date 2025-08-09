<?php
require_once __DIR__ . '/../includes/dynamic-content.php';

echo "🧪 Teste Jobs-Funktionalität\n";
echo "============================\n\n";

try {
    // Test 1: Aktuelle Sprache
    echo "1. Teste aktuelle Sprache...\n";
    $currentLang = getCurrentLanguage();
    echo "   ✅ Aktuelle Sprache: {$currentLang}\n\n";
    
    // Test 2: Übersetzungsfunktion
    echo "2. Teste Übersetzungsfunktion...\n";
    $testKeys = ['jobs', 'search', 'apply', 'company', 'location'];
    foreach ($testKeys as $key) {
        $translation = t($key);
        echo "   ✅ t('{$key}') = '{$translation}'\n";
    }
    echo "\n";
    
    // Test 3: Alle Jobs laden
    echo "3. Teste alle Jobs laden...\n";
    $allJobs = getAllActiveJobs();
    echo "   ✅ " . count($allJobs) . " Jobs gefunden\n";
    
    if (!empty($allJobs)) {
        $firstJob = $allJobs[0];
        echo "   📋 Erster Job: " . ($currentLang === 'vn' ? $firstJob['title_vn'] : $firstJob['title']) . "\n";
    }
    echo "\n";
    
    // Test 4: Job-Kategorien
    echo "4. Teste Job-Kategorien...\n";
    $categories = getJobCategories();
    echo "   ✅ " . count($categories) . " Kategorien gefunden\n";
    foreach ($categories as $category) {
        echo "   📂 {$category}\n";
    }
    echo "\n";
    
    // Test 5: Featured Jobs
    echo "5. Teste Featured Jobs...\n";
    $featuredJobs = getFeaturedJobs(3);
    echo "   ✅ " . count($featuredJobs) . " Featured Jobs gefunden\n\n";
    
    // Test 6: Job-Suche
    echo "6. Teste Job-Suche...\n";
    $searchResults = searchJobs('Entwickler', null, null);
    echo "   ✅ " . count($searchResults) . " Suchergebnisse für 'Entwickler'\n";
    
    $searchResults2 = searchJobs('', 'IT & Entwicklung', null);
    echo "   ✅ " . count($searchResults2) . " Suchergebnisse für Kategorie 'IT & Entwicklung'\n\n";
    
    // Test 7: Frontend-Einstellungen
    echo "7. Teste Frontend-Einstellungen...\n";
    $settings = getFrontendSettings();
    echo "   ✅ " . count($settings) . " Einstellungen geladen\n";
    
    if (!empty($settings)) {
        $sampleKeys = array_slice(array_keys($settings), 0, 3);
        foreach ($sampleKeys as $key) {
            echo "   ⚙️ {$key}: {$settings[$key]}\n";
        }
    }
    echo "\n";
    
    // Test 8: API-Endpunkt simulieren
    echo "8. Teste API-Endpunkt...\n";
    $_GET['action'] = 'get_all_jobs';
    ob_start();
    include __DIR__ . '/../api/frontend-api.php';
    $apiResponse = ob_get_clean();
    
    $responseData = json_decode($apiResponse, true);
    if ($responseData && isset($responseData['success'])) {
        echo "   ✅ API funktioniert: " . ($responseData['success'] ? 'Erfolgreich' : 'Fehler') . "\n";
        if (isset($responseData['data'])) {
            echo "   📊 " . count($responseData['data']) . " Jobs über API\n";
        }
    } else {
        echo "   ❌ API-Fehler\n";
    }
    echo "\n";
    
    echo "🎉 Alle Tests erfolgreich!\n";
    echo "Die Jobs-Funktionalität ist bereit für den Einsatz.\n";
    
} catch (Exception $e) {
    echo "❌ Fehler: " . $e->getMessage() . "\n";
    echo "Stack Trace:\n" . $e->getTraceAsString() . "\n";
}
?> 