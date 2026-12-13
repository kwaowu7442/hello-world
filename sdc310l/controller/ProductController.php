<?php
require_once __DIR__ . '/../models/ProductModel.php';

class ProductController {
    private $model;

    public function __construct($pdo) {
        $this->model = new ProductModel($pdo);
    }

    public function handleRequest() {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);
            $price = $_POST['price'];
            $quantity = $_POST['quantity'];
            $reorder = $_POST['reorder_level'];

            if ($name === '' || $price === '' || $quantity === '' || $price < 0 || $quantity < 0) {
                $message = 'Please fill in name, price and quantity (no negative numbers).';
            } else {
                $this->model->addProduct($name, $description, $price, $quantity, $reorder);
                $message = 'Product added.';
            }
        }

        $products = $this->model->getAllProducts();
        require __DIR__ . '/../views/products_view.php';
    }
}
?>