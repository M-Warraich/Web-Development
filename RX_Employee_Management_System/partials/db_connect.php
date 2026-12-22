<?php
if(session_status()!==PHP_SESSION_ACTIVE) session_start();
$conn=new mysqli('localhost','root','','rx_employee_management');
if($conn->connect_error) exit('Database connection failed. Start MySQL and import database.sql.');
$conn->set_charset('utf8mb4');
function e($v){return htmlspecialchars((string)($v??''),ENT_QUOTES,'UTF-8');}
function admin_only(){if(empty($_SESSION['admin_id'])){header('Location: login.php');exit;}}
function token(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function check_token(){if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(403);exit('Invalid request token');}}
function go($url){header('Location: '.$url);exit;}
