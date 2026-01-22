
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="../index.css">
    <link rel="stylesheet" href="../CSS/registration.css">  
</head>
<body>

<div class="regForm">
    <h2 class="regTitle">Register Form</h2>

    <form action="../controllers/registerControl.php" method="POST">

        <div class="registerForm">
            <label>Username:</label>
            <input type="text" name="username" required>
        </div>

        <div class="registerForm">
            <label>Business Name:</label>
            <input type="text" name="business_name" required>
        </div>

        <div class="registerForm">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>

        <div class="registerForm">
            <label>Phone:</label>
            <input type="text" name="phone" required>
        </div>

        <div class="registerForm">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>

        <div class="registerForm">
            <input type="submit" value="Register">
        </div>

    </form>
</div>

</body>
</html>
