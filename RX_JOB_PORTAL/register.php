<?php
require 'includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name = post('name'); $email = post('email'); $role = post('role'); $phone = post('phone');
    $pass = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter your name and a valid email.';
    elseif (strlen($pass) < 8) $error = 'Password must be at least 8 characters.';
    elseif (!in_array($role, ['seeker', 'employer'], true)) $error = 'Choose an account type.'; // admin can never self-register
    elseif (query('SELECT id FROM users WHERE email=?', [$email])->get_result()->num_rows) $error = 'That email is already registered.';
    else {
        query('INSERT INTO users(name,email,password,role,phone) VALUES(?,?,?,?,?)',
              [$name, $email, password_hash($pass, PASSWORD_DEFAULT), $role, $phone]);
        redirect('login.php?registered=1');
    }
}
include 'includes/header.php';
?>
<main class="container auth mt-5"><div class="card card-body p-4">
  <h1 class="h4">Create account</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <select class="form-select mb-2" name="role"><option value="seeker">Job Seeker</option><option value="employer">Employer</option></select>
    <input class="form-control mb-2" name="name" placeholder="Full name or company name" required value="<?= e(post('name')) ?>">
    <input class="form-control mb-2" type="email" name="email" placeholder="Email" required value="<?= e(post('email')) ?>">
    <input class="form-control mb-2" name="phone" placeholder="Phone" maxlength="30">
    <input class="form-control mb-3" type="password" name="password" placeholder="Password (8+ characters)" minlength="8" required>
    <button class="btn btn-primary w-100">Create account</button>
  </form>
</div></main>
<?php include 'includes/footer.php'; ?>
