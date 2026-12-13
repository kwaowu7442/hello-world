<?php
$pageTitle = 'Orders';
include __DIR__ . '/../includes/header.php';
?>
<h2>Orders</h2>

<?php if (!empty($message)): ?>
    <p><strong><?= htmlspecialchars($message) ?></strong></p>
<?php endif; ?>

<h3>Place Order</h3>
<form method="post" action="orders.php">
    <p>Customer:
        <select name="customer_id" required>
            <option value="">-- choose --</option>
            <?php foreach ($customers as $c): ?>
                <option value="<?= $c['customer_id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>Product:
        <select name="product_id" required>
            <option value="">-- choose --</option>
            <?php foreach ($products as $p): ?>
                <option value="<?= $p['product_id'] ?>">
                    <?= htmlspecialchars($p['name']) ?> ($<?= number_format($p['price'], 2) ?>, <?= $p['quantity'] ?> in stock)
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>Quantity: <input type="number" name="quantity" min="1" value="1" required></p>
    <p><button type="submit">Place Order</button></p>
</form>

<h3>All Orders</h3>
<table border="1" cellpadding="6">
    <tr><th>Order #</th><th>Date</th><th>Customer</th><th>Product</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr>
    <?php foreach ($orders as $o): ?>
    <tr>
        <td><?= $o['order_id'] ?></td>
        <td><?= $o['order_date'] ?></td>
        <td><?= htmlspecialchars($o['customer']) ?></td>
        <td><?= htmlspecialchars($o['product']) ?></td>
        <td><?= $o['quantity'] ?></td>
        <td>$<?= number_format($o['unit_price'], 2) ?></td>
        <td>$<?= number_format($o['total'], 2) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>