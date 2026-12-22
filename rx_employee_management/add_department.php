<?php
require_once 'partials/db_connect.php';
require_login();

$errors = []; $dep = ['department_name' => '', 'description' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $dep['department_name'] = trim($_POST['department_name'] ?? '');
    $dep['description'] = trim($_POST['description'] ?? '');
    if (mb_strlen($dep['department_name']) < 2 || mb_strlen($dep['department_name']) > 100) $errors['department_name'] = 'Name must be 2-100 characters.';
    if (mb_strlen($dep['description']) > 1000) $errors['description'] = 'Description is too long (max 1000).';
    if (!$errors) {
        $st = $conn->prepare('SELECT id FROM departments WHERE department_name = ?');
        $st->bind_param('s', $dep['department_name']); $st->execute();
        if ($st->get_result()->fetch_assoc()) $errors['department_name'] = 'A department with this name already exists.';
        $st->close();
    }
    if (!$errors) {
        $st = $conn->prepare('INSERT INTO departments (department_name, description) VALUES (?, ?)');
        $st->bind_param('ss', $dep['department_name'], $dep['description']);
        $st->execute(); $st->close();
        flash('success', 'Department added successfully.');
        redirect('departments.php');
    }
}
$page_title = 'Add Department'; $active = 'add_department'; $submit_label = 'Save Department';
include 'partials/header.php';
include 'partials/department_form.php';
include 'partials/footer.php';
