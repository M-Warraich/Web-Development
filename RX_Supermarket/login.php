<?php
require_once __DIR__ . '/partials/_dbconnect.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['loggedin'])) { header('Location: dashboard.php'); exit; }

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $message = 'Please enter your username and password.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT sno, username, password FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = (int)$user['sno'];
            $_SESSION['username'] = $user['username'];

            // Bonus: record successful logins in a text file.
            $logLine = date('Y-m-d H:i:s') . " - " . $user['username'] . PHP_EOL;
            file_put_contents(__DIR__ . '/login_log.txt', $logLine, FILE_APPEND | LOCK_EX);

            header('Location: dashboard.php');
            exit;
        } else {
            $message = 'Incorrect username or password.';
        }
        mysqli_stmt_close($stmt);
    }
}
$pageTitle = 'Login - RX Supermarket';
require __DIR__ . '/partials/_header.php';
?>
<div class="form-card mx-auto">
  <h2 class="mb-3">Welcome back</h2>
  <?php if ($message): ?><div class="alert alert-danger"><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <form method="post" action="login.php">
    <div class="mb-3"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required></div>
    <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" type="password" id="password" name="password" required></div>
    <button class="btn btn-success w-100">Login</button>
  </form>
  <p class="mt-3 mb-0">New here? <a href="signup.php">Create an account</a>.</p>
</div>
<?php require __DIR__ . '/partials/_footer.php'; ?>
