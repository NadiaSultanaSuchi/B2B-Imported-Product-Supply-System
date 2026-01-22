<?php
session_start();

if (isset($_SESSION['userId']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Admin') {
      
    } else {
        header("Location: ../login.php");
        exit();
    }
} else {
    header("Location: ../login.php");
    exit();
}
?>

<!doctype html>
<html>
<head></head>
<body>

<span><?php if(isset($_GET["msg"])){ echo $_GET["msg"]; } ?></span>

<h1>User Information</h1>

<table border="1">
    <tr>
        <th>Id</th>
        <th>Username</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Business Name</th>
        <th>Role</th>
        <th>Status</th>
        <th>Add User</th>
        <th>Update</th>
        <th>Delete</th>
    </tr>

<?php
require_once("../../controllers/getAllUserControl.php");
$users = getAllUsers();

foreach ($users as $user) {
    echo "<tr>
            <td>".$user['userId']."</td>
            <td>".$user['username']."</td>
            <td>".$user['email']."</td>
            <td>".$user['phone']."</td>
            <td>".$user['business_name']."</td>
            <td>".$user['role']."</td>
            <td>".$user['status']."</td>
             <td>
            <a href='addUser.php?user_Id=".$user['userId']."'>Add User</a>
            </td>
            <td>
                 
                <a href='UpdateUserInfo.php?user_Id=".$user['userId']."'>update</a>
            </td>
           
            <td>
                <form action='../../controllers/removeUserControl.php' method='POST'>
                    <input type='hidden' name='user_Id' value='".$user['userId']."'>
                    <input type='submit' name='submit' value='delete'>
                </form>
            </td>
          </tr>";
}
?>
</table>


</body>
</html>
