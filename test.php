<?php
require_once __DIR__ . '/config.php';
if ($appEnv === 'production') {
    http_response_code(404);
    exit;
}

// Simple test page
echo "PHP is working!";
echo "<br>Current directory: " . __DIR__;
echo "<br>PHP version: " . phpversion();

// Test database connection
try {
    require_once __DIR__ . '/config.php';
    echo "<br>Database connection: OK";
    
    // Test if users table exists
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $count = $stmt->fetchColumn();
    echo "<br>Users in database: " . $count;
    
} catch (Exception $e) {
    echo "<br>Database error: " . $e->getMessage();
}
?>