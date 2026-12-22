<?php
require_once 'partials/db_connect.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$st = $conn->prepare('SELECT * FROM departments WHERE id = ?');
$st->bind_param('i', $id); $st->execute();
$dep = $st->get_result()->fetch_assoc(); $st->close();
if (!$dep) { flash('error', 'Department not found.'); redirect('departments.php'); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $dep['department_name'] = trim($_POST['department_name'] ?? '');
    $dep['description'] = trim($_POST['description'] ?? '');
    if (mb_strlen($dep['department_name']) < 2 || mb_strlen($dep['department_name']) > 100) $errors['department_name'] = 'Name must be 2-100 characters.';
    if (mb_strlen($dep['description']) > 1000) $errors['description'] = 'Description is too long (max 1000).';
    if (!$errors) {
        $st = $conn->prepare('SELECT id FROM departments WHERE department_name = ? AND id <> ?');
        $st->bind_param('si', $dep['department_name'], $id); $st->execute();
        if ($st->get_result()->fetch_assoc()) $errors['department_name'] = 'A department with this name already exists.';
        $st->close();
    }
    if (!$errors) {
        $st = $conn->prepare('UPDATE departments SET department_name = ?, description = ? WHERE id = ?');
        $st->bind_param('ssi', $dep['department_name'], $dep['description'], $id);
        $st->execute(); $st->close();
        flash('success', 'Department updated successfully.');
        redirect('departments.php');
    }
}
$page_title = 'Edit Department'; $active = 'departments'; $submit_label = 'Update Department';
include 'partials/header.php';
include 'partials/department_form.php';
include 'partials/footer.php';
