
<!doctype html>
<html>
<head>
    <link rel="stylesheet" href="../CSS/login.css">
    <script src="../Js/validation.js"></script>
</head>
<body>

<div class="loginForm">
    <h2 class="loginTitle">Login Form</h2>

    <form action="../controllers/authControl.php" method="GET">

        <div class="login_input">
            Email:
            <input type="email"
                   name="email"
                   id="email"
                   required
                   onkeyup="findExistingEmail()"><br>

            <span id="erroremail">
                <?php if(isset($_GET["emailErr"])) echo $_GET["emailErr"]; ?>
            </span>
        </div>

        <div class="login_input">
            Password:
            <input type="password" name="pass" required><br>
            <?php if(isset($_GET["passErr"])) echo $_GET["passErr"]; ?>
        </div>

        <div class="login_input">
            <input type="submit" value="Login">
        </div>

        <div class="login_input">
            <a href="changePassword.php">Forgot Password?</a>
        </div>

    </form>
</div>

<?php if(isset($_GET["genErr"])) echo $_GET["genErr"]; ?>

</body>
</html>
