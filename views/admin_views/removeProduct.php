<?php
session_start();

if (!isset($_SESSION['userId']) || $_SESSION['role'] != 1) {
    header("Location: ../login.php");
    exit;
}

require_once("../../controllers/getAllProductControl.php");
$products = getAllProduct();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>View Products</title>
    <link rel="stylesheet" href="view.css">
</head>
<body>

<span style="color: green;">
    <?php if(isset($_GET['msg'])) echo $_GET['msg']; ?>
</span>

<h2>All Products</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Image</th>
        <th>Action</th>
    </tr>

    <?php foreach ($products as $product) { ?>
        <tr>
            <td><?= $product['product_id'] ?></td>
            <td><?= $product['product_name'] ?></td>
            <td><?= $product['product_Description'] ?></td>
            <td><?= $product['Price'] ?></td>
            <td><?= $product['Quantity'] ?></td>
            <td>
                <img src="../../Resources/<?= $product['image'] ?>" width="80">
            </td>
            <td>
                <form action="../../controllers/removeProductControl.php" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this product?');">
                    <input type="hidden" name="pro_id" value="<?= $product['product_id'] ?>">
                    <input type="submit" value="Delete">
                </form>
            </td>
        </tr>
    <?php } ?>

</table>

</body>
</html>
