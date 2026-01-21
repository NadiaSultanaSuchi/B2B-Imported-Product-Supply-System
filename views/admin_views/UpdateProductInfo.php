<?php
    session_start();
    require_once("../../controllers/findProductControl.php");
    $product=findProduct($_GET["pro_id"]);
    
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

<!doctype html>
<html>
    <head>
         <link rel="stylesheet" href="../../CSS/updatePro.css">
    </head>
    <body>
        
        <form action="../../controllers/updateProductInfoControl.php" method="POST">
            Product ID:
           <input type="text" name="id" value="<?php echo $product[0]['product_id']; ?>" readonly>

<input type="text" name="name" value="<?php echo $product[0]['product_name']; ?>">

<input type="text" name="price" value="<?php echo $product[0]['Price']; ?>">

<input type="text" name="quantity" value="<?php echo $product[0]['Quantity']; ?>">
<input type="submit" value="Update Product Info">

        </form>


    </body>
</html>