<?php
session_start();

if (!isset($_SESSION['userId']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../login.php");
    exit();
}

require_once("../../models/userModel.php");
$users = getAllUsersFromDB();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../../CSS/admin.css">
     <link rel="stylesheet" href="../../CSS/table.css">

    <title>Users List</title>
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
            <a href="../../logout.php">Logout</a>
        </div>

<h1>Users List</h1>

<table border="1">
    <tr>
        <th>UserId</th>
        <th>Username</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Business Name</th>
        <th>Role</th>
        <th>Status</th>
        <th>Action</th>
        <th>Action</th>
    </tr>

    <?php foreach ($users as $user) { ?>
    <tr>
        <td><?php echo $user['userId']; ?></td>
        <td><?php echo $user['username']; ?></td>
        <td><?php echo $user['email']; ?></td>
        <td><?php echo $user['phone']; ?></td>
        <td><?php echo $user['business_name']; ?></td>
        <td><?php echo $user['role']; ?></td>
        <td><?php echo $user['status']; ?></td>
        <td>
            <a href="updateUser.php?userId=<?php echo $user['userId']; ?>">Update</a> 
            </td>
            <td>
            <form action="../../controllers/removeUserControl.php" method="POST" style="display:inline;">
                <input type="hidden" name="userId" value="<?php echo $user['userId']; ?>">
                <button type="submit" name="submit">Delete</button>
            </form>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
