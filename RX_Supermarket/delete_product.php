<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/partials/_dbconnect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$userId = (int)$_SESSION['user_id'];

if ($id && $id > 0) {
    // The user_id condition prevents deleting another user's product.
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE sno = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $id, $userId);
    mysqli_stmt_execute($stmt);
    $deleted = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    $_SESSION['flash'] = $deleted ? 'Product deleted successfully.' : 'Product was not found or does not belong to your account.';
    $_SESSION['flash_type'] = $deleted ? 'success' : 'warning';
}
header('Location: dashboard.php');
exit;
