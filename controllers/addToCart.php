<?php
session_start();
require_once("../models/productModel.php");

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$id = $_GET['id'];
$product = searchProducts($id);

if ($product) {
    $_SESSION['cart'][] = $product[0]; 
}

if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $i => $item) {
            if ($item['product_id'] == $productId) {
                $_SESSION['cart'][$i]['status'] = "Paid";
                $_SESSION['cart'][$i]['quantity'] = $quantity;
            }
        }
    }

header("Location: ../views/BusinessUser_views/myorder.php");
exit;
