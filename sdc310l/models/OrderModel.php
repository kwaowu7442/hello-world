<?php
class OrderModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getCustomers() {
        return $this->pdo->query("SELECT customer_id, name FROM customers ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProducts() {
        return $this->pdo->query("SELECT product_id, name, price, quantity FROM products ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllOrders() {
        $sql = "SELECT o.order_id, o.order_date, c.name AS customer, p.name AS product,
                       oi.quantity, oi.unit_price, (oi.quantity * oi.unit_price) AS total
                FROM orders o
                JOIN customers c ON o.customer_id = c.customer_id
                JOIN order_items oi ON o.order_id = oi.order_id
                JOIN products p ON oi.product_id = p.product_id
                ORDER BY o.order_id DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Returns true on success, or an error message
    public function placeOrder($customerId, $productId, $qty) {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("SELECT price, quantity FROM products WHERE product_id = ? FOR UPDATE");
            $stmt->execute([$productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                $this->pdo->rollBack();
                return 'Product not found.';
            }
            if ($product['quantity'] < $qty) {
                $this->pdo->rollBack();
                return 'Not enough stock. Only ' . $product['quantity'] . ' available.';
            }

            $this->pdo->prepare("INSERT INTO orders (customer_id) VALUES (?)")->execute([$customerId]);
            $orderId = $this->pdo->lastInsertId();

            $this->pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)")
                      ->execute([$orderId, $productId, $qty, $product['price']]);

            $this->pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE product_id = ?")
                      ->execute([$qty, $productId]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return 'Order failed: ' . $e->getMessage();
        }
    }
}
?>