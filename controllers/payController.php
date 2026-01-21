<?php
session_start();
require_once('../models/payModel.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $productId = $_POST['product_id'];
    $productPrice = $_POST['productPrice'];
    $quantity = $_POST['quantity'];
    $amount = $_POST['amount'];
    $bank = $_POST['bank_name'];
    $trx = $_POST['transaction_id'];
    $userName = $_POST['user_name'];
    $email = $_POST['email'];

    savePayment($userName, $email, $productId, $quantity, $amount, $bank, $trx, $method);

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
}
