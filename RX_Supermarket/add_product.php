<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/partials/_dbconnect.php';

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
        $userId = (int)$_SESSION['user_id'];
        $stmt = mysqli_prepare($conn, "INSERT INTO products (user_id, product_name, category, price, quantity) VALUES (?, ?, ?, ?, ?)");
        $priceValue = (float)$price;
        $quantityValue = (int)$quantity;
        mysqli_stmt_bind_param($stmt, "issdi", $userId, $name, $category, $priceValue, $quantityValue);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['flash'] = 'Product added successfully.';
            $_SESSION['flash_type'] = 'success';
            header('Location: dashboard.php'); exit;
        } else {
            $message = 'Could not save the product.';
        }
        mysqli_stmt_close($stmt);
    }
}
$pageTitle = 'Add Product - RX Supermarket';
require __DIR__ . '/partials/_header.php';
?>
<div class="form-card mx-auto">
  <h2 class="mb-3">Add Grocery Product</h2>
  <?php if ($message): ?><div class="alert alert-danger"><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label class="form-label">Product name</label><input class="form-control" name="product_name" maxlength="150" value="<?= htmlspecialchars($_POST['product_name'] ?? '') ?>" required></div>
    <div class="mb-3"><label class="form-label">Category</label>
      <select class="form-select" name="category" required>
        <option value="">Choose category</option>
        <?php foreach (['Fruits & Vegetables','Dairy','Bakery','Beverages','Snacks','Household','Other'] as $cat): ?>
          <option value="<?= htmlspecialchars($cat) ?>" <?= (($_POST['category'] ?? '') === $cat) ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3"><label class="form-label">Price (Rs.)</label><input class="form-control" type="number" name="price" min="0" step="0.01" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required></div>
    <div class="mb-3"><label class="form-label">Quantity</label><input class="form-control" type="number" name="quantity" min="0" step="1" value="<?= htmlspecialchars($_POST['quantity'] ?? '') ?>" required></div>
    <button class="btn btn-success">Save Product</button> <a class="btn btn-outline-secondary" href="dashboard.php">Cancel</a>
  </form>
</div>
<?php require __DIR__ . '/partials/_footer.php'; ?>
