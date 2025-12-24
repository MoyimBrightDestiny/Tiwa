<?php
// FixIt Depot - global configuration with security measures

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Secure session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');

session_start();

// Regenerate session ID periodically for security
if (!isset($_SESSION['last_regeneration'])) {
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 300) { // 5 minutes
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

$DB_HOST = 'localhost';
$DB_NAME = 'fixit_depot';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    die('Database connection failed. Please try again later.');
}

function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin() {
    // Check if logged in and is admin
    if (!is_admin()) {
        safe_redirect('/index.php');
    }
    
    // Check session timeout (4 hours for admin)
    if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > 14400) {
        session_destroy();
        safe_redirect('/login.php');
    }
}

// Enhanced HTML escaping function
function e($str) {
    if ($str === null) return '';
    return htmlspecialchars((string)$str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

// CSRF token functions
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrf_field() {
    $token = generate_csrf_token();
    return '<input type="hidden" name="csrf_token" value="' . e($token) . '">';
}

// Input validation and sanitization
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function sanitize_string($str, $max_length = 255) {
    $str = trim($str);
    if (strlen($str) > $max_length) {
        $str = substr($str, 0, $max_length);
    }
    return $str;
}

function validate_positive_int($value) {
    return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;
}

function validate_positive_float($value) {
    return filter_var($value, FILTER_VALIDATE_FLOAT) !== false && $value > 0;
}

// Rate limiting (basic implementation)
function check_rate_limit($action, $max_attempts = 5, $time_window = 300) {
    $key = $action . '_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    
    if (!isset($_SESSION['rate_limits'])) {
        $_SESSION['rate_limits'] = [];
    }
    
    $now = time();
    if (!isset($_SESSION['rate_limits'][$key])) {
        $_SESSION['rate_limits'][$key] = ['count' => 1, 'start' => $now];
        return true;
    }
    
    $limit_data = $_SESSION['rate_limits'][$key];
    
    // Reset if time window passed
    if ($now - $limit_data['start'] > $time_window) {
        $_SESSION['rate_limits'][$key] = ['count' => 1, 'start' => $now];
        return true;
    }
    
    // Check if limit exceeded
    if ($limit_data['count'] >= $max_attempts) {
        return false;
    }
    
    // Increment counter
    $_SESSION['rate_limits'][$key]['count']++;
    return true;
}

// Secure redirect function
function safe_redirect($url, $default = '/index.php') {
    // Only allow relative URLs or URLs to the same domain
    if (filter_var($url, FILTER_VALIDATE_URL)) {
        $parsed = parse_url($url);
        $allowed_host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        if (($parsed['host'] ?? '') !== $allowed_host) {
            $url = $default;
        }
    } elseif (!preg_match('/^\/[^\s]*$/', $url)) {
        $url = $default;
    }
    
    header('Location: ' . $url);
    exit;
}
