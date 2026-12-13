<?php
require_once 'includes/config.php';
require_once 'controllers/ProductController.php';

$controller = new ProductController($pdo);
$controller->handleRequest();
?>