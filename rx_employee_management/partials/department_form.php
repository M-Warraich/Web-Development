<?php /* expects: $dep, $errors, $submit_label */ ?>
<form method="post" class="card form-grid" novalidate>
  <?= csrf_field() ?>
  <div class="field full">
    <label>Department Name *</label>
    <input type="text" name="department_name" value="<?= e($dep['department_name']) ?>" maxlength="100" required>
    <?php if (isset($errors['department_name'])): ?><small class="err"><?= e($errors['department_name']) ?></small><?php endif; ?>
  </div>
  <div class="field full">
    <label>Description</label>
    <textarea name="description" rows="4" maxlength="1000"><?= e($dep['description']) ?></textarea>
    <?php if (isset($errors['description'])): ?><small class="err"><?= e($errors['description']) ?></small><?php endif; ?>
  </div>
  <div class="form-actions">
    <button type="submit" class="btn btn-primary"><?= e($submit_label) ?></button>
    <a href="departments.php" class="btn btn-light">Cancel</a>
  </div>
</form>
