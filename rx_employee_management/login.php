<?php
require_once 'partials/db_connect.php';
if (!empty($_SESSION['admin_id'])) { redirect('dashboard.php'); }

$error = ''; $username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } else {
        $st = $conn->prepare('SELECT id, username, password FROM admin WHERE username = ? OR email = ? LIMIT 1');
        $st->bind_param('ss', $username, $username);
        $st->execute();
        $admin = $st->get_result()->fetch_assoc();
        $st->close();
        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            redirect('dashboard.php');
        }
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login | RX Employee Management</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-body">
  <div class="login-card">
    <div class="logo big">RX</div>
    <h2>Employee Management</h2>
    <p class="muted">Sign in to your admin account</p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" novalidate>
      <?= csrf_field() ?>
      <div class="field"><label>Username or Email</label>
        <input type="text" name="username" value="<?= e($username) ?>" autofocus required></div>
      <div class="field"><label>Password</label>
        <div class="pw-wrap"><input type="password" name="password" id="pw" required>
        <button type="button" class="pw-toggle" id="pwToggle">Show</button></div></div>
      <button class="btn btn-primary btn-block" type="submit">Login</button>
    </form>
    <p class="hint">Default login: <strong>admin</strong> / <strong>admin123</strong></p>
  </div>
<script src="assets/script.js"></script>
</body>
</html>
