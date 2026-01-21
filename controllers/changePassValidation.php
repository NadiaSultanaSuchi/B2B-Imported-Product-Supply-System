<?php
session_start();
require_once("../models/userModel.php");

$email = trim($_POST['email']);
$security_answer = strtolower(trim($_POST['security_answer']));
$newPass = $_POST['pass'];
$confirmPass = $_POST['confirm'];

$user = authUser($email);

if (!password_verify($security_answer, $user['security_answer'])) {
    $_SESSION['error'] = "Security answer incorrect";
    header("Location: ../views/changePassword.php");
    exit;
}

if (!$user) {
    $_SESSION['error'] = "Email not found";
    header("Location: ../views/changePassword.php");
    exit;
}

if (!password_verify($security_answer, $user['security_answer'])) {
    $_SESSION['error'] = "Security answer incorrect";
    header("Location: ../views/changePassword.php");
    exit;
}

$hashedPass = password_hash($newPass, PASSWORD_DEFAULT);


$result = updatePassword($email, $hashedPass);

if ($result) {
    $_SESSION['success'] = "Password reset successful";
    header("Location: ../views/login.php");
    exit;
} else {
    $_SESSION['error'] = "Password update failed";
    header("Location: ../views/changePassword.php");
    exit;
}
