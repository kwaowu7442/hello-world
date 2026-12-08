<?php
require_once 'includes/config.php';

// Add a new product when the form is submitted
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $reorder = $_POST['reorder_level'];

    if ($name === '' || $price === '' || $quantity === '') {
        $message = 'Please fill in name, price and quantity.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, quantity, reorder_level)
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $quantity, $reorder]);
        $message = 'Product added.';
    }
}

// Get all products
$products = $pdo->query("SELECT * FROM products ORDER BY product_id")->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Products';
include 'includes/header.php';
?>
<h2>Products</h2>

<?php if ($message): ?>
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
<form method="post">
    <p>Name: <input type="text" name="name" required></p>
    <p>Description: <input type="text" name="description"></p>
    <p>Price: <input type="number" step="0.01" name="price" required></p>
    <p>Quantity: <input type="number" name="quantity" required></p>
    <p>Reorder Level: <input type="number" name="reorder_level" value="5"></p>
    <p><button type="submit">Add Product</button></p>
</form>

<?php include 'includes/footer.php'; ?>