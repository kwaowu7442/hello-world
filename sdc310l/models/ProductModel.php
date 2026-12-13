<?php
class ProductModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllProducts() {
        $stmt = $this->pdo->query("SELECT * FROM products ORDER BY product_id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLowStockProducts() {
        $stmt = $this->pdo->query("SELECT * FROM products WHERE quantity <= reorder_level ORDER BY product_id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addProduct($name, $description, $price, $quantity, $reorder) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO products (name, description, price, quantity, reorder_level) VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$name, $description, $price, $quantity, $reorder]);
    }
}
?>