
<?php
session_start();

if (isset($_SESSION['error'])) {
    echo "<p style='color:red'>" . $_SESSION['error'] . "</p>";
    unset($_SESSION['error']);
}

if (isset($_SESSION['success'])) {
    echo "<p style='color:green'>" . $_SESSION['success'] . "</p>";
    unset($_SESSION['success']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
</head>
<body>

<h2>Forgot Password</h2>

<form action="../controllers/changePassValidation.php" method="POST">

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Security Answer</label><br>
    <input type="text" name="security_answer" required><br><br>

    <label>New Password</label><br>
    <input type="password" name="pass" required><br><br>

    <label>Confirm Password</label><br>
    <input type="password" name="confirm" required><br><br>

    <button type="submit">Reset Password</button>

</form>

<br>
<a href="login.php">Back to Login</a>

</body>
</html>
