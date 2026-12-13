<?php
require_once 'includes/config.php';
require_once 'controllers/OrderController.php';

$controller = new OrderController($pdo);
$controller->handleRequest();
?>