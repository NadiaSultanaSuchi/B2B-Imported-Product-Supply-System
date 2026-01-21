<?php
session_start();

if (!isset($_SESSION['userId']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../login.php");
    exit();
}

require_once("../../models/userModel.php");

if (!isset($_GET['userId'])) {
    header("Location: GetAllUsers.php");
    exit();
}

$userId = $_GET['userId'];
$user = searchUser($userId);

if (!$user) {
    header("Location: GetAllUsers.php?msg=User not found");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="../../CSS/updateUser.css">
</head>
<body>

<h1>Update User</h1>

<form action="../../controllers/updateUserControl.php" method="POST">

    <input type="hidden" name="userId" value="<?php echo $user['userId']; ?>">

    Username: <input type="text" name="username" value="<?php echo $user['username']; ?>" required><br><br>
    Email: <input type="email" name="email" value="<?php echo $user['email']; ?>" required><br><br>
    Phone: <input type="text" name="phone" value="<?php echo $user['phone']; ?>" required><br><br>
    Business Name: <input type="text" name="business_name" value="<?php echo $user['business_name']; ?>" required><br><br>

    Role:
    <select name="role">
        <option value="Admin" <?php if ($user['role'] == "Admin") echo "selected"; ?>>Admin</option>
        <option value="Business User" <?php if ($user['role'] == "Business User") echo "selected"; ?>>Business User</option>
    </select>
    <br><br>

    Status:
    <select name="status">
        <option value="Active" <?php if ($user['status'] == "Active") echo "selected"; ?>>Active</option>
        <option value="Inactive" <?php if ($user['status'] == "Inactive") echo "selected"; ?>>Inactive</option>
    </select>
    <br><br>

    <button type="submit" name="updateUser">Update</button>
</form>

</body>
</html>