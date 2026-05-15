<?php
if (!defined('BASE_PATH')) {
    define('BASE_PATH', __DIR__);
    
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    if ($basePath === '' || $basePath === '/') {
        $basePath = '';
    }
    define('BASE_URL', $protocol . $host . $basePath);
    define('ASSETS_URL', BASE_URL . '/assets/');
    define('UPLOAD_URL', BASE_URL . '/uploads/');
    define('DEFAULT_IMAGE', 'default.jpg');
}

function redirect($path) {
    header("Location: " . BASE_URL . $path);
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_id']);
}

function authUser() {
    return $_SESSION['user'] ?? null;
}

function adminAuth() {
    return $_SESSION['admin'] ?? null;
}

function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function formatPrice($price) {
    return number_format($price, 2) . ' DH';
}
