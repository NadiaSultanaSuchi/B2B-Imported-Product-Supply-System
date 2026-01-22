<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once "../../models/userModel.php";

function getProfileDetails() {
    if(!isset($_SESSION['userId'])) {
        return null;
    }
    return getUserById($_SESSION['userId']); 
}

function updateProfile() {
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['userId'])) {
        $userId       = $_SESSION['userId'];
        $username     = trim($_POST['username']);
        $businessName = trim($_POST['business_name']);
        $phone        = trim($_POST['phone']);
        $email        = trim($_POST['email']);

        if($username === '' || $email === '') {
            $_SESSION['profile_error'] = "Name and email are required.";
            header("Location: ../views/BusinessUser_views/profile_details.php");
            exit();
        }

        $updated = updateUserProfile(
            $userId,
            $username,
            $businessName,
            $phone,
            $email
        );

        if($updated) {
            
            $_SESSION['username']      = $username;
            $_SESSION['business_name'] = $businessName;
            $_SESSION['phone']         = $phone;
            $_SESSION['email']         = $email;

            $_SESSION['profile_message'] = "Profile updated successfully.";
        } else {
            $_SESSION['profile_error'] = "Failed to update profile. Please try again.";
        }

        header("Location: ../views/BusinessUser_views/profile_details.php");
        exit();
    }
}

if(isset($_POST['action']) && $_POST['action'] === 'updateProfile') {
    updateProfile();  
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

    header("Location: ../views/admin_views/addUser.php");
}
?>
