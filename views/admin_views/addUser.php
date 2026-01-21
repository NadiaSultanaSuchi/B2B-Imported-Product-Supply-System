<?php
session_start();
if (isset($_SESSION['userId']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Admin') {
   
    } else {
        header("Location: ../login.php");
        exit();
    }
} else {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>      
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Add User</title>    
    <link rel="stylesheet" href="../admin_views/admin.css">  
</head>
<body>

<div class="wrapper">


    <div class="sidebar">
        <h2>Admin Dashboard</h2>
        <ul>
            <li><a href="home.php">Dashboard</a></li>
            <li><a href="GetAllUsers.php">Users</a></li>
            <li><a href="addUser.php">Add User</a></li>
            <li><a href="GetAllProducts.php">View Products</a></li>
        </ul>
    </div>

    <div class="header">

        <div class="adminHeader">
            <a href="../../logout.php">Logout</a>
        </div>

        <div class="info">
            <h1>Add User</h1>
        </div>

        <div class="productForm">

            <form action="../../controllers/userController.php" method="POST">

                <div class="products_li">
                    <label>Username:</label>
                    <input type="text" name="username" required>
                </div>
                <br>

                <div class="products_li">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                <br>

                <div class="products_li">
                    <label>Phone:</label>
                    <input type="text" name="phone" required>
                </div>
                <br>

                <div class="products_li">
                    <label>Business Name:</label>
                    <input type="text" name="business_name" required>
                </div>
                <br>

                <div class="products_li">
                    <label>Role:</label>
                    <select name="role" required>
                        <option value="">Select Role</option>
                        <option value="Admin">Admin</option>
                        <option value="Business User">Business User</option>
                    </select>
                </div>
                <br>

                <div class="products_li">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>
                <br>

                <div class="products_li">
                    <label>Status:</label>
                    <select name="status">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <br>

                <div class="products_li">
                    <button type="submit" name="addUser">
                        Add User
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
