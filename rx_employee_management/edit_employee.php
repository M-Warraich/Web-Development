<?php
require_once 'partials/db_connect.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$st = $conn->prepare('SELECT * FROM employees WHERE id = ?');
$st->bind_param('i', $id); $st->execute();
$emp = $st->get_result()->fetch_assoc();
$st->close();
if (!$emp) { flash('error', 'Employee not found.'); redirect('employees.php'); }

$departments = get_departments($conn);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$emp, $errors] = validate_employee($conn, $_POST, $id);
    if (!$errors) {
        $st = $conn->prepare('UPDATE employees SET name=?, email=?, phone=?, salary=?, position=?, department_id=?, joining_date=?, status=? WHERE id=?');
        $sal = (float)$emp['salary'];
        $st->bind_param('sssdsissi', $emp['name'], $emp['email'], $emp['phone'], $sal, $emp['position'], $emp['department_id'], $emp['joining_date'], $emp['status'], $id);
        $st->execute();
        $st->close();
        flash('success', 'Employee updated successfully.');
        redirect('employees.php');
    }
}
$page_title = 'Edit Employee'; $active = 'employees'; $submit_label = 'Update Employee';
include 'partials/header.php';
include 'partials/employee_form.php';
include 'partials/footer.php';
