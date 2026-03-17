<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PORT', '4306');
define('DB_PASS', '');
define('DB_NAME', 'clothing_store');

define('SITE_URL', 'http://localhost/shopping');

define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

define('ADMIN_PATH', __DIR__ . '/../admin/');
define('ADMIN_URL', SITE_URL . '/admin/');

define('ASSETS_URL', SITE_URL . '/assets/');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function old($field) {
    return isset($_SESSION['old'][$field]) ? $_SESSION['old'][$field] : '';
}

function unset_old() {
    unset($_SESSION['old']);
}
