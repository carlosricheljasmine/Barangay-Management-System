<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function is_logged_in() { return isset($_SESSION['user_id']); }
function require_login() {
    if (!is_logged_in()) { header('Location: login.php'); exit; }
}
function current_user() { return $_SESSION['full_name'] ?? 'User'; }
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['csrf_token'] ?? '';
        if (!$sent || !hash_equals($_SESSION['csrf_token'] ?? '', $sent)) {
            http_response_code(403); exit('Invalid request token. Go back and try again.');
        }
    }
}
function flash($message, $type='success') { $_SESSION['flash'] = [$message, $type]; }
function show_flash() {
    if (!empty($_SESSION['flash'])) {
        [$message,$type] = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert '.e($type).'">'.e($message).'</div>';
    }
}
