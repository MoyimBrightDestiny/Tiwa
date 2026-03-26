<?php
require_once __DIR__ . '/config.php';
if ($appEnv === 'production') {
    http_response_code(404);
    exit;
}

echo "<h1>Debug Information</h1>";
echo "<h2>PHP Information</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Current directory: " . __DIR__ . "<br>";
echo "Document root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Script name: " . $_SERVER['SCRIPT_NAME'] . "<br>";

echo "<h2>File Check</h2>";
$files = ['config.php', 'partials/header.php', 'partials/footer.php', 'assets.css', 'assets.js'];
foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    echo $file . ": " . (file_exists($path) ? "EXISTS" : "MISSING") . "<br>";
}

echo "<h2>Database Test</h2>";
try {
    require_once __DIR__ . '/config.php';
    echo "Config loaded successfully<br>";
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $count = $stmt->fetchColumn();
    echo "Database connection: OK<br>";
    echo "Users in database: " . $count . "<br>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "<br>";
}

echo "<h2>Session Info</h2>";
session_start();
echo "Session ID: " . session_id() . "<br>";
echo "Session data: ";
var_dump($_SESSION);
?>