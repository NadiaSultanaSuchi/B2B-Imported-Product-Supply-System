<?php
require_once("dbConnect.php");

function insertProduct($name, $desc, $qty, $price, $image)
{
    $conn = dbConnect();

    $sql = "INSERT INTO products
            (product_name, product_Description, Quantity, Price, image)
            VALUES
            ('$name', '$desc', $qty, $price, '$image')";

    mysqli_query($conn, $sql);
}

function updateProduct($product_id, $product_name, $price, $quantity)
{
    $conn = dbConnect();
    $query = "UPDATE products 
              SET 
                product_name = '$product_name',
                Price = $price,
                Quantity = $quantity
              WHERE product_id = $product_id";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn) > 0;
}


function deleteProduct($product_id)
{
    $conn = dbConnect();
    $query = "DELETE FROM products WHERE product_id = $product_id";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn) > 0;
}


require_once("dbConnect.php");

function getAllProductsFromDB()
{
    $conn = dbConnect();
    $query = "SELECT * FROM products";
    $result = mysqli_query($conn, $query);

    $products = [];

    while($row = mysqli_fetch_assoc($result))
    {
        $products[] = $row;
    }

    return $products;
}


function searchProducts($product_id)
{
    $conn = dbConnect();
    $query = "SELECT * FROM products WHERE product_id = $product_id";
    $result = mysqli_query($conn, $query);

    $products = [];
    while($row = mysqli_fetch_assoc($result))
    {
        $products[] = $row;
    }
    return $products;
}

function getTotalProducts()
{
    $conn = dbConnect();
    $query = "SELECT COUNT(*) AS total FROM products";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}



