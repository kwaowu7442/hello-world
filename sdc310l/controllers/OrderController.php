<?php
require_once __DIR__ . '/../models/OrderModel.php';

class OrderController {
    private $model;

    public function __construct($pdo) {
        $this->model = new OrderModel($pdo);
    }

    public function handleRequest() {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $customerId = (int)$_POST['customer_id'];
            $productId = (int)$_POST['product_id'];
            $qty = (int)$_POST['quantity'];

            if ($customerId < 1 || $productId < 1 || $qty < 1) {
                $message = 'Please choose a customer, a product and a quantity of at least 1.';
            } else {
                $result = $this->model->placeOrder($customerId, $productId, $qty);
                $message = ($result === true) ? 'Order placed.' : $result;
            }
        }

        $customers = $this->model->getCustomers();
        $products = $this->model->getProducts();
        $orders = $this->model->getAllOrders();
        require __DIR__ . '/../views/orders_view.php';
    }
}
?>