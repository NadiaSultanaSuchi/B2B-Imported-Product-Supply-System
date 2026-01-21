<?php
session_start();

require_once("../models/userModel.php");
if (!isset($_SESSION['userId']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../views/login.php");
    exit();
}
if (isset($_POST['updateUser'])) {

    $userId= $_POST['userId'];
    $username= $_POST['username'];
    $email= $_POST['email'];
    $phone= $_POST['phone'];
    $business_name = $_POST['business_name'];
    $role= $_POST['role'];
    $status= $_POST['status'];

    $updated = updateUser($userId, $username, $email, $phone, $business_name, $role, $status);

    if ($updated) {
        header("Location: ../views/admin_views/GetAllUsers.php?msg=User updated successfully");
        exit();
    } else {
        header("Location: ../views/admin_views/GetAllUsers.php?msg=Failed to update user");
        exit();
    }
}
