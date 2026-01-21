<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once("../../models/productModel.php");

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "Business User") {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['productId']) || empty($_GET['productId'])) {
    header("Location: product.php");
    exit;
}

$productId = $_GET['productId'];
$product = getProductById($productId);

if (!$product) {
    header("Location: product.php?error=Product not found");
    exit;
}

$userId = $_SESSION['userId'];
$userName = $_SESSION['user_name'];
$userRole = $_SESSION['role'];

include("productDetail.php");
?>
