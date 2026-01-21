<?php
require_once("../models/userModel.php");

if($_SERVER["REQUEST_METHOD"] === "POST"){

    
     $username          = trim($_POST['username']);
    $business_name     = trim($_POST['business_name']);
    $email             = trim($_POST['email']);
    $phone             = trim($_POST['phone']);
    $password          = $_POST['password'];
    $security_question = $_POST['security_question'];
    $security_answer = trim($_POST['security_answer']);

    if(strlen($password) < 8){
        header("Location: ../views/register.php?passwordErr=Password must be at least 8 characters");
        exit;
    }

    if(!preg_match("/^[0-9]{11}$/", $phone)){
        header("Location: ../views/register.php?phoneErr=Phone number must be exactly 11 digits");
        exit;
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        header("Location: ../views/register.php?emailErr=Invalid email format");
        exit;
    }

    $result = registerUser($username, $business_name, $email, $phone, $password, $security_question,
        $security_answer);

    if($result){
        header("Location: ../views/login.php");
        exit;
    } else {
        header("Location: ../views/register.php?error=Registration failed");
        exit;
    }
}
?>
