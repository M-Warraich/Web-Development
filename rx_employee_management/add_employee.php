<?php
require_once 'partials/db_connect.php';
require_login();

$departments = get_departments($conn);
$errors = [];
$emp = ['name'=>'','email'=>'','phone'=>'','salary'=>'','position'=>'','department_id'=>'',
        'joining_date'=>date('Y-m-d'),'status'=>'Active'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$emp, $errors] = validate_employee($conn, $_POST, 0);
    if (!$errors) {
        $st = $conn->prepare('INSERT INTO employees (name,email,phone,salary,position,department_id,joining_date,status) VALUES (?,?,?,?,?,?,?,?)');
        $sal = (float)$emp['salary'];
        $st->bind_param('sssdsiss', $emp['name'], $emp['email'], $emp['phone'], $sal, $emp['position'], $emp['department_id'], $emp['joining_date'], $emp['status']);
        $st->execute();
        $st->close();
        flash('success', 'Employee added successfully.');
        redirect('employees.php');
    }
}
$page_title = 'Add Employee'; $active = 'add_employee'; $submit_label = 'Save Employee';
include 'partials/header.php';
include 'partials/employee_form.php';
include 'partials/footer.php';
