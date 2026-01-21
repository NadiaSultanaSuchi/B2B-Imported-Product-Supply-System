
<?php
session_start();

if(isset($_SESSION['userId']) && isset($_SESSION['role'])) {
    if($_SESSION['role'] !== 'Admin') {
        header("Location: ../login.php");
        exit();
    }
} else {
    header("Location: ../login.php");
    exit();
}

?>

<!doctype html>
<html>
<head>
   <link rel="stylesheet" href="../../CSS/admin.css">
   <link rel="stylesheet" href="../../CSS/table.css">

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
            <a href="../views/logout.php">Logout</a>
        </div>

<span><?php if(isset($_GET["msg"])){ echo $_GET["msg"]; } ?></span>

<h1>Product Information</h1>

<table border="1">
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Image</th>
        <th>Update</th>
        <th>Delete</th>
    </tr>

<?php
require_once("../../controllers/getAllProductControl.php");
$products = getAllProduct();

foreach($products as $product)
{
    echo "<tr>
            <td>".$product['product_id']."</td>
            <td>".$product['product_name']."</td>
            <td>".$product['product_Description']."</td>
            <td>".$product['Price']."</td>
            <td>".$product['Quantity']."</td>
            <td>
                <img src='../../Resources/".$product['image']."' width='80'>
            </td>
            <td>
                <a href='UpdateProductInfo.php?pro_id=".$product['product_id']."'>update</a>
            </td>
            <td>
                <form action='../../controllers/removeProductControl.php' method='POST'>
                    <input type='hidden' name='pro_id' value='".$product['product_id']."'>
                    <input type='submit' name='submit' value='delete'>
                </form>
            </td>
          </tr>";
}
?>

</table>

</body>
</html>
