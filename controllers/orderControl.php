<?php
session_start();
require_once(__DIR__ . '/../models/ordersModel.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

   
    $user_id = $_SESSION['userId'] ?? ''; 
    $user_name = $_SESSION['user_name'] ?? '';
    $user_email = $_SESSION['user_email'] ?? '';

    
    $p_id = sanitizeInput($_POST['product_id']);
    $p_name = sanitizeInput($_POST['product_name']);
    $unit_price = sanitizeInput($_POST['productPrice']);
    $quantity = sanitizeInput($_POST['quantity']);
    $bank_name = sanitizeInput($_POST['bank_name']);
    $t_id = sanitizeInput($_POST['transaction_id']);

    if (empty($user_id) || empty($p_id) || empty($quantity) || empty($t_id)) {
        echo "Error: Missing required fields.";
        exit;
    }

    $total_price = (float)$unit_price * (int)$quantity;

    $status = insertOrderItem(
        $user_id, 
        $user_name, 
        $user_email, 
        $p_name, 
        $p_id, 
        $total_price, 
        $quantity, 
        $t_id, 
        $bank_name
    );

    if ($status) {
        header("Location: ../views/BusinessUser_views/myorder.php"); 
        exit;
    } else {
        echo "Error: Payment Failed. Please try again.";
    }

} else {
    header("Location: ../../views/BusinessUser_views/payment.php");
    exit;
}

function sanitizeInput($data) {
    $data = trim($data);            
    $data = stripslashes($data);   
    $data = htmlspecialchars($data); 
    return $data;
}
?>