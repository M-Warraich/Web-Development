<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/partials/_dbconnect.php';

$pageTitle = 'My Products - RX Supermarket';
require __DIR__ . '/partials/_header.php';

$userId = (int)$_SESSION['user_id'];
$stmt = mysqli_prepare($conn, "SELECT sno, product_name, category, price, quantity, dt FROM products WHERE user_id = ? ORDER BY sno DESC");
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$products = mysqli_stmt_get_result($stmt);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div><h2 class="mb-1">My Grocery Products</h2><p class="text-secondary mb-0">Manage the products saved in your account.</p></div>
  <a class="btn btn-success" href="add_product.php">+ Add Product</a>
</div>
<?php if (!empty($_SESSION['flash'])): ?>
  <div class="alert alert-<?= htmlspecialchars($_SESSION['flash_type'] ?? 'success') ?>"><?= htmlspecialchars($_SESSION['flash']) ?></div>
  <?php unset($_SESSION['flash'], $_SESSION['flash_type']); ?>
<?php endif; ?>
<div class="table-responsive bg-white rounded-3 shadow-sm">
<table class="table table-hover align-middle mb-0">
  <thead class="table-success"><tr><th>#</th><th>Product</th><th>Category</th><th>Price</th><th>Quantity</th><th>Added</th><th>Actions</th></tr></thead>
  <tbody>
  <?php if (mysqli_num_rows($products) > 0): $n = 1; ?>
    <?php while ($product = mysqli_fetch_assoc($products)): ?>
      <tr>
        <td><?= $n++ ?></td>
        <td class="fw-semibold"><?= htmlspecialchars($product['product_name']) ?></td>
        <td><?= htmlspecialchars($product['category']) ?></td>
        <td>Rs. <?= number_format((float)$product['price'], 2) ?></td>
        <td><?= (int)$product['quantity'] ?></td>
        <td><?= htmlspecialchars(date('d M Y', strtotime($product['dt']))) ?></td>
        <td class="text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="edit_product.php?id=<?= (int)$product['sno'] ?>">Edit</a>
          <a class="btn btn-sm btn-outline-danger" href="delete_product.php?id=<?= (int)$product['sno'] ?>" onclick="return confirmDelete()">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr><td colspan="7" class="text-center py-4 text-secondary">No products yet. Select “Add Product” to create your first record.</td></tr>
  <?php endif; ?>
  </tbody>
</table>
</div>
<?php mysqli_stmt_close($stmt); require __DIR__ . '/partials/_footer.php'; ?>
