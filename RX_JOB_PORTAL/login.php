<?php
require 'includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $u = query('SELECT id,name,password,role FROM users WHERE email=?', [post('email')])->get_result()->fetch_assoc();
    $pass = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if ($u && password_verify($pass, $u['password'])) {
        session_regenerate_id(true);
        unset($u['password']);
        $_SESSION['user'] = $u;
        redirect($u['role'] === 'seeker' ? 'index.php' : $u['role'] . '/dashboard.php');
    }
    $error = 'Email or password is incorrect.';
}
include 'includes/header.php';
?>
<main class="container auth mt-5"><div class="card card-body p-4">
  <h1 class="h4">Log in</h1>
  <?php if (isset($_GET['registered'])): ?><div class="alert alert-success">Account created. Log in below.</div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-primary w-100">Log in</button>
  </form>
</div></main>
<?php include 'includes/footer.php'; ?>
