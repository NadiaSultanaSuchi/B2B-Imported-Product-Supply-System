<?php
session_start();
require_once("../models/userModel.php");

$hasErr = false;
$emailErr = "";
$passErr  = "";

$email = $_GET["email"];
$pass  = $_GET["pass"];

if (empty($email) && empty($pass)) {
    header("Location: ../views/login.php?emailErr=email cannot be empty&passErr=password cannot be empty");
    exit;
}

$user = authUser($email, $pass);

if ($user) {
    $_SESSION['logged_in'] = true; 
    $_SESSION['userId'] = $user['userId'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['user_name'] = $user['username'];
    $_SESSION['user_email'] = $user['email'];

    if ($user['role'] === "Admin") {
        header("Location: ../views/admin_views/home.php");
    } else if ($user['role'] === "Business User") {
        header("Location: ../views/BusinessUser_views/home.php");
    }
    exit;
}


header("Location: ../views/login.php?genErr=id or password didn't match");
exit;

?>






