<?php /* expects: $emp, $errors, $departments, $submit_label */
function field_err($errors, $k) { return isset($errors[$k]) ? '<small class="err">' . e($errors[$k]) . '</small>' : ''; } ?>
<form method="post" class="card form-grid" novalidate>
  <?= csrf_field() ?>
  <div class="field">
    <label>Full Name *</label>
    <input type="text" name="name" value="<?= e($emp['name']) ?>" maxlength="100" required>
    <?= field_err($errors, 'name') ?>
  </div>
  <div class="field">
    <label>Email *</label>
    <input type="email" name="email" value="<?= e($emp['email']) ?>" maxlength="100" required>
    <?= field_err($errors, 'email') ?>
  </div>
  <div class="field">
    <label>Phone *</label>
    <input type="text" name="phone" value="<?= e($emp['phone']) ?>" maxlength="20" required>
    <?= field_err($errors, 'phone') ?>
  </div>
  <div class="field">
    <label>Salary *</label>
    <input type="number" name="salary" step="0.01" min="0" value="<?= e($emp['salary']) ?>" required>
    <?= field_err($errors, 'salary') ?>
  </div>
  <div class="field">
    <label>Position *</label>
    <input type="text" name="position" value="<?= e($emp['position']) ?>" maxlength="100" required>
    <?= field_err($errors, 'position') ?>
  </div>
  <div class="field">
    <label>Department</label>
    <select name="department_id">
      <option value="">-- No department --</option>
      <?php foreach ($departments as $d): ?>
        <option value="<?= (int)$d['id'] ?>" <?= (string)$emp['department_id'] === (string)$d['id'] ? 'selected' : '' ?>><?= e($d['department_name']) ?></option>
      <?php endforeach; ?>
    </select>
    <?= field_err($errors, 'department_id') ?>
  </div>
  <div class="field">
    <label>Joining Date *</label>
    <input type="date" name="joining_date" value="<?= e($emp['joining_date']) ?>" required>
    <?= field_err($errors, 'joining_date') ?>
  </div>
  <div class="field">
    <label>Status *</label>
    <select name="status">
      <option value="Active" <?= $emp['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
      <option value="Inactive" <?= $emp['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
    </select>
    <?= field_err($errors, 'status') ?>
  </div>
  <div class="form-actions">
    <button type="submit" class="btn btn-primary"><?= e($submit_label) ?></button>
    <a href="employees.php" class="btn btn-light">Cancel</a>
  </div>
</form>
