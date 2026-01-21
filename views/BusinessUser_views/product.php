<?php

require_once("../../models/productModel.php");

$products = getAllProductsFromDB();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link rel="stylesheet" href="../../CSS/index.css">
    <link rel="stylesheet" href="../../CSS/productPhp.css">
</head>
<body>
  <div>
    <nav class="top-navbar">
    <div class="navbar-brand">
        <span>B2B System</span>
        <ul class="navbar-menu">
        <li><a href="home.php">Dashboard</a></li>
        <li><a href="myorder.php">My Orders</a></li>
        <li><a href="profile_details.php">Profile</a></li>
    </ul>
    </div>
    </nav>
</li>

            </ul>
        </aside>
</div>

<h3 class="Product_title">Products</h3>

<div class="home_products">
<?php foreach ($products as $product) { ?>
    
    <div class="product_list">
        <img class="iteams" src="../../Resources/<?php echo $product['image']; ?>" alt="">
        <h4><?php echo $product['product_name']; ?></h4>
        <p><?php echo $product['product_Description']; ?></p>
        <p>Price: $<?php echo $product['Price']; ?></p>
        <a href="payment.php?product_id=<?php echo $product['product_id'] ?>&product_name=<?php echo urlencode($product['product_name']);?>&price=<?php echo $product['Price']; ?>">Buy Now</a>
        </div>

<?php } ?>
</div>

</body>
</html>
