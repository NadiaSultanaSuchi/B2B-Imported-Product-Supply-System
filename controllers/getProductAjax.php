<?php
require_once("../models/productModel.php");

$products = getAllProductsFromDB();

foreach ($products as $product) {
?>
    <div class="product_list">
        <img class="iteams" src="Resources/<?php echo $product['image']; ?>" alt="">
        <h4><?php echo $product['product_name']; ?></h4>
        <p><?php echo $product['product_Description']; ?></p>
        <p>Price: $<?php echo $product['Price']; ?></p>
        <a href="..//..views/BusinessUser_views/payment.php">Buy Now</a>
        <a href="../../controllers/addToCart.php?id=<?php echo $product['product_id']; ?>">Add to Cart</a>
    </div>
<?php
}
