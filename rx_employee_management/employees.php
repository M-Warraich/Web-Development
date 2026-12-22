<?php
require_once 'partials/db_connect.php';
require_login();

$q = trim($_GET['q'] ?? '');
$dept = (int)($_GET['dept'] ?? 0);
$status = $_GET['status'] ?? '';
$departments = get_departments($conn);
$employees = fetch_employees($conn, $q, $dept, $status);

$page_title = 'Employees'; $active = 'employees';
include 'partials/header.php';
?>
<div class="card">
  <div class="card-head"><h2>All Employees (<?= count($employees) ?>)</h2><a href="add_employee.php" class="btn btn-primary">+ Add Employee</a></div>
  <?php $action = 'employees.php'; include 'partials/filter_bar.php'; ?>
  <?php include 'partials/employee_table.php'; ?>
</div>
<?php include 'partials/footer.php'; ?>
