<?php
require_once __DIR__ . '/config.php';
if ($appEnv === 'production') {
    http_response_code(404);
    exit;
}

echo "<h2>Login Test Tool</h2>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<h3>Testing Login...</h3>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Password: " . str_repeat('*', strlen($password)) . "<br><br>";
    
    try {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
            echo "✅ User found in database<br>";
            echo "Name: " . $user['name'] . "<br>";
            echo "Role: " . $user['role'] . "<br>";
            
            if (password_verify($password, $user['password_hash'])) {
                echo "✅ Password verification: SUCCESS<br>";
                
                // Set session variables
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['login_time'] = time();
                
                echo "✅ Session created successfully<br>";
                
                if ($user['role'] === 'admin') {
                    echo "<strong>✅ ADMIN LOGIN SUCCESSFUL!</strong><br>";
                    echo '<a href="admin/index.php" style="background:#28a745;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;">Go to Admin Dashboard</a>';
                } else {
                    echo "<strong>✅ Customer login successful!</strong><br>";
                    echo '<a href="index.php">Go to Homepage</a>';
                }
            } else {
                echo "❌ Password verification: FAILED<br>";
                echo "The password 'simen' does not match the stored hash<br>";
                
                // Show hash for debugging
                echo "<small>Stored hash: " . substr($user['password_hash'], 0, 50) . "...</small><br>";
                
                // Try creating a new hash
                $newHash = password_hash('simen', PASSWORD_DEFAULT);
                echo "<br><strong>Fix:</strong> Run the fix-admin-login.php to update password hash<br>";
            }
        } else {
            echo "❌ User not found in database<br>";
            echo "Make sure the admin user exists<br>";
        }
        
    } catch (Exception $e) {
        echo "❌ Database error: " . $e->getMessage() . "<br>";
    }
    
    echo "<hr>";
}
?>

<form method="post">
    <h3>Test Admin Login (No CSRF)</h3>
    <label>Email:</label><br>
    <input type="email" name="email" value="simen@gmail.com" style="width:300px;padding:5px;"><br><br>
    
    <label>Password:</label><br>
    <input type="password" name="password" value="simen" style="width:300px;padding:5px;"><br><br>
    
    <button type="submit" style="background:#007bff;color:white;padding:10px 20px;border:none;border-radius:5px;">Test Login</button>
</form>

<hr>
<p><strong>Troubleshooting Steps:</strong></p>
<ol>
    <li><a href="fix-admin-login.php">Run Admin Login Fix Tool</a></li>
    <li><a href="debug.php">Check Debug Information</a></li>
    <li><a href="login.php">Try Regular Login Form</a></li>
</ol>