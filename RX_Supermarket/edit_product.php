<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/partials/_dbconnect.php';

$userId = (int)$_SESSION['user_id'];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { header('Location: dashboard.php'); exit; }

$get = mysqli_prepare($conn, "SELECT product_name, category, price, quantity FROM products WHERE sno = ? AND user_id = ?");
mysqli_stmt_bind_param($get, "ii", $id, $userId);
mysqli_stmt_execute($get);
$result = mysqli_stmt_get_result($get);
$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($get);
if (!$product) { http_response_code(404); exit('Product not found.'); }

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['product_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';

    if ($name === '' || $category === '' || $price === '' || $quantity === '') {
        $message = 'Please complete all fields.';
    } elseif (!is_numeric($price) || (float)$price < 0 || filter_var($quantity, FILTER_VALIDATE_INT) === false || (int)$quantity < 0) {
        $message = 'Enter a valid non-negative price and whole-number quantity.';
    } else {
        $priceValue = (float)$price;
        $quantityValue = (int)$quantity;
        $update = mysqli_prepare($conn, "UPDATE products SET product_name = ?, category = ?, price = ?, quantity = ? WHERE sno = ? AND user_id = ?");
        mysqli_stmt_bind_param($update, "ssdiii", $name, $category, $priceValue, $quantityValue, $id, $userId);
        if (mysqli_stmt_execute($update)) {
            $_SESSION['flash'] = 'Product updated successfully.';
            $_SESSION['flash_type'] = 'success';
            mysqli_stmt_close($update);
            header('Location: dashboard.php'); exit;
        } else {
            $message = 'Could not update the product.';
        }
        mysqli_stmt_close($update);
    }
    $product = ['product_name'=>$name, 'category'=>$category, 'price'=>$price, 'quantity'=>$quantity];
}
$pageTitle = 'Edit Product - RX Supermarket';
require __DIR__ . '/partials/_header.php';
?>
<div class="form-card mx-auto">
  <h2 class="mb-3">Edit Grocery Product</h2>
  <?php if ($message): ?><div class="alert alert-danger"><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label class="form-label">Product name</label><input class="form-control" name="product_name" maxlength="150" value="<?= htmlspecialchars((string)$product['product_name']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Category</label><input class="form-control" name="category" maxlength="100" value="<?= htmlspecialchars((string)$product['category']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Price (Rs.)</label><input class="form-control" type="number" name="price" min="0" step="0.01" value="<?= htmlspecialchars((string)$product['price']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Quantity</label><input class="form-control" type="number" name="quantity" min="0" step="1" value="<?= htmlspecialchars((string)$product['quantity']) ?>" required></div>
    <button class="btn btn-success">Update Product</button> <a class="btn btn-outline-secondary" href="dashboard.php">Cancel</a>
  </form>
</div>
<?php require __DIR__ . '/partials/_footer.php'; ?>
