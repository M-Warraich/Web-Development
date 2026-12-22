<?php
require_once __DIR__ . '/partials/_dbconnect.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['loggedin'])) { header('Location: dashboard.php'); exit; }

$message = '';
$messageType = 'danger';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($username === '' || $password === '' || $confirm === '') {
        $message = 'Please fill in every field.';
    } elseif ($password !== $confirm) {
        $message = 'Passwords do not match.';
    } elseif (strlen($password) < 8) {
        $message = 'Password must contain at least 8 characters.';
    } else {
        $check = mysqli_prepare($conn, "SELECT sno FROM users WHERE username = ?");
        mysqli_stmt_bind_param($check, "s", $username);
        mysqli_stmt_execute($check);
        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) > 0) {
            $message = 'That username is already taken. Choose another one.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_prepare($conn, "INSERT INTO users (username, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($insert, "ss", $username, $hash);
            if (mysqli_stmt_execute($insert)) {
                $message = 'Account created successfully. You can now log in.';
                $messageType = 'success';
            } else {
                $message = 'Could not create your account. Please try again.';
            }
            mysqli_stmt_close($insert);
        }
        mysqli_stmt_close($check);
    }
}
$pageTitle = 'Signup - RX Supermarket';
require __DIR__ . '/partials/_header.php';
?>
<div class="form-card mx-auto">
  <h2 class="mb-3">Create your account</h2>
  <?php if ($message): ?><div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <form method="post" action="signup.php">
    <div class="mb-3"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" maxlength="100" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required></div>
    <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" type="password" id="password" name="password" required></div>
    <div class="mb-3"><label class="form-label" for="confirm_password">Confirm password</label><input class="form-control" type="password" id="confirm_password" name="confirm_password" required></div>
    <button class="btn btn-success w-100">Sign Up</button>
  </form>
  <p class="mt-3 mb-0">Already registered? <a href="login.php">Login here</a>.</p>
</div>
<?php require __DIR__ . '/partials/_footer.php'; ?>
