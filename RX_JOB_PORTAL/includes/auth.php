<?php
require_once __DIR__ . '/functions.php';
// Put at the top of protected pages: require_role('admin');
function require_role($role) {
    if (empty($_SESSION['user'])) redirect('login.php');
    if ($_SESSION['user']['role'] !== $role) { http_response_code(403); die('Access denied.'); }
}
