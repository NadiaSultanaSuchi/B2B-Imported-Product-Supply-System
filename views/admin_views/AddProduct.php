<?php
    session_start();
    if(isset($_SESSION['userId']) && isset($_SESSION['role']))
    {
        if($_SESSION['role']=='Admin')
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
            <li><a href="addUser.php">Users</a></li>
            <li><a href="AddProduct.php">Add products</a></li>
            <li><a href="GetAllProducts.php">View Products</a></li>
        </ul>
    </div>

    <div class="header">
        <div class="adminHeader">
            <a href="../../logout.php">Logout</a>
        </div>

        <div class="info">
            <h1>Add Products</h1>
        </div>

        <div class="productForm">

            <form action="../../controllers/addProductControl.php"
                  method="POST"
                  enctype="multipart/form-data">

                <div class="products_li">
                    <label for="productName">Product Name:</label>
                    <input type="text" id="productName" name="productName" required>
                </div>
                <br>

                <div class="products_li">
                    <label for="productDescription">Product Description:</label>
                    <input type="textarea" id="productDescription" name="productDescription" required>
                </div>
                <br>

                <div class="products_li">
                    <label for="productPrice">Product Price:</label>
                    <input type="number" id="productPrice" name="productPrice" required>
                </div>
                <br>

                <div class="products_li">
                    <label for="Quantity">Quantity:</label>
                    <input type="number" id="Quantity" name="Quantity" required>
                </div>
                <br>

                <div class="products_li">
                    <label for="productImage">Product Image:</label>
                    <input type="file" id="productImage" name="productImage" required>
                </div>
                <br>

                <div class="products_li">
                    <button type="submit" name="add_product">
                        Add Product
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
