<?php /* expects: $employees */ ?>
<div class="table-wrap">
<table class="table" id="empTable">
  <thead><tr><th>ID</th><th>Name</th><th>Email / Phone</th><th>Position</th><th>Department</th><th>Salary</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php if (!$employees): ?>
    <tr><td colspan="9" class="empty">No employees found.</td></tr>
  <?php endif; ?>
  <?php foreach ($employees as $r): ?>
    <tr>
      <td>#<?= (int)$r['id'] ?></td>
      <td><strong><?= e($r['name']) ?></strong></td>
      <td><?= e($r['email']) ?><br><small class="muted"><?= e($r['phone']) ?></small></td>
      <td><?= e($r['position']) ?></td>
      <td><?= e($r['department_name'] ?? '—') ?></td>
      <td><?= CURRENCY . number_format((float)$r['salary'], 2) ?></td>
      <td><?= e(date('d M Y', strtotime($r['joining_date']))) ?></td>
      <td><span class="badge badge-<?= strtolower(e($r['status'])) ?>"><?= e($r['status']) ?></span></td>
      <td class="actions">
        <a class="btn btn-sm btn-edit" href="edit_employee.php?id=<?= (int)$r['id'] ?>">Edit</a>
        <form method="post" action="delete_employee.php" data-confirm="Delete employee '<?= e($r['name']) ?>'? This cannot be undone.">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <button class="btn btn-sm btn-danger" type="submit">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
