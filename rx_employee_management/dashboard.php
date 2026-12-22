<?php
require_once 'partials/db_connect.php';
require_login();

$total  = (int)$conn->query('SELECT COUNT(*) FROM employees')->fetch_row()[0];
$active = (int)$conn->query("SELECT COUNT(*) FROM employees WHERE status='Active'")->fetch_row()[0];
$inactive = (int)$conn->query("SELECT COUNT(*) FROM employees WHERE status='Inactive'")->fetch_row()[0];
$depts  = (int)$conn->query('SELECT COUNT(*) FROM departments')->fetch_row()[0];

$q = trim($_GET['q'] ?? '');
$dept = (int)($_GET['dept'] ?? 0);
$status = $_GET['status'] ?? '';
$departments = get_departments($conn);
$employees = fetch_employees($conn, $q, $dept, $status, 10);

$page_title = 'Dashboard'; $active_page = 'dashboard'; $active = 'dashboard';
include 'partials/header.php';
?>
<div class="cards">
  <div class="stat blue"><span class="icon">&#128101;</span><div><h3><?= $total ?></h3><p>Total Employees</p></div></div>
  <div class="stat navy"><span class="icon">&#127970;</span><div><h3><?= $depts ?></h3><p>Total Departments</p></div></div>
  <div class="stat green"><span class="icon">&#9989;</span><div><h3><?= $active ?></h3><p>Active Employees</p></div></div>
  <div class="stat gray"><span class="icon">&#9940;</span><div><h3><?= $inactive ?></h3><p>Inactive Employees</p></div></div>
</div>

<div class="card">
  <div class="card-head"><h2>Recent Employees</h2><a href="add_employee.php" class="btn btn-primary">+ Add Employee</a></div>
  <?php $action = 'dashboard.php'; include 'partials/filter_bar.php'; ?>
  <?php include 'partials/employee_table.php'; ?>
  <p class="muted small">Showing up to 10 results. <a href="employees.php">View all employees &rarr;</a></p>
</div>
<?php include 'partials/footer.php'; ?>
