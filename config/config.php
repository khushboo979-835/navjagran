<?php
// config/config.php
// Application-wide constants and hosting configurations
// Dynamic database environment detection (Localhost vs Hostinger Production)
$rawHost = $_SERVER['HTTP_HOST'] ?? '';
$isLocalhost = in_array(explode(':', $rawHost)[0], ['localhost', '127.0.0.1', '::1']) || php_sapi_name() === 'cli';
if ($isLocalhost) {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'navjagran_db');
    define('DB_USER', 'root');
    define('DB_PASS', '');
} else {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'u467991428_navjagran_db');
    define('DB_USER', 'u467991428_navjagran_user');
    define('DB_PASS', '8RltKhOAD>>');
}
// Auto-detect dynamic BASE_URL to work on both local and production without changes
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || 
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'navjagranfoundation.in';
$scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
$scriptDir = str_replace('\\', '/', $scriptDir);
if ($scriptDir === '.' || $scriptDir === '/' || $scriptDir === './') {
    $scriptDir = '';
}
if (substr($scriptDir, -6) === '/admin') {
    $scriptDir = substr($scriptDir, 0, -6);
} elseif ($scriptDir === 'admin' || $scriptDir === '/admin') {
    $scriptDir = '';
}
$basePath = '/' . trim($scriptDir, '/') . '/';
if ($basePath === '//') {
    $basePath = '/';
}
define('BASE_URL', $protocol . '://' . $host . $basePath);
define('ADMIN_URL', BASE_URL . 'admin/');
// Email settings (for password resets)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('FROM_EMAIL', 'noreply@navjagranfoundation.in');
define('FROM_NAME', 'Nav Jagran Foundation');
// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('REMEMBER_ME_COOKIE_NAME', 'remember_me');
define('REMEMBER_ME_EXPIRY_DAYS', 30);
// Hostinger shared environment optimizations
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'));
ini_set('session.cookie_samesite', 'Lax');
// Start session securely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Production Error Handling & Logs
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
$logsDir = dirname(__DIR__) . '/logs';
if (!is_dir($logsDir)) {
    mkdir($logsDir, 0755, true);
}
ini_set('error_log', $logsDir . '/error.log');
// Include global helper functions
require_once __DIR__ . '/helpers.php';
?>