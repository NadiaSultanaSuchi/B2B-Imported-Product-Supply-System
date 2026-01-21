
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="../CSS/register.css">
</head>
<body>

<div class="regForm">
    <h2 class="regTitle">Register Form</h2>

    <form action="../controllers/registerControl.php" method="POST">

    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Business Name</label><br>
    <input type="text" name="business_name" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Phone</label><br>
    <input type="text" name="phone" placeholder="01XXXXXXXXX" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <label>Security Question</label><br>
    <select name="security_question" required>
        <option value="">Select a question</option>
        <option value="Your first pet name?">Your first pet name?</option>
        <option value="Your birth city?">Your birth city?</option>
        <option value="Your favorite teacher?">Your favorite teacher?</option>
    </select><br><br>

    <label>Security Answer</label><br>
    <input type="text" name="security_answer" required><br><br>

    <button type="submit">Register</button>

</form>

<br>
<a href="login.php">Already have an account? Login</a>

</body>
</html>
