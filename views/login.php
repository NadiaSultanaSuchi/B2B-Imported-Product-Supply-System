<!doctype html>
<html>
<head>
    <link rel="stylesheet" href="../CSS/login.css">
</head>
<body>
    <div class="loginForm">
        <h2 class="loginTitle">Login Form</h2>

        <form action="../controllers/authControl.php" method="GET">
            <div class="login_input">
                Email:
                <input type="email" name="email"><br>
                <?php if(isset($_GET["emailErr"])) echo $_GET["emailErr"]; ?>
            </div>
            
            <div class="login_input">
                Password: 
                <input type="password" name="pass"><br>
                <?php if(isset($_GET["passErr"])) echo $_GET["passErr"]; ?>
            </div>
            
            <div class="login_input">
                <input type="submit" value="submit">
            </div>
            
            <div class="login_input">
                <input type="reset" value="reset">
            </div>
        </form>
        
        
        <?php if(isset($_GET["genErr"])) echo '<div style="color: red; text-align: center; margin-top: 10px;">' . $_GET["genErr"] . '</div>'; ?>
    </div>  
</body>
</html>
