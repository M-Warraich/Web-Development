<?php
require_once 'partials/db_connect.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('departments.php'); }
csrf_check();
$id = (int)($_POST['id'] ?? 0);
$st = $conn->prepare('DELETE FROM departments WHERE id = ?');
$st->bind_param('i', $id);
$st->execute();
flash($st->affected_rows ? 'success' : 'error', $st->affected_rows ? 'Department deleted. Its employees are now unassigned.' : 'Department not found.');
$st->close();
redirect('departments.php');
