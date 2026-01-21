<?php
session_start();

if(!isset($_SESSION['userId'])) {
    header("Location: ../js/login.php"); 
    exit();
}

require_once __DIR__ . '/../../models/userModel.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId       = $_SESSION['userId'];
    $username     = trim($_POST['username']);
    $businessName = trim($_POST['business_name']);
    $phone        = trim($_POST['phone']);
    $email        = trim($_POST['email']);

    if($username === '' || $email === '') {
        $_SESSION['profile_error'] = "Name and email are required.";
    } else {
        $updated = updateUserProfile($userId, $username, $businessName, $phone, $email);

        if($updated) {
            $_SESSION['username']      = $username;
            $_SESSION['business_name'] = $businessName;
            $_SESSION['phone']         = $phone;
            $_SESSION['email']         = $email;
            $_SESSION['profile_message'] = "Profile updated successfully.";
        } else {
            $_SESSION['profile_error'] = "Failed to update profile.";
        }
    }
    header("Location: profile_details.php");
    exit();
}

$user = getUserById($_SESSION['userId']);
if(!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile - B2B System</title>
    <link rel="stylesheet" href="../../CSS/profile_details.css">
</head>
<body>

   <nav class="top-navbar">
    <div class="navbar-brand">
        <span>B2B System</span>
        <ul class="navbar-menu">
        <a href="home.php">Dashboard</a>
    </ul>
    </div>
    </nav>

<div class="profile-wrapper">
    <h2>My Profile</h2>

    <?php if(isset($_SESSION['profile_message'])): ?>
        <div class="message success">
            <?php echo $_SESSION['profile_message']; unset($_SESSION['profile_message']); ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['profile_error'])): ?>
        <div class="message error">
            <?php echo $_SESSION['profile_error']; unset($_SESSION['profile_error']); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>User ID</label>
            <input type="text" value="<?php echo htmlspecialchars($user['userId']); ?>" readonly>
        </div>

        <div class="form-group">
            <label>Account Type</label>
            <input type="text" value="<?php echo htmlspecialchars($user['role']); ?>" readonly>
        </div>

        <div class="form-group">
            <label>Name *</label>
            <input type="text" name="username" 
                   value="<?php echo htmlspecialchars($user['username']); ?>" required>
        </div>

        <div class="form-group">
            <label>Business Name</label>
            <input type="text" name="business_name" 
                   value="<?php echo htmlspecialchars($user['business_name']); ?>">
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" 
                   value="<?php echo htmlspecialchars($user['phone']); ?>">
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" 
                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>

        <button type="submit" class="btn-save">Save Changes</button>
    </form>
</div>

</body>
</html>
