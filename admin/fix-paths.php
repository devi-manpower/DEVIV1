<?php
// Fix database.php include paths in functions.php
$content = file_get_contents(__DIR__ . '/functions.php');
$content = str_replace("require_once '../includes/database.php';", "require_once __DIR__ . '/../includes/database.php';", $content);
file_put_contents(__DIR__ . '/functions.php', $content);
echo "✅ All database.php paths fixed in functions.php\n";
?> 