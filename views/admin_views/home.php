<?php
session_start();

if (!isset($_SESSION['userId']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../login.php");
    exit();
}

require_once("../../models/userModel.php");
require_once("../../models/productModel.php");

$totalUsers    = getTotalUsers();
$totalProducts = getTotalProducts();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../CSS/admin.css">
    <link rel="stylesheet" href="../../CSS/adminDashboard.css">
</head>
<body>

<div class="wrapper">

    <div class="sidebar">
        <h2>Admin Dashboard</h2>
        <ul>
            <li><a href="home.php">Dashboard</a></li>
            <li><a href="AddProduct.php">Add Products</a></li>
            <li><a href="GetAllProducts.php">View Products</a></li>
            <li><a href="GetAllUsers.php">Users</a></li>
        </ul>
    </div>

    <div class="header">

        <div class="adminHeader">
            <a href="views/login.php">Logout</a>
        </div>

        <div class="info">
            <h2>Dashboard</h2>
            <p>
                Hello Admin, your ID is
                <b><?php echo $_SESSION['userId']; ?></b>
            </p>

            <div class="cards">
                <div class="card">
                    <h3>Total Users</h3>
                    <p><?php echo $totalUsers; ?></p>
                </div>

                <div class="card">
                    <h3>Total Products</h3>
                    <p><?php echo $totalProducts; ?></p>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
