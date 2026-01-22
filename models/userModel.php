<?php
require_once "dbConnect.php";
function authUser($email) {
    $conn = dbConnect();
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

function registerUser($username, $business_name, $email, $phone, $password, $role = "Business User") {
    $conn = dbConnect();
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users 
            (username, business_name, email, phone, password, role, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, 'Active', NOW())";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssss",
        $username, $business_name, $email, $phone, $hashed_password, $role
    );

    return mysqli_stmt_execute($stmt);
}

function insertUser($username, $email, $phone, $business_name, $role, $password, $status) {
    $conn = dbConnect();

    $sql = "INSERT INTO users
            (username, email, phone, business_name, role, password, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssss",
        $username, $email, $phone, $business_name, $role, $password, $status
    );

    return mysqli_stmt_execute($stmt);
}


function getUserById($userId) {
    $conn = dbConnect();
    $sql = "SELECT userId, username, role, business_name, phone, email 
            FROM users 
            WHERE userId = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($result);
}

function updateUserProfile($userId, $username, $businessName, $phone, $email) {
    $conn = dbConnect();
    $sql = "UPDATE users 
            SET username = ?, business_name = ?, phone = ?, email = ?
            WHERE userId = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi",
        $username, $businessName, $phone, $email, $userId
    );

    return mysqli_stmt_execute($stmt);
}


function updateUser($userId, $username, $email, $phone, $business_name, $role, $status) {
    $conn = dbConnect();

    $sql = "UPDATE users
            SET username = ?, email = ?, phone = ?, business_name = ?, role = ?, status = ?
            WHERE userId = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssi",
        $username, $email, $phone, $business_name, $role, $status, $userId
    );

    mysqli_stmt_execute($stmt);
    return mysqli_affected_rows($conn) > 0;
}

function deleteUser($userId) {
    $conn = dbConnect();

    $sql = "DELETE FROM users WHERE userId = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);

    return mysqli_affected_rows($conn) > 0;
}

function getAllUsers() {
    $conn = dbConnect();

    $sql = "SELECT * FROM users";
    $result = mysqli_query($conn, $sql);

    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    return $users;
}

function searchUser($userId) {
    $conn = dbConnect();

    $sql = "SELECT * FROM users WHERE userId = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    return $users;
}
?>
