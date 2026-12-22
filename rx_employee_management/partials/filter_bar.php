<?php /* expects: $q, $dept, $status, $departments, $action */ ?>
<form method="get" action="<?= e($action) ?>" class="filter-bar">
  <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search by name or ID..." data-live-filter="#empTable">
  <select name="dept">
    <option value="0">All departments</option>
    <?php foreach ($departments as $d): ?>
      <option value="<?= (int)$d['id'] ?>" <?= $dept === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['department_name']) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="status">
    <option value="">All statuses</option>
    <option value="Active" <?= $status === 'Active' ? 'selected' : '' ?>>Active</option>
    <option value="Inactive" <?= $status === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
  </select>
  <button class="btn btn-primary" type="submit">Search</button>
  <a class="btn btn-light" href="<?= e($action) ?>">Reset</a>
</form>
