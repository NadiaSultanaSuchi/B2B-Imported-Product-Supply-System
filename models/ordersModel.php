<?php
require_once(__DIR__ . "/dbConnect.php");

function insertOrderItem($user_id, $user_name, $user_email, $p_name, $p_id, $price, $quantity,$t_id,$bank_name) {
    $conn = dbConnect();

    $sql = "INSERT INTO orders 
            (user_id, user_name, user_email, p_name, p_id, price, quantity, bank, tran_Id)
            VALUES 
            ('$user_id', '$user_name', '$user_email', '$p_name', '$p_id', '$price', '$quantity', '$bank_name', '$t_id')";

    if (mysqli_query($conn, $sql)) {
        return true;
    } else {
        return false;
    }
}

function getOrderHistory($user_id, $user_email) {
    $conn = dbConnect();

    $sql = "SELECT * FROM orders WHERE user_id = '$user_id' AND user_email = '$user_email'";
    
    $result = mysqli_query($conn, $sql);
    
    $orders = []; 

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $orders[] = $row;
        }
    }

    return $orders; 
}