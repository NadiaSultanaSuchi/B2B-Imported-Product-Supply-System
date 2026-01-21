<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

$productId = $_GET['product_id'] ?? $_SESSION['order_product_id'] ?? '';
$productName = isset($_GET['product_name']) ? urldecode($_GET['product_name']) : ($_SESSION['order_product_name'] ?? 'Product');
$productPrice = $_GET['price'] ?? $_SESSION['order_product_price'] ?? 0;

$userName = $_SESSION['user_name'] ?? '';
$userEmail = $_SESSION['user_email'] ?? '';
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Payment Form</title>
       <link rel="stylesheet" href="../../CSS/styles.css">
      <link rel="stylesheet" href="../../CSS/payment.css">

    </head>
    <body>
       <nav class="top-navbar">
    <div class="navbar-brand">
        <span>B2B System</span>
        <ul class="navbar-menu">
        <a href="home.php">Dashboard</a>
        <a href="myorder.php">My Orders</a>
        <a href="profile_details.php">Profile</a>
    </ul>
    </div>
    </nav>
        <div class="container">
            <h2>Payment Form</h2>
            <div class="product-info">
                <p><strong>Product:</strong> <?php echo htmlspecialchars($productName); ?></p>
                <p><strong>Product ID:</strong> <?php echo htmlspecialchars($productId); ?></p>
                <p><strong>Price:</strong> $<?php echo htmlspecialchars($productPrice); ?></p>
            </div>

            <form id="paymentForm" method="POST" action="../../controllers/orderControl.php">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" id="user_name" name="user_name" value="<?php echo htmlspecialchars($userName); ?>" readonly><br>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($userEmail); ?>" readonly><br>
                </div>

                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="1" value="1" required><br>
                </div>

                <div class="form-group">
                    <p id="totalAmount">$<?php echo htmlspecialchars($productPrice); ?></p> -->
                    
                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($productId); ?>">
                    <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($productName); ?>">
                    <input type="hidden" name="productPrice" value="<?php echo htmlspecialchars($productPrice); ?>">
                </div>

                <div class="form-group">
                    <label>Select Bank</label>
                    <select id="bank_name" name="bank_name" required>
                        <option value="">--Select Bank--</option>
                        <option value="Bangladesh Bank">Bangladesh Bank</option>
                        <option value="City Bank">City Bank</option>
                        <option value="Islamic Bank">Islamic Bank</option>
                    </select><br>
                </div>

                <div class="form-group">
                    <label>Transaction ID</label>
                    <input type="text" id="transaction_id" name="transaction_id" placeholder="Enter your transaction ID" required><br>
                </div>

                <button type="submit" class="btn-submit">Pay Now</button>
            </form>
        </div>
        
        <script src="../../js/payment.js"></script>
    </body>
</html>