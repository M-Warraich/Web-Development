<?php
// Include this file at the top of every protected page.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['loggedin']) || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
