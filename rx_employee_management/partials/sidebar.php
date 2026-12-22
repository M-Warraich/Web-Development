<?php $active = $active ?? ''; ?>
<aside class="sidebar" id="sidebar">
  <div class="brand"><span class="logo">RX</span> Employee<br>Management</div>
  <nav>
    <a href="dashboard.php" class="<?= $active === 'dashboard' ? 'active' : '' ?>">&#128202; Dashboard</a>
    <a href="employees.php" class="<?= $active === 'employees' ? 'active' : '' ?>">&#128101; Employees</a>
    <a href="add_employee.php" class="<?= $active === 'add_employee' ? 'active' : '' ?>">&#10133; Add Employee</a>
    <a href="departments.php" class="<?= $active === 'departments' ? 'active' : '' ?>">&#127970; Departments</a>
    <a href="add_department.php" class="<?= $active === 'add_department' ? 'active' : '' ?>">&#10133; Add Department</a>
  </nav>
  <a href="logout.php" class="logout">&#128682; Logout</a>
</aside>
