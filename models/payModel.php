<?php
require_once("dbConnect.php");
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    $host="localhost";
    $user="root";
    $dbpass = "";

    $dbName="b2b imported product supply system";
    $port=3306;

    function dbConnect()
    {
        global $host;
        global $user;
        global $dbpass;
        global $dbName;
        global $port;
        $conn=mysqli_connect($host, $user, $dbpass, $dbName, $port);

        if(!$conn)
    {
        die(mysqli_connect_error());
    }
    }

function savePayment($userName, $email, $productId, $quantity, $amount, $bank, $trx, $method) {
    $conn = dbConnect();

    $sql = "INSERT INTO payments 
        (user_name, email, product_id, quantity, amount, bank_name, transaction_id, payment_method, status)
        VALUES 
        ('$userName', '$email', $productId, $quantity, $amount, '$bank', '$trx', '$method', 'Paid')";

}
