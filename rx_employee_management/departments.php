<?php
require_once 'partials/db_connect.php';
require_login();

$rows = $conn->query('SELECT d.id, d.department_name, d.description, COUNT(e.id) AS emp_count
                      FROM departments d LEFT JOIN employees e ON e.department_id = d.id
                      GROUP BY d.id ORDER BY d.department_name')->fetch_all(MYSQLI_ASSOC);

$page_title = 'Departments'; $active = 'departments';
include 'partials/header.php';
?>
<div class="card">
  <div class="card-head"><h2>Departments (<?= count($rows) ?>)</h2><a href="add_department.php" class="btn btn-primary">+ Add Department</a></div>
  <div class="table-wrap">
  <table class="table">
    <thead><tr><th>ID</th><th>Department</th><th>Description</th><th>Employees</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (!$rows): ?><tr><td colspan="5" class="empty">No departments yet.</td></tr><?php endif; ?>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td>#<?= (int)$r['id'] ?></td>
        <td><strong><?= e($r['department_name']) ?></strong></td>
        <td><?= e($r['description'] ?: '—') ?></td>
        <td><a href="employees.php?dept=<?= (int)$r['id'] ?>"><span class="badge badge-count"><?= (int)$r['emp_count'] ?></span></a></td>
        <td class="actions">
          <a class="btn btn-sm btn-edit" href="edit_department.php?id=<?= (int)$r['id'] ?>">Edit</a>
          <form method="post" action="delete_department.php" data-confirm="Delete department '<?= e($r['department_name']) ?>'? Its <?= (int)$r['emp_count'] ?> employee(s) will become unassigned.">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>
<?php include 'partials/footer.php'; ?>
