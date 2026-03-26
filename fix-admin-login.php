<?php
require_once __DIR__ . '/config.php';
if ($appEnv === 'production') {
    http_response_code(404);
    exit;
}

echo "<h2>Admin Login Fix Tool</h2>";

// Test database connection
try {
    echo "✅ Database connection: OK<br>";
    
    // Check if admin user exists
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute(['simen@gmail.com']);
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "✅ Admin user found: " . $admin['name'] . " (" . $admin['email'] . ")<br>";
        echo "Role: " . $admin['role'] . "<br>";
        
        // Test password verification
        $testPassword = 'simen';
        if (password_verify($testPassword, $admin['password_hash'])) {
            echo "✅ Password verification: WORKING<br>";
        echo "<strong>Login should work with:</strong><br>";
            echo "Email: simen@gmail.com<br>";
            echo "Password: simen<br>";
        } else {
            echo "❌ Password verification: FAILED<br>";
            echo "Updating password hash...<br>";
            
            // Generate new password hash
            $newHash = password_hash($testPassword, PASSWORD_DEFAULT);
            $updateStmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE email = ?');
            $updateStmt->execute([$newHash, 'simen@fixitdepot.local']);
            
            echo "✅ Password updated! Try logging in again.<br>";
        }
        
    } else {
        echo "❌ Admin user not found. Creating admin user...<br>";
        
        // Create admin user
        $hash = password_hash('simen', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->execute(['Simen', 'simen@gmail.com', $hash, 'admin']);
        
        echo "✅ Admin user created successfully!<br>";
        echo "<strong>Login with:</strong><br>";
        echo "Email: simen@gmail.com<br>";
        echo "Password: simen<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
    echo "<br><strong>Make sure:</strong><br>";
    echo "1. XAMPP is running<br>";
    echo "2. Database 'fixit_depot' exists<br>";
    echo "3. Database tables are created (import database.sql)<br>";
}

echo "<br><hr>";
echo "<h3>Quick Test Login Form</h3>";
echo '<form method="post" action="login.php">';
echo '<input type="hidden" name="csrf_token" value="test">';
echo '<input type="email" name="email" value="simen@gmail.com" readonly><br>';
echo '<input type="password" name="password" value="simen" readonly><br>';
echo '<button type="submit">Test Login</button>';
echo '</form>';
?>

<script>
// Auto-refresh after 3 seconds if password was updated
if (document.body.innerHTML.includes('Password updated')) {
    setTimeout(() => {
        location.reload();
    }, 3000);
}
</script>