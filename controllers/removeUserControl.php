<?php
session_start();
require_once("../models/userModel.php");

if (!isset($_SESSION['userId']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../views/login.php");
    exit();
}

if (isset($_POST['submit'])) {

    if (isset($_POST['userId']) && !empty($_POST['userId'])) {

        $userId = $_POST['userId'];
        $deleted = deleteUser($userId);

        if ($deleted) {
            header("Location: ../views/admin_views/GetAllUsers.php?msg=User deleted successfully");
            exit();
        } else {
            header("Location: ../views/admin_views/GetAllUsers.php?msg=Failed to delete user");
            exit();
        }

    
    }
}
?>
