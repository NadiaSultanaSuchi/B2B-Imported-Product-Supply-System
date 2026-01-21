<?php
require_once("../models/productModel.php");

if (isset($_POST['add_product'])) {

    $name = $_POST['productName'];
    $desc = $_POST['productDescription'];
    $price = $_POST['productPrice'];
    $qty = $_POST['Quantity'];

    $imageName = $_FILES['productImage']['name'];
    move_uploaded_file(
        $_FILES['productImage']['tmp_name'],
        "../Resources/" . $imageName
    );

    insertProduct($name, $desc, $qty, $price, $imageName);

    header("Location: ../views/admin_views/GetAllProducts.php");
}
