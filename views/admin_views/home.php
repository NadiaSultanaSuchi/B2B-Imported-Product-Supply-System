<?php
    session_start();
    if(isset($_SESSION['userId']) && isset($_SESSION['role']))
    {
        if($_SESSION['role']=="Admin")
        {

        }
        else
        {
            header("Location: ../login.php");
        }
    }

    else
    {
        header("Location: ../login.php");
    }

?>


<!DOCTYPE html>
<html>
<head>      
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>    
 <link rel="stylesheet" href="../admin_views/admin.css">
 
</head>
<body>
    <div class="wrapper">
        <div class="sidebar">
            <h2>Admin Dashboard</h2>
            <ul>
                <li><a href="">Dashboard</a></li>
                <li><a href="GetAllUsers.php">Users</a></li>
                <li><a href="AddProduct.php">Add products</a></li>
                <li><a href="GetAllProducts.php">View Products</a></li>
                
            </ul>

    </div>
    <div class="header">
        <div class="adminHeader">
            <a href="logout.php">Logout</a>
        </div>
        <div class="info">
            

        </div>
        </div>
    </main>
</div>
</body> 