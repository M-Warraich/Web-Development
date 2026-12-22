<?php
require '../includes/auth.php'; require_role('employer');
$me = $_SESSION['user']['id']; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (post('name') === '') $msg = 'Company name is required.';
    else {
        query('UPDATE users SET name=?, phone=? WHERE id=?', [post('name'), post('phone'), $me]);
        query('UPDATE jobs SET company_name=? WHERE employer_id=?', [post('name'), $me]);
        $_SESSION['user']['name'] = post('name');
        $msg = 'Profile saved.';
    }
}
$u = query('SELECT name,email,phone FROM users WHERE id=?', [$me])->get_result()->fetch_assoc();
include '../includes/header.php';
?>
<main class="container auth mt-4"><div class="card card-body p-4">
  <h1 class="h4">Company profile</h1>
  <?php if ($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <input class="form-control mb-2" name="name" required maxlength="100" value="<?= e($u['name']) ?>">
    <input class="form-control mb-2" value="<?= e($u['email']) ?>" disabled>
    <input class="form-control mb-3" name="phone" placeholder="Phone" maxlength="30" value="<?= e($u['phone']) ?>">
    <button class="btn btn-primary">Save profile</button>
  </form>
</div></main>
<?php include '../includes/footer.php'; ?>
