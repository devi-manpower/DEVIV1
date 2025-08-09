<?php
// Check if all translation keys used in coaching.php and relocation.php are defined in functions.php

// Get all translation keys from functions.php
require_once 'includes/functions.php';

// Get all defined keys from both German and Vietnamese arrays
$defined_keys_de = array_keys($translations['de']);
$defined_keys_vi = array_keys($translations['vi']);
$defined_keys = array_merge($defined_keys_de, $defined_keys_vi);

// Keys used in coaching.php (from our earlier grep search)
$coaching_keys = [
    'service-5-title', 'service-5-meta-desc', 'service-5-badge', 'service-5-subtitle', 
    'service-5-description', 'service-5-cta-primary', 'service-5-cta-secondary', 
    'service-5-hero-alt', 'service-5-stat-1-label', 'service-5-stat-2-label', 
    'service-5-stat-3-label', 'service-5-stat-4-label', 'service-5-features-title', 
    'service-5-features-subtitle', 'service-5-feature-1-title', 'service-5-feature-1-desc', 
    'service-5-feature-2-title', 'service-5-feature-2-desc', 'service-5-feature-3-title', 
    'service-5-feature-3-desc', 'service-5-feature-4-title', 'service-5-feature-4-desc', 
    'service-5-process-title', 'service-5-process-subtitle', 'service-5-step-1-title', 
    'service-5-step-1-desc', 'service-5-step-2-title', 'service-5-step-2-desc', 
    'service-5-step-3-title', 'service-5-step-3-desc', 'service-5-vietnam-badge', 
    'service-5-vietnam-title', 'service-5-vietnam-subtitle', 'service-5-vietnam-description', 
    'service-5-vietnam-1-title', 'service-5-vietnam-1-desc', 'service-5-vietnam-2-title', 
    'service-5-vietnam-2-desc', 'service-5-vietnam-3-title', 'service-5-vietnam-3-desc', 
    'service-5-vietnam-4-title', 'service-5-vietnam-4-desc', 'service-5-vietnam-5-title', 
    'service-5-vietnam-5-desc', 'service-5-vietnam-6-title', 'service-5-vietnam-6-desc', 
    'service-5-cta-title', 'service-5-cta-desc', 'service-5-cta-contact', 'service-5-cta-jobs'
];

// Keys used in relocation.php
$relocation_keys = [
    'service-6-title', 'service-6-meta-desc', 'service-6-badge', 'service-6-subtitle', 
    'service-6-description', 'service-6-cta-primary', 'service-6-cta-secondary', 
    'service-6-hero-alt', 'service-6-stat-1-label', 'service-6-stat-2-label', 
    'service-6-stat-3-label', 'service-6-stat-4-label', 'service-6-features-title', 
    'service-6-features-subtitle', 'service-6-feature-1-title', 'service-6-feature-1-desc', 
    'service-6-feature-2-title', 'service-6-feature-2-desc', 'service-6-feature-3-title', 
    'service-6-feature-3-desc', 'service-6-feature-4-title', 'service-6-feature-4-desc', 
    'service-6-process-title', 'service-6-process-subtitle', 'service-6-step-1-title', 
    'service-6-step-1-desc', 'service-6-step-2-title', 'service-6-step-2-desc', 
    'service-6-step-3-title', 'service-6-step-3-desc', 'service-6-step-4-title', 
    'service-6-step-4-desc', 'service-6-cta-title', 'service-6-cta-desc', 
    'service-6-cta-contact', 'service-6-cta-jobs'
];

echo "Checking coaching.php translations...\n";
$missing_coaching = [];
foreach ($coaching_keys as $key) {
    if (!in_array($key, $defined_keys)) {
        $missing_coaching[] = $key;
    }
}

if (empty($missing_coaching)) {
    echo "✓ All coaching.php translation keys are defined\n";
} else {
    echo "✗ Missing coaching.php translation keys:\n";
    foreach ($missing_coaching as $key) {
        echo "  - $key\n";
    }
}

echo "\nChecking relocation.php translations...\n";
$missing_relocation = [];
foreach ($relocation_keys as $key) {
    if (!in_array($key, $defined_keys)) {
        $missing_relocation[] = $key;
    }
}

if (empty($missing_relocation)) {
    echo "✓ All relocation.php translation keys are defined\n";
} else {
    echo "✗ Missing relocation.php translation keys:\n";
    foreach ($missing_relocation as $key) {
        echo "  - $key\n";
    }
}

echo "\nSummary:\n";
echo "Total coaching keys: " . count($coaching_keys) . "\n";
echo "Total relocation keys: " . count($relocation_keys) . "\n";
echo "Total defined German keys: " . count($defined_keys_de) . "\n";
echo "Total defined Vietnamese keys: " . count($defined_keys_vi) . "\n";
echo "Total unique defined keys: " . count(array_unique($defined_keys)) . "\n";
?> 