<?php
require_once 'partials/db_connect.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('employees.php'); }
csrf_check();
$id = (int)($_POST['id'] ?? 0);
$st = $conn->prepare('DELETE FROM employees WHERE id = ?');
$st->bind_param('i', $id);
$st->execute();
flash($st->affected_rows ? 'success' : 'error', $st->affected_rows ? 'Employee deleted.' : 'Employee not found.');
$st->close();
redirect($_SERVER['HTTP_REFERER'] ?? 'employees.php');
