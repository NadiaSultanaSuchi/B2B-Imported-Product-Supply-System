<?php
session_start();

if (empty($_SESSION['logged_in'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] !== "Business User") {
    header("Location: ../login.php");
    exit();
}
$userId    = $_SESSION['userId'];
$userName  = $_SESSION['user_name'] ?? "Business User";
$userEmail = $_SESSION['user_email'] ?? "email@example.com";
$userRole  = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | B2B System</title>
    <link rel="stylesheet" href="../../CSS/business_user.css">

</head>
<body>
 
    <nav>
        <a href="home.php" class="logo">B2B System</a>
        <div class="nav-links">
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>
 
    <div class="dashboard-container">
       
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="home.php" class="active">Dashboard</a></li>
                <li><a href="product.php">Browse Products</a></li>
                <li><a href="myorder.php">My Orders</a></li>
                <li><a href="profile_details.php">Profile</a></li>
                <li>
</li>

            </ul>
        </aside>
 
        <main class="main-content">
            <div class="content-card">
                <h2>Welcome, <?php echo htmlspecialchars($userName); ?>!</h2>
                <p><strong>ID:</strong> <?php echo htmlspecialchars($userId); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($userEmail); ?></p>
                <p><strong>Account Type:</strong> <?php echo ucfirst(htmlspecialchars($userRole)); ?></p>
            </div>

    
    <!--        <div class="content-card">
    <h2>Order Summary</h2>
    <div class="stats-grid">
    <div class="stat-card">
        <h3>Total Orders</h3>
        <p>0</p>
        </div>
        <div class="stat-card">
        <h3>Pending Orders</h3>
        <p>0</p>
        </div>
        <div class="stat-card">
        <h3>Completed Orders</h3>
        <p>0</p>
        </div>
        </div>-->
<div>
           <!--<div class="content-card">
                <h2>Quick Actions</h2>
                <div class="quick-actions">
                    <a href="product.php">Browse Products</a>
                    <a href="#">Place Order</a>
                    <a href="#">Track Orders</a>  
                </div>
            </div>-->
        </main>
 
    </div>
 
    <footer>
        <p>All copyright deserve @NextB2B 2026</p>
    </footer>
 
</body>
</html>
