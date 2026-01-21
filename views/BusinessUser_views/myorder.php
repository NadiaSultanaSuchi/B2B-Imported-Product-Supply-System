<?php
session_start();
require_once("../../models/ordersModel.php"); 

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

$userId = $_SESSION['userId'] ?? '';
$userEmail = $_SESSION['user_email'] ?? '';

$myOrders = getOrderHistory($userId, $userEmail);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | B2B System</title>
    <link rel="stylesheet" href="../../CSS/business_user.css">
    <link rel="stylesheet" href="../../CSS/myorder.css">
</head>
<body>
 
    <nav>
        <a href="home.php" class="logo">B2B System</a>
        <div class="nav-links">
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>
 
    <div class="dashboard-container">

    <div class="product_item_list">
    <h2>My Orders</h2>
    <div class="product_item_list">
    <table>
        <tr>
            <th>Order ID</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Payment Info</th> </tr>

        <tbody id="orderTableBody">
        <?php
        if (!empty($myOrders)) {
            $i = 1;
            foreach ($myOrders as $item) {
                $pName = htmlspecialchars($item['p_name']);
                $qty = htmlspecialchars($item['quantity']);
                $price = htmlspecialchars($item['price']);
                $bank = htmlspecialchars($item['bank']);
                $tranId = htmlspecialchars($item['tran_Id']);

                echo "<tr>
                    <td>$i</td>
                    <td>{$pName}</td>
                    <td>{$qty}</td>
                    <td>\${$price}</td>
                    <td>Paid</td> <td>
                        <span style='font-size: 0.9em;'>{$bank}<br><small>Tran ID: {$tranId}</small></span>
                    </td>
                </tr>";
                $i++;
            }
        } else {
            echo "<tr><td colspan='6'>No orders found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

</div>

    </div>
        
    <main class="main-content">

    <div class="content-card">
        <h2>Quick Actions</h2>
        <div class="quick-actions">
            <a href="product.php">Browse Products</a>
            <a href="home.php">Dashboard</a>
        </div>
        </div>
    </main>
 
    </div>
 
    <footer>
        <p>&copy; 2026 B2B Imported Product Website. All Rights Reserved.</p>
    </footer>
 
</body>
</html>