<?php
session_start();

require_once("../models/userModel.php");
if (!isset($_SESSION['userId']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../views/login.php");
    exit();
}
if (isset($_POST['addUser'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $business_name = $_POST['business_name'];
    $role  = $_POST['role'];
    $password = $_POST['password'];
    $status  = $_POST['status'];

    insertUser(
        $username,
        $email,
        $phone,
        $business_name,
        $role,
        $password,
        $status
    );
    if (authUser($email)) {
        header("Location: ../views/admin_views/addUser.php?msg=User already exists");
        exit();
    }


    header("Location: ../views/admin_views/GetAllUsers.php");
}
?>
