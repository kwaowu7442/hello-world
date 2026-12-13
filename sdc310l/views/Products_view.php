<?php
$pageTitle = 'Products';
include __DIR__ . '/../includes/header.php';
?>
<h2>Products</h2>

<?php if (!empty($message)): ?>
    <p><strong><?= htmlspecialchars($message) ?></strong></p>
<?php endif; ?>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th><th>Name</th><th>Description</th>
        <th>Price</th><th>Quantity</th><th>Reorder Level</th>
    </tr>
    <?php foreach ($products as $p): ?>
    <tr <?= $p['quantity'] <= $p['reorder_level'] ? 'style="background:#ffdddd"' : '' ?>>
        <td><?= $p['product_id'] ?></td>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td><?= htmlspecialchars($p['description']) ?></td>
        <td>$<?= number_format($p['price'], 2) ?></td>
        <td><?= $p['quantity'] ?></td>
        <td><?= $p['reorder_level'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Add Product</h3>
<form method="post" action="products.php">
    <p>Name: <input type="text" name="name" required></p>
    <p>Description: <input type="text" name="description"></p>
    <p>Price: <input type="number" step="0.01" min="0" name="price" required></p>
    <p>Quantity: <input type="number" min="0" name="quantity" required></p>
    <p>Reorder Level: <input type="number" min="0" name="reorder_level" value="5"></p>
    <p><button type="submit">Add Product</button></p>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>