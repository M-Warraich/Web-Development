<?php
session_start();
require_once __DIR__ . '/../config/db.php';
define('BASE', '/RX_JOB_PORTAL/');

// Escape output (XSS protection)
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect($page) { header('Location: ' . BASE . $page); exit; }

// CSRF protection
function csrf_field() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function check_csrf() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) die('Invalid request. Reload the page and try again.');
}
// Read a POST value as trimmed text
function post($k) { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ''; }

// Prepared statement helper
function query($sql, $params = []) {
    global $conn;
    $st = $conn->prepare($sql);
    if ($params) $st->bind_param(str_repeat('s', count($params)), ...$params);
    $st->execute();
    return $st;
}
