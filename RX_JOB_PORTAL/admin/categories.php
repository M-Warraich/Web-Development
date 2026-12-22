<?php
require '../includes/auth.php'; require_role('admin');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = post('id'); $name = post('category_name'); $desc = post('description');
    try {
        if (post('action') === 'delete') query('DELETE FROM categories WHERE id=?', [$id]);
        elseif ($name === '') $error = 'Enter a category name.';
        elseif ($id) query('UPDATE categories SET category_name=?, description=? WHERE id=?', [$name, $desc, $id]);
        else query('INSERT INTO categories(category_name,description) VALUES(?,?)', [$name, $desc]);
    } catch (mysqli_sql_exception $ex) { $error = 'Could not save. That name may already exist.'; }
    if (!$error) redirect('admin/categories.php');
}
$rows = query('SELECT * FROM categories ORDER BY category_name')->get_result()->fetch_all(MYSQLI_ASSOC);
$rows[] = ['id'=>'', 'category_name'=>'', 'description'=>'']; // blank row for adding
include '../includes/header.php';
?>
<main class="container mt-4">
  <h1 class="h3">Categories</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <?php foreach ($rows as $c): ?>
  <form method="post" class="row g-2 mb-2"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($c['id']) ?>">
    <div class="col-md-4"><input class="form-control" name="category_name" placeholder="New category" maxlength="100" value="<?= e($c['category_name']) ?>"></div>
    <div class="col-md-5"><input class="form-control" name="description" placeholder="Description" maxlength="255" value="<?= e($c['description']) ?>"></div>
    <div class="col-md-3"><button class="btn btn-primary" name="action" value="save"><?= $c['id'] ? 'Save' : 'Add' ?></button>
    <?php if ($c['id']): ?><button class="btn btn-outline-danger" name="action" value="delete">Delete</button><?php endif; ?></div>
  </form>
  <?php endforeach; ?>
</main>
<?php include '../includes/footer.php'; ?>
